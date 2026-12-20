<?php

namespace Tests\Feature\Saas;

use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Modules\Management\ProductManagement\ProductCategory\Database\Models\Model as Category;
use Tests\TenancyTestCase;

/** F2.1 — the admin product CRUD keeps working, and only inside its own shop. */
class ProductCrudApiTest extends TenancyTestCase
{
    public function test_owner_can_create_edit_delete_and_restore_products(): void
    {
        $a = $this->makeTenant('crud-a');
        $this->makeOwner($a);
        $category = tenancy()->runAs($a, fn () => Category::create(['category_name' => 'Watches', 'status' => 'active']));
        $token = $this->loginToken($a);
        $api = fn (string $path) => $this->shopUrl($a, 'api/v1/products/' . $path);

        // create
        $this->freshAuth()->withToken($token)->postJson($api('store'), [
            'name' => 'Classic Watch', 'regular_price' => 3500, 'sales_price' => 2499, 'category_id' => $category->id,
        ])->assertSuccessful();

        $product = tenancy()->runAs($a, fn () => Product::where('name', 'Classic Watch')->first());
        $this->assertNotNull($product);
        $this->assertSame($a->id, (int) $product->tenant_id);

        // show + edit
        $this->freshAuth()->withToken($token)->getJson($api($product->slug))->assertOk()->assertJsonFragment(['name' => 'Classic Watch']);
        $this->freshAuth()->withToken($token)->postJson($api('update/' . $product->slug), ['name' => 'Classic Watch v2', 'regular_price' => 3600])
            ->assertSuccessful();
        $this->assertSame('Classic Watch v2', tenancy()->runAs($a, fn () => Product::find($product->id)->name));

        // soft delete + restore
        $this->freshAuth()->withToken($token)->postJson($api('soft-delete'), ['slug' => $product->slug])->assertOk();
        $this->assertNull(tenancy()->runAs($a, fn () => Product::find($product->id)));
        $this->freshAuth()->withToken($token)->postJson($api('restore'), ['slug' => $product->slug])->assertSuccessful();
        $this->assertNotNull(tenancy()->runAs($a, fn () => Product::find($product->id)));
    }

    public function test_owner_cannot_touch_another_shops_product_or_category(): void
    {
        $a = $this->makeTenant('crud-b');
        $b = $this->makeTenant('crud-c');
        $this->makeOwner($a);
        $productOfB  = tenancy()->runAs($b, fn () => Product::create(['name' => 'B product', 'status' => 'active']));
        $categoryOfB = tenancy()->runAs($b, fn () => Category::create(['category_name' => 'B cat', 'status' => 'active']));
        $token = $this->loginToken($a);

        // B's slug is not found from shop A
        $this->freshAuth()->withToken($token)->postJson($this->shopUrl($a, 'api/v1/products/soft-delete'), ['slug' => $productOfB->slug])
            ->assertNotFound();
        $this->assertNotNull(tenancy()->runAs($b, fn () => Product::find($productOfB->id)), "B's product is untouched");

        // A cannot file a product under B's category
        $this->freshAuth()->withToken($token)->postJson($this->shopUrl($a, 'api/v1/products/store'), [
            'name' => 'Sneaky', 'regular_price' => 10, 'category_id' => $categoryOfB->id,
        ])->assertStatus(422);
    }
}
