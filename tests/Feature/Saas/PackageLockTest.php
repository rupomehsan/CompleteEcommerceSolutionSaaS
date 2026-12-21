<?php

namespace Tests\Feature\Saas;

use App\Support\CurrentPackage;
use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Tests\TenancyTestCase;

/** The API refuses modules closed in the package, on a real shop with a real login. */
class PackageLockTest extends TenancyTestCase
{
    private function getAs(string $package, string $path)
    {
        $this->app['env'] = 'local';
        config(['packages.switcher' => true]);

        $shop = $this->makeTenant('shop-' . $package);
        $this->makeOwner($shop);

        return $this->withToken($this->loginToken($shop))
            ->withHeaders([CurrentPackage::PREVIEW_HEADER => $package])
            ->getJson($this->shopUrl($shop, $path));
    }

    public function test_blog_is_closed_in_basic_even_for_the_owner(): void
    {
        $this->getAs('basic', 'api/v1/blogs')
            ->assertStatus(403)
            ->assertJson(['code' => 'package_locked', 'package' => 'basic']);
    }

    public function test_blog_is_open_in_professional(): void
    {
        $this->getAs('pro', 'api/v1/blogs')->assertOk();
    }

    public function test_attributes_are_open_in_medium_and_closed_in_basic(): void
    {
        $this->getAs('medium', 'api/v1/attributes')->assertOk();
        $this->freshAuth()->getAs('basic', 'api/v1/attributes')->assertStatus(403);
    }

    public function test_the_shops_plan_decides_the_package(): void
    {
        $shop = $this->makeTenant('plan-pkg', 'active', 'basic');
        $this->makeOwner($shop);
        $token = $this->loginToken($shop);
        $blogs = fn () => $this->freshAuth()->withToken($token)->getJson($this->shopUrl($shop, 'api/v1/blogs'));

        $blogs()->assertStatus(403)->assertJson(['code' => 'package_locked', 'package' => 'basic']);

        // The preview header must not unlock anything outside local development
        $this->freshAuth()->withToken($token)->withHeaders([CurrentPackage::PREVIEW_HEADER => 'pro'])
            ->getJson($this->shopUrl($shop, 'api/v1/blogs'))->assertStatus(403);

        $shop->update(['plan_id' => \Modules\Management\SaaSManagement\Plan\Database\Models\Model::where('slug', 'pro')->value('id')]);
        $blogs()->assertOk();

        $this->freshAuth()->withToken($token)->getJson($this->shopUrl($shop, 'api/v1/check_user'))
            ->assertOk()->assertJsonPath('data.package.key', 'pro')->assertJsonPath('data.package.preview', null);
    }

    public function test_prices_keep_their_decimals(): void
    {
        $shop = $this->makeTenant('shop-a');
        $id = tenancy()->runAs($shop, fn () => Product::create(['name' => 'Tea', 'regular_price' => '99.50'])->id);

        $this->assertSame(99.5, tenancy()->runAs($shop, fn () => Product::find($id)->regular_price));
    }
}
