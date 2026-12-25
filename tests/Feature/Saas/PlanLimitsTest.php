<?php

namespace Tests\Feature\Saas;

use App\Jobs\NotifyPlanLimitReached;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Route;
use Modules\Management\DeliveryManagement\DeliveryArea\Database\Models\Model as DeliveryArea;
use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Tests\TenancyTestCase;

/** F5.1 — plan limits and plan features. */
class PlanLimitsTest extends TenancyTestCase
{
    public function test_product_limit_blocks_new_products(): void
    {
        $basic = $this->makeTenant('lim-a', 'active', 'basic');
        $this->makeOwner($basic);
        $limit = (int) $basic->plan->limits['max_products'];
        $this->assertSame(1, $limit, 'Basic sells one product');
        tenancy()->runAs($basic, function () use ($limit) {
            for ($i = 1; $i <= $limit; $i++) {
                Product::create(['name' => "P$i", 'status' => 'active']);
            }
        });
        $token = $this->loginToken($basic);

        $this->freshAuth()->withToken($token)->postJson($this->shopUrl($basic, 'api/v1/products/store'), ['name' => 'Two', 'regular_price' => 10])
            ->assertForbidden()->assertJsonPath('data.code', 'plan_limit');

        $pro = $this->makeTenant('lim-b', 'active', 'pro');            // unlimited
        $this->makeOwner($pro, 'pro@test.com');
        tenancy()->runAs($pro, fn () => Product::create(['name' => 'One', 'status' => 'active']));
        $this->freshAuth()->withToken($this->loginToken($pro, 'pro@test.com'))
            ->postJson($this->shopUrl($pro, 'api/v1/products/store'), ['name' => 'Two', 'regular_price' => 10])->assertSuccessful();
    }

    public function test_staff_limit_blocks_new_users(): void
    {
        $basic = $this->makeTenant('lim-c', 'active', 'basic');   // max_staff = 1 (the owner)
        $this->makeOwner($basic);

        $this->freshAuth()->withToken($this->loginToken($basic))->postJson($this->shopUrl($basic, 'api/v1/users/store'), [
            'name' => 'New', 'email' => 'new@test.com', 'password' => 'secret-123',
        ])->assertForbidden()->assertJsonPath('data.code', 'plan_limit');
    }

    public function test_order_limit_is_soft(): void
    {
        Bus::fake([NotifyPlanLimitReached::class]);
        Plan::create(['name' => 'Tiny', 'slug' => 'tiny', 'limits' => ['max_orders_per_month' => 1]]);
        $shop = $this->makeTenant('lim-d', 'active', 'tiny');
        $product = tenancy()->runAs($shop, function () {
            DeliveryArea::create(['area_name' => 'Dhaka', 'delivery_charge' => 60, 'status' => 'active']);
            return Product::create(['name' => 'W', 'regular_price' => 100, 'status' => 'active']);
        });
        $order = fn () => $this->postJson($this->shopUrl($shop, 'api/v1/public/place-order'), [
            'customer_name' => 'C', 'customer_phone' => '01700000000', 'delivery_address' => 'D', 'shipping_charge' => 60,
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ]);

        $order()->assertCreated();
        Bus::assertNotDispatched(NotifyPlanLimitReached::class);

        $order()->assertCreated();                                      // still accepted
        Bus::assertDispatched(NotifyPlanLimitReached::class);
    }

    public function test_plan_feature_middleware(): void
    {
        Route::middleware(['api', 'plan.feature:custom_domain'])->get('api/__feature-check', fn () => 'ok');
        $this->closeFeature('basic', 'custom_domain');   // a plan without the feature
        $basic = $this->makeTenant('lim-e', 'active', 'basic');
        $pro     = $this->makeTenant('lim-f', 'active', 'pro');

        $this->getJson($this->shopUrl($basic, 'api/__feature-check'))->assertForbidden()->assertJsonPath('code', 'plan_feature');
        $this->getJson($this->shopUrl($pro, 'api/__feature-check'))->assertOk();
    }
}
