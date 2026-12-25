<?php

namespace Tests\Feature\Saas;

use Modules\Management\ConfigurationManagement\District\Database\Models\Model as District;
use Modules\Management\ConfigurationManagement\Division\Database\Models\Model as Division;
use Modules\Management\ConfigurationManagement\Upazila\Database\Models\Model as Station;
use Modules\Management\DeliveryManagement\DeliveryArea\Database\Models\Model as DeliveryArea;
use Modules\Management\OrderManagement\Order\Database\Models\Model as Order;
use Modules\Management\ProductManagement\Brand\Database\Models\Model as Brand;
use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Modules\Management\SaaSManagement\Tenant\Database\Seeders\Pro\GeoSeeder;
use Tests\TenancyTestCase;

/** Pro checkout (division > district > station sets the delivery charge) and the fuller product form. */
class ProCheckoutAndProductFieldsTest extends TenancyTestCase
{
    private function shopWithAreas(string $slug): array
    {
        $tenant = $this->makeTenant($slug);
        $product = tenancy()->runAs($tenant, function () {
            foreach ([
                ['Outside Dhaka', '', '', '', 130],
                ['Dhaka division', 'Dhaka', '', '', 100],
                ['Inside Dhaka', 'Dhaka', 'Dhaka', '', 60],
                ['Savar', 'Dhaka', 'Dhaka', 'Savar', 90],
            ] as [$name, $division, $district, $thana, $charge]) {
                DeliveryArea::create(['area_name' => $name, 'division' => $division, 'district' => $district, 'thana' => $thana, 'delivery_charge' => $charge, 'status' => 'active']);
            }

            return Product::create(['name' => 'Borka', 'regular_price' => 3000, 'status' => 'active']);
        });

        return [$tenant, $product];
    }

    private function order(array $where, $tenant, $product, array $extra = [])
    {
        return $this->postJson($this->shopUrl($tenant, 'api/v1/public/place-order'), array_merge([
            'customer_name' => 'Karim', 'customer_phone' => '01700000000', 'delivery_address' => 'House 4, Road 2',
            'shipping_charge' => 1,   // ignored: the place decides
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
        ], $where, $extra));
    }

    public function test_the_most_specific_delivery_area_sets_the_charge(): void
    {
        [$tenant, $product] = $this->shopWithAreas('geo-a');

        $this->order(['delivery_division' => 'Dhaka', 'delivery_district' => 'Dhaka', 'delivery_thana' => 'Savar'], $tenant, $product)
            ->assertCreated()->assertJsonPath('total_amount', 3090);
        $this->order(['delivery_division' => 'Dhaka', 'delivery_district' => 'Dhaka', 'delivery_thana' => 'Gulshan'], $tenant, $product)
            ->assertCreated()->assertJsonPath('total_amount', 3060);
        $this->order(['delivery_division' => 'Dhaka', 'delivery_district' => 'Gazipur'], $tenant, $product)
            ->assertCreated()->assertJsonPath('total_amount', 3100);
        $this->order(['delivery_division' => 'Sylhet', 'delivery_district' => 'Sylhet', 'delivery_thana' => 'Kotwali'], $tenant, $product)
            ->assertCreated()->assertJsonPath('total_amount', 3130);

        $order = tenancy()->runAs($tenant, fn () => Order::where('delivery_thana', 'Savar')->first());
        $this->assertSame('Dhaka', $order->delivery_division);
        $this->assertSame('Dhaka', $order->delivery_district);
        $this->assertEquals(90, (float) $order->shipping_charge);
    }

    public function test_a_place_no_area_covers_is_refused(): void
    {
        $tenant = $this->makeTenant('geo-b');
        $product = tenancy()->runAs($tenant, function () {
            DeliveryArea::create(['area_name' => 'Dhaka only', 'division' => 'Dhaka', 'delivery_charge' => 60, 'status' => 'active']);

            return Product::create(['name' => 'Borka', 'regular_price' => 3000, 'status' => 'active']);
        });

        $this->order(['delivery_division' => 'Sylhet', 'delivery_district' => 'Sylhet'], $tenant, $product)->assertStatus(422);
        $this->order(['delivery_division' => 'Dhaka', 'delivery_district' => 'Gazipur'], $tenant, $product)->assertCreated();
    }

    public function test_the_checkout_page_gets_the_places_of_its_own_shop(): void
    {
        $this->withoutVite();
        $a = $this->makeTenant('geo-c');
        $b = $this->makeTenant('geo-d');
        tenancy()->runAs($a, fn () => (new GeoSeeder())->run());
        tenancy()->runAs($b, fn () => Division::create(['name' => 'Only B']));

        $page = $this->get($this->shopUrl($a, 'checkout'))->assertOk()->viewData('page');
        $geo = collect($page['props']['geo']);

        $this->assertCount(8, $geo);
        $this->assertSame(64, $geo->sum(fn ($d) => count($d['districts'])));
        $this->assertNotContains('Only B', $geo->pluck('name')->all());
        $dhaka = collect($geo->firstWhere('name', 'Dhaka')['districts'])->firstWhere('name', 'Dhaka');
        $this->assertContains('Savar', collect($dhaka['stations'])->pluck('name')->all());
    }

    public function test_the_geo_seeder_is_safe_to_run_again_and_hides_made_up_places_when_asked(): void
    {
        $tenant = $this->makeTenant('geo-e');

        tenancy()->runAs($tenant, function () {
            $odd = District::create(['name' => 'Made up', 'division_id' => 1]);
            (new GeoSeeder())->run();
            (new GeoSeeder())->run();
            $this->assertSame(8, Division::count());
            $this->assertSame(65, District::count());     // 64 + the made up one, untouched without tidy

            $seeder = new GeoSeeder();
            $seeder->tidy = true;
            $seeder->run();
            $this->assertSame(64, District::count());
            $this->assertNull(District::find($odd->id));
            $this->assertNotNull(District::withTrashed()->find($odd->id));   // soft deleted, never destroyed
            $this->assertGreaterThan(20, Station::count());
        });
    }

    public function test_every_product_field_of_the_pro_form_is_saved_and_returned(): void
    {
        $tenant = $this->makeTenant('prod-a');
        $this->makeOwner($tenant);
        $brand = tenancy()->runAs($tenant, fn () => Brand::create(['name' => 'Shokher', 'status' => 'active']));
        $token = $this->loginToken($tenant);
        $api = fn (string $path) => $this->shopUrl($tenant, 'api/v1/products/' . $path);

        $fields = [
            'name' => 'Jasmine Adjust Koti Borka', 'regular_price' => 4250, 'brand_id' => $brand->id,
            'product_type' => 'Ready made', 'code' => 'SKB-001', 'contact_number' => '01700000000',
            'chest' => '40 inch', 'length' => '54 inch', 'sleeve' => '23 inch', 'waist' => '38 inch', 'size_ratio' => '1:2:1',
            'fabrication' => 'Korean Nida', 'fabrication_gsm_ounce' => '200 GSM',
            'low_stock' => 5, 'reward_points' => 20, 'avg_cost_price' => 2100, 'last_purchase_price' => 2200, 'average_costing_price' => 2150,
            'has_variant' => 1, 'is_package' => 0, 'is_demo' => '', 'is_product_qty_multiply' => 1, 'meta_keywords' => 'borka, koti',
        ];
        $this->freshAuth()->withToken($token)->postJson($api('store'), $fields)->assertSuccessful();

        $product = tenancy()->runAs($tenant, fn () => Product::where('name', 'Jasmine Adjust Koti Borka')->first());
        $this->assertSame($brand->id, (int) $product->brand_id);
        $this->assertSame('Korean Nida', $product->fabrication);
        $this->assertSame('54 inch', $product->length);
        $this->assertEquals(2150, (float) $product->average_costing_price);
        $this->assertSame([1, 0, 0, 1], [(int) $product->has_variant, (int) $product->is_package, (int) $product->is_demo, (int) $product->is_product_qty_multiply]);

        // a brand of another shop is refused
        $other = $this->makeTenant('prod-b');
        $foreign = tenancy()->runAs($other, fn () => Brand::create(['name' => 'Theirs', 'status' => 'active']));
        $this->freshAuth()->withToken($token)->postJson($api('store'), ['name' => 'X', 'regular_price' => 1, 'brand_id' => $foreign->id])->assertStatus(422);
    }
}
