<?php

namespace Tests\Feature\Saas;

use App\Tenancy\MagicLink;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Modules\Management\DeliveryManagement\DeliveryArea\Database\Models\Model as DeliveryArea;
use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Tests\TenancyTestCase;

/** F4.3 — one-time login links and the onboarding wizard API. */
class MagicLoginAndOnboardingTest extends TenancyTestCase
{
    public function test_magic_link_works_once_and_only_on_its_shop(): void
    {
        $a = $this->makeTenant('magic-a');
        $owner = $this->makeOwner($a);
        $url = MagicLink::url($a, $owner->id, '/admin#/onboarding');

        $this->get($url)->assertOk()->assertSee('auth_token')->assertSee(json_encode('/admin#/onboarding'), false);
        $this->get($url)->assertStatus(410);                                   // second use

        // same signed path on another shop: the user is not found there
        $b = $this->makeTenant('magic-b');
        $other = MagicLink::url($a, $owner->id);
        $this->get(str_replace('magic-a.', 'magic-b.', $other))->assertNotFound();
    }

    public function test_magic_link_signature_and_expiry_are_checked(): void
    {
        $a = $this->makeTenant('magic-c');
        $owner = $this->makeOwner($a);

        $this->get(MagicLink::url($a, $owner->id) . 'x')->assertForbidden();   // tampered signature

        $url = MagicLink::url($a, $owner->id);
        $this->travel(MagicLink::MINUTES + 1)->minutes();
        $this->get($url)->assertForbidden();                                  // expired
    }

    public function test_redirect_cannot_leave_the_admin_panel(): void
    {
        $this->assertSame('/admin#/dashboard', MagicLink::safeRedirect('https://evil.test'));
        $this->assertSame('/admin#/dashboard', MagicLink::safeRedirect('//evil.test'));
        $this->assertSame('/admin#/billing', MagicLink::safeRedirect('/admin#/billing'));
    }

    public function test_onboarding_wizard_saves_each_step(): void
    {
        $a = $this->makeTenant('onboard-a', 'active', 'basic');
        $a->update(['meta' => ['onboarding_step' => 'shop', 'onboarding_completed' => false]]);
        $this->makeOwner($a);
        tenancy()->runAs($a, fn () => DeliveryArea::create(['area_name' => 'Old area', 'delivery_charge' => 99, 'status' => 'active']));
        $token = $this->loginToken($a);
        $api = fn ($p) => $this->shopUrl($a, 'api/v1/saas/onboarding' . $p);

        $this->freshAuth()->withToken($token)->getJson($api(''))->assertOk()->assertJsonPath('data.step', 'shop');

        $this->freshAuth()->withToken($token)->post($api('/shop'), [
            'site_name' => 'My New Shop', 'phone_number' => '01800000000', 'logo' => UploadedFile::fake()->image('logo.png'),
        ], ['Accept' => 'application/json'])->assertOk()->assertJsonPath('data.next', 'product');
        $this->assertSame('My New Shop', $a->fresh()->name);

        $this->freshAuth()->withToken($token)->postJson($api('/product'), ['name' => 'Watch X', 'regular_price' => 1000, 'sales_price' => 800])
            ->assertOk();
        $this->assertSame('Watch X', tenancy()->runAs($a, fn () => Product::first()->name));

        $this->freshAuth()->withToken($token)->postJson($api('/delivery'), ['areas' => [
            ['area_name' => 'ঢাকা', 'delivery_charge' => 60], ['area_name' => 'ঢাকার বাইরে', 'delivery_charge' => 120],
        ]])->assertOk();
        $this->assertSame(['ঢাকা', 'ঢাকার বাইরে'], tenancy()->runAs($a, fn () => DeliveryArea::orderBy('id')->pluck('area_name')->all()));

        $this->freshAuth()->withToken($token)->postJson($api('/contact'), ['whatsapp_number' => '01900000000', 'messenger_url' => 'https://m.me/shop'])
            ->assertOk();
        $this->freshAuth()->withToken($token)->postJson($api('/finish'))->assertOk()->assertJsonPath('data.completed', true);

        $values = $this->freshAuth()->withToken($token)->getJson($api(''))->json('data.values');
        $this->assertSame('01900000000', $values['whatsapp_number']);
        $this->assertStringStartsWith("uploads/tenants/{$a->id}/settings/", $values['logo']);

        $this->freshAuth()->withToken($token)->postJson($api('/nope'))->assertNotFound();
        File::deleteDirectory(public_path("uploads/tenants/{$a->id}"));
    }

    public function test_staff_without_settings_permission_cannot_use_the_wizard(): void
    {
        $a = $this->makeTenant('onboard-b');
        $this->makeStaff($a);
        $token = $this->loginToken($a, 'staff@shop.test');

        $this->freshAuth()->withToken($token)->postJson($this->shopUrl($a, 'api/v1/saas/onboarding/contact'), [])->assertForbidden();
    }
}
