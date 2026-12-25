<?php

namespace Tests\Feature\Saas;

use Database\Seeders\BorkaDemoSeeder;
use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Modules\Management\ProductManagement\ProductCategory\Database\Models\Model as Category;
use Tests\TenancyTestCase;

/** The Professional demo shop is a borka store built from the photos in public/uploads/ProductManagement/borka. */
class BorkaDemoSeederTest extends TenancyTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        if (!BorkaDemoSeeder::catalog()) {
            $this->markTestSkipped('The borka photos are not on this machine (public/uploads is not in git).');
        }
    }

    public function test_the_demo_shop_gets_every_photographed_product_and_other_shops_are_untouched(): void
    {
        $shop  = $this->makeTenant('borka-a');
        $other = $this->makeTenant('borka-b');
        $mine  = tenancy()->runAs($other, fn () => Product::create(['name' => 'Not a borka', 'regular_price' => 10, 'status' => 'active'])->id);

        tenancy()->runAs($shop, fn () => app(BorkaDemoSeeder::class)->run());

        $catalog = BorkaDemoSeeder::catalog();
        $products = tenancy()->runAs($shop, fn () => Product::query()->orderBy('id')->get());
        $this->assertCount(count($catalog), $products);
        $this->assertSame($catalog[0]['name'], $products[0]->name);

        tenancy()->runAs($shop, function () use ($products, $catalog) {
            foreach ($products as $i => $product) {
                $this->assertCount(count($catalog[$i]['files']), $product->images());
                foreach ($product->images() as $image) {
                    $this->assertFileExists(public_path($image));
                }
                $this->assertGreaterThan(0, $product->finalPrice());
                $this->assertNotNull($product->category_id);
                $this->assertGreaterThan(0, $product->attributeOptions()->count(), 'a borka needs a size');
            }
        });
        $this->assertSame(6, tenancy()->runAs($shop, fn () => Category::query()->count()));

        // the other shop keeps its own product and gets none of ours
        $this->assertSame(1, tenancy()->runAs($other, fn () => Product::query()->count()));
        $this->assertSame('Not a borka', tenancy()->runAs($other, fn () => Product::find($mine)->name));
    }

    public function test_running_it_again_changes_nothing(): void
    {
        $shop = $this->makeTenant('borka-c');
        tenancy()->runAs($shop, fn () => app(BorkaDemoSeeder::class)->run());
        $first = tenancy()->runAs($shop, fn () => Product::query()->orderBy('id')->pluck('slug', 'id')->all());

        tenancy()->runAs($shop, fn () => app(BorkaDemoSeeder::class)->run());
        $second = tenancy()->runAs($shop, fn () => Product::query()->orderBy('id')->pluck('slug', 'id')->all());

        $this->assertSame($first, $second);
    }

    public function test_the_storefront_shows_the_borka_products(): void
    {
        $shop = $this->makeTenant('borka-d');
        tenancy()->runAs($shop, fn () => app(BorkaDemoSeeder::class)->run());
        $first = tenancy()->runAs($shop, fn () => Product::query()->orderBy('id')->first());

        $this->get($this->shopUrl($shop, 'product/' . $first->slug))->assertOk()->assertInertia(fn ($p) => $p
            ->where('product.name', $first->name)
            ->has('product.images', 2)
            ->has('product.attributes', 1)
            ->whereNot('product.specification', null));
    }
}
