<?php

namespace Tests\Feature\Saas;

use App\Tenancy\Billing;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Modules\Management\SaaSManagement\PlatformAdmin\Database\Models\AuditLogModel as Audit;
use Modules\Management\SaaSManagement\Subscription\Database\Models\InvoiceModel as Invoice;
use Tests\TenancyTestCase;

/** F6.1 + F6.2 — platform admin panel API. */
class PlatformPanelTest extends TenancyTestCase
{
    private string $token;

    protected function setUp(): void
    {
        parent::setUp();
        $this->token = $this->platformToken();
    }

    private function api(string $method, string $path, array $body = [])
    {
        return $this->freshAuth()->withToken($this->token)->json($method, $this->platformUrl($path), $body);
    }

    public function test_metrics(): void
    {
        $a = $this->makeTenant('pm-a', 'active', 'medium');
        $this->makeSubscription($a, 'active');
        $b = $this->makeTenant('pm-b', 'trialing');
        $this->makeSubscription($b, 'trialing');

        $data = $this->api('GET', 'metrics')->assertOk()->json('data');

        $this->assertGreaterThanOrEqual(1, $data['shops']['active']);
        $this->assertGreaterThanOrEqual(999, $data['mrr']);
        $this->assertCount(12, $data['chart']);
    }

    public function test_suspend_activate_and_audit(): void
    {
        $this->withoutVite();
        $shop = $this->makeTenant('pm-c');
        $this->makeSubscription($shop);

        $this->api('POST', "tenants/{$shop->id}/suspend", ['reason' => 'spam'])->assertOk();
        $this->freshAuth()->get($this->shopUrl($shop, '/'))->assertStatus(402);

        $this->api('POST', "tenants/{$shop->id}/activate", ['days' => 7])->assertOk();
        $this->freshAuth()->get($this->shopUrl($shop, '/'))->assertOk();

        $this->assertSame(['tenant.activate', 'tenant.suspend'],
            Audit::where('tenant_id', $shop->id)->latest('id')->pluck('action')->all());
        $this->api('GET', "audit-logs?tenant_id={$shop->id}")->assertOk()->assertJsonFragment(['action' => 'tenant.suspend']);
    }

    public function test_extend_trial_only_for_never_paid_shops(): void
    {
        $trial = $this->makeTenant('pm-d', 'suspended');
        $sub   = $this->makeSubscription($trial, 'suspended', now()->subDay());

        $this->api('POST', "tenants/{$trial->id}/extend-trial", ['days' => 7])->assertOk();
        $this->assertSame('trialing', $trial->fresh()->status);
        $this->assertTrue($sub->fresh()->current_period_end->isSameDay(now()->addDays(7)));

        $paid = $this->makeTenant('pm-e');
        $psub = $this->makeSubscription($paid, 'active');
        Billing::markPaid(Billing::issueInvoice($psub), 'manual', 'TRX-PM-E');
        $this->api('POST', "tenants/{$paid->id}/extend-trial", ['days' => 7])->assertStatus(422);
    }

    public function test_change_plan_and_shop_detail(): void
    {
        $shop = $this->makeTenant('pm-f', 'active', 'basic');
        $this->makeSubscription($shop);
        $this->makeOwner($shop);
        $pro = Plan::where('slug', 'pro')->value('id');

        $this->api('POST', "tenants/{$shop->id}/plan", ['plan_id' => $pro])->assertOk();
        $this->assertSame($pro, $shop->fresh()->plan_id);

        $this->api('GET', "tenants/{$shop->id}")->assertOk()
            ->assertJsonPath('data.owner.email', 'owner@shop.test')
            ->assertJsonPath('data.usage.users', 1);
    }

    public function test_impersonation_link_logs_in_once_and_is_audited(): void
    {
        $shop = $this->makeTenant('pm-g');
        $this->makeOwner($shop);
        $shop->update(['owner_user_id' => tenancy()->runAs($shop, fn () => \Modules\Management\UserManagement\User\Database\Models\Model::first()->id)]);

        $url = $this->api('POST', "tenants/{$shop->id}/impersonate")->assertOk()->json('data.url');

        $this->freshAuth()->get($url)->assertOk()->assertSee('auth_token');
        $this->freshAuth()->get($url)->assertStatus(410);
        $this->assertTrue(Audit::where('tenant_id', $shop->id)->where('action', 'impersonate.login')->exists());
    }

    public function test_plans_crud_normalises_limits(): void
    {
        $id = $this->api('POST', 'plans', [
            'name' => 'Mega', 'slug' => 'mega', 'package' => 'pro', 'price_monthly' => 2999, 'price_yearly' => 29990, 'trial_days' => 7,
            'limits' => ['max_products' => '10', 'max_orders_per_month' => '', 'custom_domain' => true, 'junk' => 1],
        ])->assertCreated()->json('data.id');

        $limits = Plan::find($id)->limits;
        $this->assertSame(10, $limits['max_products']);
        $this->assertNull($limits['max_orders_per_month'], 'empty = unlimited');
        $this->assertTrue($limits['custom_domain']);
        $this->assertArrayNotHasKey('junk', $limits);

        $this->api('PUT', "plans/{$id}", ['name' => 'Mega 2', 'slug' => 'mega', 'package' => 'pro', 'price_monthly' => 1, 'price_yearly' => 1, 'trial_days' => 0, 'is_active' => false])
            ->assertOk();
        $this->assertFalse(Plan::find($id)->is_active);
        $this->api('POST', 'plans', ['name' => 'Dup', 'slug' => 'mega', 'package' => 'pro', 'price_monthly' => 1, 'price_yearly' => 1, 'trial_days' => 0])
            ->assertStatus(422);
    }

    public function test_invoice_review_queue_mark_paid_and_void(): void
    {
        $shop = $this->makeTenant('pm-h', 'suspended');
        $sub  = $this->makeSubscription($shop, 'suspended', now()->subDays(9));
        $invoice = Billing::issueInvoice($sub);
        $invoice->update(['payment_submission' => ['method' => 'bkash', 'transaction_id' => 'TRX-PM-H'], 'submitted_at' => now()]);

        $this->api('GET', 'invoices?needs_review=1')->assertOk()->assertJsonFragment(['invoice_number' => $invoice->invoice_number]);

        $this->api('POST', "invoices/{$invoice->id}/mark-paid")->assertOk();
        $this->assertSame('paid', $invoice->fresh()->status);
        $this->assertSame('TRX-PM-H', $invoice->fresh()->transaction_id);
        $this->assertSame('bkash', $invoice->fresh()->gateway);
        $this->assertSame('active', $shop->fresh()->status);

        $other = Billing::issueInvoice($sub->fresh(), null, 'yearly');
        $this->api('POST', "invoices/{$other->id}/void", ['reason' => 'duplicate'])->assertOk();
        $this->api('POST', "invoices/{$other->id}/mark-paid")->assertStatus(422);
    }

    public function test_platform_spa_page_is_served_on_the_platform_host_only(): void
    {
        $this->withoutVite();
        $shop = $this->makeTenant('pm-ctx');

        // The main domain: landing page, owner's login and owner's admin
        $this->get($this->centralUrl('/'))->assertOk()->assertSee('/signup', false)->assertDontSee('app-context', false);
        $this->get($this->centralUrl('admin'))->assertOk()->assertSee('name="app-context" content="platform"', false);
        $this->get($this->shopUrl($shop, 'admin'))->assertOk()->assertSee('name="app-context" content="shop"', false);

        // Other central hosts lead to the main one
        $this->get($this->centralUrl('admin', 'www'))->assertRedirect($this->centralUrl('admin'));
        $this->get($this->centralUrl('login'))->assertOk()->assertInertia(fn ($p) => $p->where('platform', true));
        $this->get($this->shopUrl($shop, 'login'))->assertOk()->assertInertia(fn ($p) => $p->where('platform', false));
    }

    public function test_only_the_platform_may_frame_a_shops_admin(): void
    {
        $this->withoutVite();
        $shop = $this->makeTenant('pm-frame', 'active', 'medium');
        $this->makeOwner($shop);
        $shop->domains()->update(['is_primary' => false]);
        $shop->domains()->create(['domain' => 'own-domain.test', 'is_primary' => true, 'verified_at' => now()]);

        $url = $this->api('POST', "tenants/{$shop->id}/impersonate")->json('data.url');
        $this->assertStringStartsWith('http://pm-frame.localhost/', $url, 'system address, not the customer\'s domain');
        $this->freshAuth()->get($url)->assertOk()->assertHeader('Content-Security-Policy', "frame-ancestors 'self' http://localhost");
        $this->get($this->centralUrl('admin'))->assertHeader('Content-Security-Policy', "frame-ancestors 'self'");
    }

    public function test_demo_list_has_only_the_package_demos_in_order(): void
    {
        $this->makeTenant('demo-pro', 'active', 'pro');
        $this->makeTenant('real-shop', 'active', 'medium');
        $this->makeTenant('demo-basic', 'active', 'basic');

        $this->assertSame(['basic', 'pro'], array_column($this->api('GET', 'demo-shops')->assertOk()->json('data'), 'package'));
    }

    public function test_a_visit_from_the_platform_is_marked_inside_the_shop(): void
    {
        $shop  = $this->makeTenant('pm-visit');
        $owner = $this->makeOwner($shop);
        $check = fn (string $token) => $this->freshAuth()->withToken($token)->getJson($this->shopUrl($shop, 'api/v1/check_user'))->assertOk();

        $visit = tenancy()->runAs($shop, fn () => $owner->createToken('impersonation')->accessToken);
        $check($visit)->assertJsonPath('data.impersonated', true)->assertJsonPath('data.platform_url', $this->centralUrl('admin'));

        $check($this->loginToken($shop))->assertJsonMissingPath('data.impersonated');
    }
}
