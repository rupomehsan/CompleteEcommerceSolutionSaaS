<?php

namespace Tests\Feature\Saas;

use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Modules\Management\ProductManagement\ProductCategory\Database\Models\Model as Category;
use Modules\Management\ReviewManagement\Review\Database\Models\Model as Review;
use Modules\Management\SaaSManagement\Tenant\Database\Seeders\Pro\HeroSeeder;
use Modules\Management\CMSManagement\HeroSection\Database\Models\Model as Hero;
use Modules\Management\SettingManagement\WebsiteSettings\Database\Models\Model as SettingTitle;
use Modules\Management\SettingManagement\WebsiteSettings\Database\Models\SettingValueModel;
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

    public function test_a_setting_that_exists_twice_still_reaches_the_storefront(): void
    {
        // The settings seeder lists "whatsapp" under contact AND under social media; the empty copy must not win
        $shop = $this->makeTenant('biz-e');
        tenancy()->runAs($shop, function () {
            $set = function (string $title, ?string $value) {
                $row = SettingTitle::create(['title' => $title, 'status' => 'active']);
                SettingValueModel::create(['setting_title_id' => $row->id, 'title' => $title, 'value' => $value]);
            };
            $set('whatsapp', '01712-345678');
            $set('whatsapp', '');
            $set('marquee', 'Eid sale | Free delivery over 3000');
            $set('whatsapp_number', '');
            $set('courier_partners', 'Pathao, Steadfast');
            $set('brand_color', '#0f766e');
        });

        $this->get($this->shopUrl($shop))->assertInertia(fn ($p) => $p
            ->where('shop.settings.whatsapp', '8801712345678')   // typed locally, sent internationally
            ->where('shop.settings.announcements', ['Eid sale', 'Free delivery over 3000'])
            ->where('shop.settings.courier', ['Pathao', 'Steadfast'])
            ->where('shop.theme.brand', '#0f766e'));

        // A value that is not a colour falls back to the default brand colour
        tenancy()->runAs($shop, fn () => SettingValueModel::where('title', 'brand_color')->get()->each->update(['value' => 'red; background:url(x)']));
        $this->get($this->shopUrl($shop))->assertInertia(fn ($p) => $p->where('shop.theme.brand', '#8a1538'));
    }

    public function test_a_visitor_review_is_saved_unpublished_and_never_shown_before_approval(): void
    {
        $shop = $this->makeTenant('biz-f');
        $product = tenancy()->runAs($shop, fn () => Product::create(['name' => 'Reviewed', 'regular_price' => 100, 'status' => 'active']));
        $url = $this->shopUrl($shop, "api/v1/public/products/{$product->slug}/reviews");

        $this->postJson($url, ['customer_name' => 'Rahim <b>Uddin</b>', 'rating' => 5, 'review_text' => 'Very good <script>alert(1)</script> quality'])
            ->assertCreated()->assertJsonPath('status', 'success');

        $review = tenancy()->runAs($shop, fn () => Review::query()->where('product_id', $product->id)->first());
        $this->assertSame(0, (int) $review->is_published);
        $this->assertSame(0, (int) $review->verified_purchase);
        $this->assertSame('Rahim Uddin', $review->customer_name);
        $this->assertStringNotContainsString('<script>', $review->review_text);

        $this->get($this->shopUrl($shop, 'product/' . $product->slug))->assertInertia(fn ($p) => $p->has('reviews', 0)->where('summary.total', 0));

        // validation, and a bot that fills the hidden field gets a friendly answer but nothing is stored
        $this->postJson($url, ['customer_name' => 'X', 'rating' => 9, 'review_text' => 'ok'])->assertStatus(422);
        $this->postJson($url, ['customer_name' => 'Bot', 'rating' => 5, 'review_text' => 'Buy cheap pills now', 'website' => 'http://spam.test'])->assertOk();
        $this->assertSame(1, tenancy()->runAs($shop, fn () => Review::query()->count()));
    }

    public function test_a_visitor_cannot_review_a_hidden_product_or_one_of_another_shop(): void
    {
        $a = $this->makeTenant('biz-g');
        $b = $this->makeTenant('biz-h');
        $hidden = tenancy()->runAs($a, fn () => Product::create(['name' => 'Hidden', 'regular_price' => 5, 'status' => 'inactive']));
        $theirs = tenancy()->runAs($b, fn () => Product::create(['name' => 'Theirs', 'regular_price' => 5, 'status' => 'active']));
        $payload = ['customer_name' => 'Rahim', 'rating' => 4, 'review_text' => 'Looks fine to me'];

        $this->postJson($this->shopUrl($a, "api/v1/public/products/{$hidden->slug}/reviews"), $payload)->assertNotFound();
        $this->postJson($this->shopUrl($a, "api/v1/public/products/{$theirs->slug}/reviews"), $payload)->assertNotFound();

        // the review form exists only on the Professional storefront
        $basic = $this->makeTenant('biz-i', 'active', 'basic');
        $own = tenancy()->runAs($basic, fn () => Product::create(['name' => 'Single', 'regular_price' => 5, 'status' => 'active']));
        $this->postJson($this->shopUrl($basic, "api/v1/public/products/{$own->slug}/reviews"), $payload)->assertNotFound();
    }

    public function test_product_tags_are_kept_as_a_clean_list(): void
    {
        $shop = $this->makeTenant('biz-j');
        tenancy()->runAs($shop, function () {
            // the admin form sends chips as JSON, an import or API client may send a comma separated string
            $json  = Product::create(['name' => 'A', 'regular_price' => 1, 'tags' => '["cotton"," summer ","cotton","<b>new</b>"]']);
            $comma = Product::create(['name' => 'B', 'regular_price' => 1, 'tags' => 'red, blue ,, red']);
            $none  = Product::create(['name' => 'C', 'regular_price' => 1, 'tags' => '']);

            $this->assertSame(['cotton', 'summer', 'new'], $json->fresh()->tags);
            $this->assertSame(['red', 'blue'], $comma->fresh()->tags);
            $this->assertNull($none->fresh()->tags);
        });
    }

    public function test_a_new_business_shop_starts_with_a_working_hero_slider(): void
    {
        $shop = $this->makeTenant('biz-k');
        tenancy()->runAs($shop, fn () => app(HeroSeeder::class)->run());

        $this->get($this->shopUrl($shop))->assertInertia(fn ($p) => $p
            ->has('slides', 3)
            ->where('slides.0.button_link', '/shop')
            ->whereNot('slides.1.background_color', null));
        $this->assertSame(3, tenancy()->runAs($shop, fn () => Hero::query()->count()));
    }
}
