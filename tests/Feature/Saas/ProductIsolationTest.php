<?php

namespace Tests\Feature\Saas;

use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Tests\TenancyTestCase;

/** F2.1 — BelongsToTenant on the pilot module (Product). */
class ProductIsolationTest extends TenancyTestCase
{
    public function test_a_shop_only_sees_its_own_products(): void
    {
        $a = $this->makeTenant('prod-a');
        $b = $this->makeTenant('prod-b');
        tenancy()->runAs($a, fn () => Product::create(['name' => 'Only in A', 'status' => 'active']));
        tenancy()->runAs($b, fn () => Product::create(['name' => 'Only in B', 'status' => 'active']));

        $this->getJson($this->shopUrl($a, 'api/v1/products'))
            ->assertOk()
            ->assertJsonFragment(['name' => 'Only in A'])
            ->assertJsonMissing(['name' => 'Only in B'])
            ->assertJsonPath('data.active_data_count', 1);

        $this->getJson($this->shopUrl($b, 'api/v1/products'))
            ->assertOk()
            ->assertJsonFragment(['name' => 'Only in B'])
            ->assertJsonMissing(['name' => 'Only in A']);
    }

    public function test_tenant_id_is_filled_in_automatically(): void
    {
        $a = $this->makeTenant('prod-c');
        $p = tenancy()->runAs($a, fn () => Product::create(['name' => 'Auto', 'status' => 'active']));

        $this->assertSame($a->id, (int) $p->tenant_id);
    }

    public function test_no_shop_means_no_rows_fail_closed(): void
    {
        $a = $this->makeTenant('prod-d');
        tenancy()->runAs($a, fn () => Product::create(['name' => 'Hidden', 'status' => 'active']));

        $this->assertSame(0, Product::count());
        $this->assertSame(0, Product::withTrashed()->count());
        $this->assertNull(Product::where('name', 'Hidden')->first());
    }

    public function test_creating_without_a_shop_throws(): void
    {
        $this->expectException(\RuntimeException::class);
        Product::create(['name' => 'Orphan']);
    }

    public function test_central_mode_sees_every_shop(): void
    {
        $a = $this->makeTenant('prod-e');
        $b = $this->makeTenant('prod-f');
        tenancy()->runAs($a, fn () => Product::create(['name' => 'A1', 'status' => 'active']));
        tenancy()->runAs($b, fn () => Product::create(['name' => 'B1', 'status' => 'active']));

        $count = tenancy()->runCentral(fn () => Product::whereIn('tenant_id', [$a->id, $b->id])->count());
        $this->assertSame(2, $count);
    }

    public function test_a_row_cannot_be_moved_to_another_shop(): void
    {
        $a = $this->makeTenant('prod-g');
        $b = $this->makeTenant('prod-h');
        $p = tenancy()->runAs($a, fn () => Product::create(['name' => 'Stay', 'status' => 'active']));

        tenancy()->runAs($a, fn () => $p->update(['tenant_id' => $b->id, 'name' => 'Stay 2']));

        $fresh = tenancy()->runAs($a, fn () => Product::find($p->id));
        $this->assertSame($a->id, (int) $fresh->tenant_id);
        $this->assertSame('Stay 2', $fresh->name);
    }

    public function test_bulk_updates_stay_inside_the_shop(): void
    {
        $a = $this->makeTenant('prod-i');
        $b = $this->makeTenant('prod-j');
        $pa = tenancy()->runAs($a, fn () => Product::create(['name' => 'A', 'status' => 'active']));
        $pb = tenancy()->runAs($b, fn () => Product::create(['name' => 'B', 'status' => 'active']));

        // shop A tries to deactivate both ids (like BulkActions does)
        tenancy()->runAs($a, fn () => Product::whereIn('id', [$pa->id, $pb->id])->update(['status' => 'inactive']));

        $this->assertSame('active', tenancy()->runAs($b, fn () => Product::find($pb->id)->status));
        $this->assertSame('inactive', tenancy()->runAs($a, fn () => Product::find($pa->id)->status));
    }
}
