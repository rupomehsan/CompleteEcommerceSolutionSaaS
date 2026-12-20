<?php

namespace Tests\Feature\Saas;

use Modules\Management\DeliveryManagement\DeliveryArea\Database\Models\Model as DeliveryArea;
use Modules\Management\OrderManagement\Order\Database\Models\Model as Order;
use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Modules\Management\PromoCodeManagement\PromoCode\Database\Models\Model as PromoCode;
use Tests\TenancyTestCase;

/** F0.2 — every amount of an order is calculated on the server. */
class PlaceOrderPriceTest extends TenancyTestCase
{
    private function payload(int $productId, array $overrides = []): array
    {
        return array_merge([
            'customer_name'    => 'Karim',
            'customer_phone'   => '01700000000',
            'delivery_address' => 'Dhaka',
            'shipping_charge'  => 60,
            'subtotal'         => 1,
            'discount_amount'  => 0,
            'total_amount'     => 61,
            'items'            => [[
                'product_id'   => $productId,
                'product_name' => 'Anything',
                'quantity'     => 2,
                'unit_price'   => 1,          // tampered
                'total_price'  => 2,
            ]],
        ], $overrides);
    }

    private function seedShop(string $slug): array
    {
        $tenant = $this->makeTenant($slug);

        $product = tenancy()->runAs($tenant, function () {
            DeliveryArea::create(['area_name' => 'Dhaka', 'delivery_charge' => 60, 'status' => 'active']);
            return Product::create(['name' => 'Watch', 'regular_price' => 3500, 'sales_price' => 2499, 'status' => 'active']);
        });

        return [$tenant, $product];
    }

    public function test_tampered_prices_are_replaced_by_server_prices(): void
    {
        [$tenant, $product] = $this->seedShop('price-a');

        $this->postJson($this->shopUrl($tenant, 'api/v1/public/place-order'), $this->payload($product->id))
            ->assertCreated()
            ->assertJsonPath('total_amount', 2499 * 2 + 60);

        $order = tenancy()->runAs($tenant, fn () => Order::latest('id')->first());
        $this->assertEquals(4998, (float) $order->subtotal);
        $this->assertEquals(60, (float) $order->shipping_charge);
        $this->assertEquals(5058, (float) $order->total_amount);

        $item = tenancy()->runAs($tenant, fn () => $order->hasMany(\Modules\Management\OrderManagement\Order\Database\Models\OrderItemModel::class, 'order_id')->first());
        $this->assertEquals(2499, (float) $item->unit_price);
        $this->assertSame('Watch', $item->product_name);
        $this->assertSame($tenant->id, (int) $item->tenant_id);
    }

    public function test_unknown_shipping_charge_is_rejected(): void
    {
        [$tenant, $product] = $this->seedShop('price-b');

        $this->postJson($this->shopUrl($tenant, 'api/v1/public/place-order'), $this->payload($product->id, ['shipping_charge' => 5]))
            ->assertStatus(422);
    }

    public function test_another_shops_product_cannot_be_ordered(): void
    {
        [$shopA] = $this->seedShop('price-c');
        [, $productOfB] = $this->seedShop('price-d');

        $this->postJson($this->shopUrl($shopA, 'api/v1/public/place-order'), $this->payload($productOfB->id))
            ->assertStatus(422);
    }

    public function test_promo_discount_is_recalculated_and_invalid_codes_give_nothing(): void
    {
        [$tenant, $product] = $this->seedShop('price-e');
        tenancy()->runAs($tenant, fn () => PromoCode::create([
            'code' => 'SAVE10', 'discount_type' => 'percentage', 'discount_value' => 10,
            'is_active' => 'yes', 'status' => 'active',
        ]));

        // valid code: client claims ৳4000 off, server gives 10% of 4998
        $this->postJson($this->shopUrl($tenant, 'api/v1/public/place-order'),
            $this->payload($product->id, ['promo_code_used' => 'save10', 'discount_amount' => 4000]))
            ->assertCreated()
            ->assertJsonPath('total_amount', 4998 + 60 - 500);

        // invalid code → no discount at all
        $this->postJson($this->shopUrl($tenant, 'api/v1/public/place-order'),
            $this->payload($product->id, ['promo_code_used' => 'NOPE', 'discount_amount' => 4000]))
            ->assertCreated()
            ->assertJsonPath('total_amount', 4998 + 60);
    }

    public function test_promo_codes_of_another_shop_do_not_apply(): void
    {
        [$shopA] = $this->seedShop('price-f');
        $shopB = $this->makeTenant('price-g');
        tenancy()->runAs($shopB, fn () => PromoCode::create([
            'code' => 'BONLY', 'discount_type' => 'fixed', 'discount_value' => 100, 'is_active' => 'yes', 'status' => 'active',
        ]));

        $this->postJson($this->shopUrl($shopA, 'api/v1/public/apply-promo'), ['code' => 'BONLY', 'subtotal' => 1000])
            ->assertStatus(404);
        $this->postJson($this->shopUrl($shopB, 'api/v1/public/apply-promo'), ['code' => 'BONLY', 'subtotal' => 1000])
            ->assertOk()->assertJsonPath('discount', 100);
    }
}
