<?php

namespace Tests\Feature\Saas;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Modules\Mail\SaasNoticeMail;
use Modules\Management\DeliveryManagement\DeliveryArea\Database\Models\Model as DeliveryArea;
use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Tests\TenancyTestCase;

/** F8.1 — rate limits, storage quota, export, health, failed-job alerts. */
class InfrastructureTest extends TenancyTestCase
{
    private function orderable(string $slug): array
    {
        $shop = $this->makeTenant($slug);
        $product = tenancy()->runAs($shop, function () {
            DeliveryArea::create(['area_name' => 'Dhaka', 'delivery_charge' => 60, 'status' => 'active']);
            return Product::create(['name' => 'W', 'regular_price' => 100, 'status' => 'active']);
        });

        return [$shop, fn () => $this->postJson($this->shopUrl($shop, 'api/v1/public/place-order'), [
            'customer_name' => 'C', 'customer_phone' => '01700000000', 'delivery_address' => 'D', 'shipping_charge' => 60,
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ])];
    }

    public function test_order_form_is_rate_limited_per_shop_and_ip(): void
    {
        [, $orderA] = $this->orderable('rl-a');
        [, $orderB] = $this->orderable('rl-b');

        foreach (range(1, 5) as $i) {
            $orderA()->assertCreated();
        }
        $orderA()->assertStatus(429);
        $orderB()->assertCreated();            // another shop is not affected
    }

    public function test_storage_quota_blocks_uploads(): void
    {
        Plan::create(['name' => 'Tiny Disk', 'slug' => 'tiny-disk', 'limits' => ['storage_mb' => 1]]);
        $shop = $this->makeTenant('quota-a', 'active', 'tiny-disk');
        $this->makeOwner($shop);
        $token = $this->loginToken($shop);

        $this->freshAuth()->withToken($token)->post($this->shopUrl($shop, 'api/v1/products/store'), [
            'name' => 'Big', 'regular_price' => 10, 'image' => UploadedFile::fake()->create('big.jpg', 2048, 'image/jpeg'),
        ], ['Accept' => 'application/json'])->assertForbidden()->assertJsonPath('data.code', 'plan_limit');

        File::deleteDirectory(public_path("uploads/tenants/{$shop->id}"));
    }

    public function test_export_contains_only_the_shops_data_and_no_passwords(): void
    {
        $a = $this->makeTenant('exp-a');
        $b = $this->makeTenant('exp-b');
        $this->makeOwner($a);
        tenancy()->runAs($a, fn () => Product::create(['name' => 'Export me', 'status' => 'active']));
        tenancy()->runAs($b, fn () => Product::create(['name' => 'Not mine', 'status' => 'active']));
        $path = storage_path('app/exports/test-exp-a.json');

        $this->artisan('saas:export-tenant', ['tenant' => 'exp-a', '--path' => $path])->assertSuccessful();

        $json = json_decode(file_get_contents($path), true);
        @unlink($path);
        $this->assertSame(['Export me'], array_column($json['tables']['products'], 'name'));
        $this->assertArrayNotHasKey('password', $json['tables']['users'][0]);
        $this->assertArrayNotHasKey('subscriptions', $json['tables'], 'billing records are not shop content');

        // the owner can download the same from the admin
        $res = $this->freshAuth()->withToken($this->loginToken($a))->get($this->shopUrl($a, 'api/v1/saas/export'));
        $res->assertOk()->assertDownload('exp-a-export-' . now()->format('Y-m-d') . '.json');
        $file = $res->baseResponse->getFile()->getPathname();          // a file download, not a stream
        $body = file_get_contents($file);
        @unlink($file);
        $this->assertStringContainsString('Export me', $body);
        $this->assertStringNotContainsString('Not mine', $body);
    }

    public function test_health_endpoint(): void
    {
        $this->getJson($this->centralUrl('health'))->assertOk()->assertJsonPath('checks.database', 'ok')->assertJsonPath('checks.cache', 'ok');
    }

    public function test_failed_jobs_are_reported_with_the_shop(): void
    {
        Mail::fake();
        Log::spy();
        config(['tenancy.alert_email' => 'ops@platform.test']);
        $shop = $this->makeTenant('fail-a');

        try {
            tenancy()->runAs($shop, function () {
                dispatch(function () { throw new \RuntimeException('boom'); });
            });
        } catch (\RuntimeException) {
        }

        Log::shouldHaveReceived('critical')->withArgs(fn ($msg, $ctx) => $msg === 'Queued job failed' && $ctx['tenant_id'] === $shop->id)->once();
        Mail::assertSent(SaasNoticeMail::class, fn ($m) => $m->hasTo('ops@platform.test'));
    }
}
