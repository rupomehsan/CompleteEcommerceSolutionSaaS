<?php

namespace Tests\Feature\Saas;

use App\Jobs\ProvisionTenantContent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Modules\Management\CMSManagement\HeroSection\Database\Models\Model as Hero;
use Modules\Management\SaaSManagement\Subscription\Database\Models\Model as Subscription;
use Modules\Management\SaaSManagement\Tenant\Actions\RegisterTenant;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;
use Modules\Management\UserManagement\Role\Database\Models\Model as Role;
use Modules\Management\UserManagement\User\Database\Models\Model as User;
use Tests\TenancyTestCase;

/** F4.1 + F4.2 — self-service signup and shop provisioning. */
class SignupTest extends TenancyTestCase
{
    private function signup(array $overrides = [], bool $withOtp = true)
    {
        $email = $overrides['email'] ?? 'merchant@test.com';
        if ($withOtp) {
            $this->postJson($this->centralUrl('api/saas/signup/send-otp'), ['email' => $email])->assertOk();
        }
        $otp = DB::table('otp_codes')->whereNull('tenant_id')->where('email', $email)->value('otp');

        return $this->postJson($this->centralUrl('api/saas/signup'), array_merge([
            'shop_name' => 'Rupom Watch', 'slug' => 'rupom-watch', 'owner_name' => 'Rupom', 'email' => $email,
            'phone' => '01700000000', 'password' => 'secret-123', 'password_confirmation' => 'secret-123',
            'plan' => 'medium', 'otp' => $otp, 'accept_terms' => true,
        ], $overrides));
    }

    public function test_slug_check(): void
    {
        $this->makeTenant('taken-shop');
        $check = fn ($slug) => $this->getJson($this->centralUrl('api/saas/check-slug?slug=' . urlencode($slug)))->assertOk()->json('data.available');

        $this->assertTrue($check('new-shop'));
        $this->assertFalse($check('admin'), 'reserved');
        $this->assertFalse($check('Bad_Slug'), 'invalid characters');
        $this->assertFalse($check('ab'), 'too short');
        $this->assertFalse($check('-dash'), 'leading hyphen');
        $this->assertFalse($check('taken-shop'), 'already used');
    }

    public function test_signup_api_does_not_exist_on_shop_domains(): void
    {
        $shop = $this->makeTenant('some-shop');
        $this->getJson($this->shopUrl($shop, 'api/saas/check-slug?slug=x'))->assertNotFound();
        $this->withoutVite()->get($this->shopUrl($shop, 'signup'))->assertNotFound();
        $this->withoutVite()->get($this->centralUrl('signup'))->assertOk();
    }

    public function test_otp_is_required_and_must_match(): void
    {
        Mail::fake();
        $this->signup(['otp' => '000000'])->assertStatus(422)->assertJsonPath('status', 'error');
        $this->assertFalse(Tenant::where('slug', 'rupom-watch')->exists());
    }

    public function test_signup_creates_a_ready_shop(): void
    {
        Mail::fake();
        $other = $this->makeTenant('bystander');
        tenancy()->runAs($other, fn () => Hero::create(['heading' => 'Bystander hero', 'status' => 'active']));

        $response = $this->signup()->assertCreated();
        $this->assertStringContainsString('/saas/magic-login/', $response->json('data.redirect'));

        $tenant = Tenant::where('slug', 'rupom-watch')->firstOrFail();
        $this->assertSame('trialing', $tenant->status, 'provisioned (sync queue) and trial started');
        $this->assertTrue($tenant->domains()->where('domain', 'rupom-watch.localhost')->exists());

        $sub = Subscription::where('tenant_id', $tenant->id)->first();
        $this->assertSame('trialing', $sub->status);
        $this->assertTrue($sub->current_period_end->between(now()->addDays(13), now()->addDays(15)));

        tenancy()->runAs($tenant, function () use ($tenant) {
            $owner = User::find($tenant->owner_user_id);
            $this->assertSame('merchant@test.com', $owner->email);
            $this->assertSame(1, (int) Role::find($owner->role_id)->serial_no);
            $this->assertSame(['Manager', 'Owner', 'Staff'], Role::orderBy('name')->pluck('name')->all());
            $this->assertNull(User::where('email', 'superadmin@gmail.com')->first(), 'no demo accounts in real shops');
            $this->assertSame(1, Hero::count(), 'default CMS content was seeded');
        });

        $this->getJson($this->shopUrl($tenant, 'api/v1/public/website-settings?get_all=1&limit=100'))->assertOk()->assertSee('Rupom Watch');
        $this->assertSame(1, tenancy()->runAs($other, fn () => Hero::count()), 'other shops untouched');
        $this->assertFalse(DB::table('otp_codes')->whereNull('tenant_id')->where('email', 'merchant@test.com')->exists(), 'OTP consumed');

        // the owner can log in on the new shop
        $this->postJson($this->shopUrl($tenant, 'api/v1/login'), ['email' => 'merchant@test.com', 'password' => 'secret-123'])->assertOk();
    }

    /** @dataProvider packages */
    public function test_each_package_starts_with_its_own_storefront_and_content(string $plan, string $page, int $products): void
    {
        $this->withoutVite();
        $this->signup(['plan' => $plan])->assertCreated();
        $tenant = Tenant::where('slug', 'rupom-watch')->first();

        $this->get($this->shopUrl($tenant, '/'))->assertOk()->assertInertia(fn ($p) => $p->component($page, false));
        $this->assertSame($products, tenancy()->runAs($tenant, fn () => \Modules\Management\ProductManagement\Product\Database\Models\Model::count()));
        $this->assertSame(0, DB::table('testimonials')->where('tenant_id', $tenant->id)->count(), 'no made-up customer reviews on a real shop');
    }

    public static function packages(): array
    {
        return [
            'basic'  => ['basic', 'Themes/SingleProduct/Index', 1],
            'medium' => ['medium', 'Themes/MultiProduct/Index', 15],
            'pro'    => ['pro', 'Themes/Business/Home', 15],
        ];
    }

    public function test_only_the_tenant_id_goes_through_the_queue(): void
    {
        Mail::fake();
        Queue::fake();

        $this->signup()->assertCreated();

        Queue::assertPushed(ProvisionTenantContent::class, function ($job) {
            $payload = serialize($job);
            return $job->tenantId > 0 && !str_contains($payload, 'secret-123');
        });
        $this->assertSame('pending', Tenant::where('slug', 'rupom-watch')->value('status'), 'not provisioned until the job runs');
    }

    public function test_a_failure_leaves_no_half_made_shop(): void
    {
        Role::creating(fn () => throw new \RuntimeException('boom'));

        try {
            RegisterTenant::execute(['shop_name' => 'Broken', 'slug' => 'broken-shop', 'owner_name' => 'X', 'email' => 'x@test.com',
                'phone' => '1', 'password' => 'secret-123', 'plan' => 'basic']);
            $this->fail('expected an exception');
        } catch (\RuntimeException) {
        }

        $this->assertFalse(Tenant::withTrashed()->where('slug', 'broken-shop')->exists());
    }
    public function test_terms_must_be_accepted_and_legal_pages_exist(): void
    {
        Mail::fake();
        $this->signup(['accept_terms' => false])->assertStatus(422)->assertJsonValidationErrors('accept_terms');

        foreach (['terms', 'privacy', 'refund', 'help'] as $page) {
            $this->get($this->centralUrl($page))->assertOk();
        }
        $shop = $this->makeTenant('legal-shop');
        $this->get($this->shopUrl($shop, 'terms'))->assertNotFound();
    }
}
