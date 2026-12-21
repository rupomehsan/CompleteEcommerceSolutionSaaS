<?php

namespace Tests\Feature\Saas;

use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Modules\Management\ProductManagement\ProductCategory\Database\Models\Model as Category;
use Tests\TenancyTestCase;

/** Phase 5: the package decides the storefront, and the business pages exist only on Professional. */
class StorefrontThemeTest extends TenancyTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_each_package_has_its_own_home_page(): void
    {
        foreach (['basic' => 'Themes/SingleProduct/Index', 'medium' => 'Themes/MultiProduct/Index', 'pro' => 'Themes/Business/Home'] as $plan => $page) {
            $this->get($this->shopUrl($this->makeTenant('th-' . $plan, 'active', $plan)))->assertOk()
                ->assertInertia(fn ($p) => $p->component($page, false));
        }
    }

    public function test_business_pages_are_404_on_other_packages(): void
    {
        foreach (['basic', 'medium'] as $plan) {
            $shop = $this->makeTenant('no-' . $plan, 'active', $plan);
            foreach (['shop', 'cart', 'checkout', 'blog'] as $path) {
                $this->get($this->shopUrl($shop, $path))->assertNotFound();
            }
        }
        $this->get($this->centralUrl('shop'))->assertNotFound();
    }

    public function test_product_pages_only_show_the_shops_own_active_products(): void
    {
        $a = $this->makeTenant('biz-a');
        $b = $this->makeTenant('biz-b');
        $mine   = tenancy()->runAs($a, fn () => Product::create(['name' => 'Mine', 'regular_price' => 100, 'sales_price' => 80, 'status' => 'active']));
        $hidden = tenancy()->runAs($a, fn () => Product::create(['name' => 'Hidden', 'regular_price' => 5, 'status' => 'inactive']));
        $theirs = tenancy()->runAs($b, fn () => Product::create(['name' => 'Theirs', 'regular_price' => 100, 'status' => 'active']));

        $this->get($this->shopUrl($a, 'product/' . $mine->slug))->assertOk()
            ->assertInertia(fn ($p) => $p->component('Themes/Business/Product', false)->where('product.price', 80)->where('product.old', 100));
        $this->get($this->shopUrl($a, 'product/' . $hidden->slug))->assertNotFound();
        $this->get($this->shopUrl($a, 'product/' . $theirs->slug))->assertNotFound();

        // ?ids= must not reveal another shop's product
        $this->get($this->shopUrl($a, "cart?ids={$mine->id},{$theirs->id}"))->assertInertia(fn ($p) => $p->has('products', 1)->where('products.0.name', 'Mine'));
        $this->get($this->shopUrl($a, 'shop'))->assertInertia(fn ($p) => $p->where('products.total', 1));
    }

    public function test_category_page_includes_sub_categories_and_filters_by_the_real_price(): void
    {
        $shop = $this->makeTenant('biz-c');
        [$parent] = tenancy()->runAs($shop, function () {
            $parent = Category::create(['category_name' => 'Parent', 'status' => 'active']);
            $child  = Category::create(['category_name' => 'Child', 'parent_category_id' => $parent->id, 'status' => 'active']);
            Product::create(['name' => 'In child', 'category_id' => $child->id, 'regular_price' => 500, 'sales_price' => 90, 'status' => 'active']);
            Product::create(['name' => 'Elsewhere', 'regular_price' => 50, 'status' => 'active']);

            return [$parent];
        });

        $this->get($this->shopUrl($shop, 'category/' . $parent->slug))->assertInertia(fn ($p) => $p->where('products.total', 1)->where('products.data.0.name', 'In child'));
        $this->get($this->shopUrl($shop, 'shop?max=100&sort=price-high'))->assertInertia(fn ($p) => $p->where('products.total', 2)->where('products.data.0.name', 'In child'));
        $this->get($this->shopUrl($shop, 'category/nope'))->assertNotFound();
    }

    public function test_a_suspended_shop_closes_its_business_pages_too(): void
    {
        $this->get($this->shopUrl($this->makeTenant('biz-d', 'suspended'), 'shop'))->assertStatus(402);
    }
}
