<?php

namespace Tests\Feature\Saas;

use App\Jobs\SendFacebookPurchase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Http;
use Modules\Management\DeliveryManagement\DeliveryArea\Database\Models\Model as DeliveryArea;
use Modules\Management\MarketingManagement\Marketing\Database\Models\Config;
use Modules\Management\MarketingManagement\Marketing\Database\Models\Lead;
use Modules\Management\OrderManagement\Order\Database\Models\Model as Order;
use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Tests\TenancyTestCase;

/** Marketing tools: every package gets all of them. */
class MarketingTest extends TenancyTestCase
{
    private function shopWithProduct(string $slug, string $plan)
    {
        $shop = $this->makeTenant($slug, 'active', $plan);
        $this->makeOwner($shop);
        $product = tenancy()->runAs($shop, function () {
            DeliveryArea::create(['area_name' => 'Dhaka', 'delivery_charge' => 60, 'status' => 'active']);
            return Product::create(['name' => 'Watch', 'regular_price' => 100, 'status' => 'active']);
        });
        return [$shop, $product];
    }

    public function test_every_package_can_save_settings_and_secret_stays_server_side(): void
    {
        foreach (['basic', 'medium', 'pro'] as $i => $plan) {
            [$shop] = $this->shopWithProduct("mk-$plan", $plan);
            $token = $this->loginToken($shop);

            $this->freshAuth()->withToken($token)->postJson($this->shopUrl($shop, 'api/v1/marketing/settings'), [
                'settings' => ['facebook_pixel_id' => '12345', 'tiktok_pixel_id' => 'TT1', 'whatsapp_number' => '8801700000000'],
                'secrets'  => ['fb_capi_token' => 'SECRET-TOKEN'],
            ])->assertOk()->assertJsonPath('data.secrets_set.fb_capi_token', true);

            $admin = $this->freshAuth()->withToken($token)->getJson($this->shopUrl($shop, 'api/v1/marketing/settings'))->assertOk();
            $this->assertStringNotContainsString('SECRET-TOKEN', $admin->getContent());

            $public = $this->freshAuth()->getJson($this->shopUrl($shop, 'api/v1/public/marketing-config'))->assertOk();
            $public->assertJsonPath('data.facebook_pixel_id', '12345');
            $this->assertStringNotContainsString('SECRET-TOKEN', $public->getContent());
        }
    }

    public function test_public_settings_hide_mail_secrets_from_visitors(): void
    {
        [$shop] = $this->shopWithProduct('mk-sec', 'basic');
        tenancy()->runAs($shop, function () {
            $m = \Modules\Management\SettingManagement\WebsiteSettings\Database\Models\Model::create(['title' => 'mail_password', 'status' => 'active']);
            $m->setting_values()->create(['value' => 'HUNTER2']);
        });
        $r = $this->freshAuth()->getJson($this->shopUrl($shop, 'api/v1/public/website-settings?get_all=1'))->assertOk();
        $this->assertStringNotContainsString('HUNTER2', $r->getContent());
    }

    public function test_order_keeps_attribution_converts_lead_and_sends_capi(): void
    {
        Bus::fake([SendFacebookPurchase::class]);
        [$shop, $product] = $this->shopWithProduct('mk-ord', 'basic');

        $this->postJson($this->shopUrl($shop, 'api/v1/public/lead'), ['phone' => '01700000000', 'attribution' => ['utm_source' => 'facebook']])->assertOk();

        $this->postJson($this->shopUrl($shop, 'api/v1/public/place-order'), [
            'customer_name' => 'C', 'customer_phone' => '01700000000', 'delivery_address' => 'D', 'shipping_charge' => 60,
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
            'attribution' => ['utm_source' => 'facebook', 'utm_campaign' => 'eid', 'fbclid' => 'abc', 'evil' => 'x'],
        ])->assertCreated();

        tenancy()->runAs($shop, function () {
            $o = Order::first();
            $this->assertSame('facebook', $o->utm_source);
            $this->assertSame('eid', $o->utm_campaign);
            $this->assertSame('converted', Lead::first()->status);
        });
        Bus::assertDispatched(SendFacebookPurchase::class);

        $token = $this->loginToken($shop);
        $rep = $this->freshAuth()->withToken($token)->getJson($this->shopUrl($shop, 'api/v1/marketing/report'))->assertOk();
        $rep->assertJsonPath('data.rows.0.name', 'facebook')->assertJsonPath('data.total_orders', 1);
    }

    public function test_capi_job_posts_hashed_purchase_with_dedupe_id(): void
    {
        Http::fake(['graph.facebook.com/*' => Http::response(['events_received' => 1])]);
        [$shop, $product] = $this->shopWithProduct('mk-capi', 'basic');
        $orderId = tenancy()->runAs($shop, function () {
            $c = Config::current();
            $c->data = ['facebook_pixel_id' => '999'];
            $c->secrets = encrypt(json_encode(['fb_capi_token' => 'TOK']));
            $c->save();
            return Order::create(['order_number' => 'ORD-X', 'customer_name' => 'A B', 'customer_phone' => '01700000000', 'delivery_address' => 'x',
                'subtotal' => 100, 'shipping_charge' => 0, 'discount_amount' => 0, 'total_amount' => 100, 'status' => 'active'])->id;
        });
        tenancy()->runAs($shop, fn () => (new SendFacebookPurchase($orderId))->handle());

        Http::assertSent(function ($req) {
            $e = $req['data'][0];
            return str_contains($req->url(), '/999/events') && $e['event_id'] === 'ORD-X' && $e['event_name'] === 'Purchase'
                && strlen($e['user_data']['ph'][0]) === 64;
        });
    }

    public function test_catalog_feed_lists_active_products(): void
    {
        [$shop] = $this->shopWithProduct('mk-feed', 'medium');
        $xml = $this->getJson($this->shopUrl($shop, 'api/v1/public/catalog-feed'))->assertOk()->getContent();
        $this->assertStringContainsString('<g:id>', $xml);
        $this->assertStringContainsString('Watch', $xml);
    }
}
