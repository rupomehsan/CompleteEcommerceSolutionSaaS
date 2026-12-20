<?php

namespace Tests\Feature\Saas;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Modules\Management\CMSManagement\HeroSection\Database\Models\Model as Hero;
use Modules\Management\FAQManagement\FAQ\Database\Models\Model as Faq;
use Modules\Management\OrderManagement\Order\Database\Models\Model as Order;
use Modules\Management\PromoCodeManagement\PromoCode\Database\Models\Model as PromoCode;
use Modules\Management\SettingManagement\WebsiteSettings\Database\Models\Model as SettingTitle;
use Modules\Management\SettingManagement\WebsiteSettings\Database\Models\SettingValueModel;
use Tests\TenancyTestCase;

/** F2.2 — every business module is separated per shop. */
class ModuleIsolationTest extends TenancyTestCase
{
    public function test_every_business_model_uses_the_tenant_trait(): void
    {
        $files = glob(base_path('Modules/Management/*/*/Database/Models/*.php'));
        $missing = [];
        foreach ($files as $file) {
            if (str_contains($file, 'SaaSManagement') || str_ends_with($file, 'Permission.php')) {
                continue;
            }
            if (!str_contains(file_get_contents($file), 'BelongsToTenant')) {
                $missing[] = $file;
            }
        }
        $this->assertSame([], $missing);
        $this->assertGreaterThanOrEqual(24, count($files) - 7);   // 24 shop models in this project
    }

    public function test_every_business_table_has_tenant_id(): void
    {
        $tables = ['users', 'roles', 'otp_codes', 'products', 'orders', 'order_items', 'customers', 'promo_codes',
            'delivery_areas', 'reviews', 'f_a_qs', 'con_setting_title', 'con_setting_title_values', 'hero_sections',
            'banners', 'testimonials', 'attributes', 'attribute_options', 'benefit_cards', 'how_it_works_steps',
            'product_categories', 'user_addresses', 'user_logs', 'user_social_links'];

        foreach ($tables as $table) {
            $this->assertTrue(\Schema::hasColumn($table, 'tenant_id'), "$table has no tenant_id");
        }
    }

    /** The storefront reads its hero from the public hero-sections endpoint. */
    public function test_homepage_hero_shows_only_the_shops_content(): void
    {
        $a = $this->makeTenant('cms-a');
        $b = $this->makeTenant('cms-b');
        tenancy()->runAs($a, fn () => Hero::create(['heading' => 'Hero of A', 'status' => 'active']));
        tenancy()->runAs($b, fn () => Hero::create(['heading' => 'Hero of B', 'status' => 'active']));

        $this->getJson($this->shopUrl($a, 'api/v1/hero-sections?status=active&limit=1'))
            ->assertOk()->assertSee('Hero of A')->assertDontSee('Hero of B');
        $this->getJson($this->shopUrl($b, 'api/v1/hero-sections?status=active&limit=1'))
            ->assertOk()->assertSee('Hero of B')->assertDontSee('Hero of A');
    }

    public function test_website_settings_and_faqs_are_per_shop(): void
    {
        $a = $this->makeTenant('set-a');
        $b = $this->makeTenant('set-b');
        foreach ([[$a, 'Shop A Name', 'Question A?'], [$b, 'Shop B Name', 'Question B?']] as [$t, $name, $q]) {
            tenancy()->runAs($t, function () use ($name, $q) {
                $title = SettingTitle::create(['title' => 'site_name']);
                SettingValueModel::create(['setting_title_id' => $title->id, 'title' => 'site_name', 'value' => $name]);
                Faq::create(['question' => $q, 'answer' => 'x', 'is_active' => 'yes', 'status' => 'active']);
            });
        }

        $this->getJson($this->shopUrl($a, 'api/v1/public/website-settings'))
            ->assertOk()->assertSee('Shop A Name')->assertDontSee('Shop B Name');
        $this->getJson($this->shopUrl($a, 'api/v1/public/faqs'))
            ->assertOk()->assertSee('Question A?')->assertDontSee('Question B?');
    }

    public function test_orders_are_invisible_to_other_shops(): void
    {
        $a = $this->makeTenant('ord-a');
        $b = $this->makeTenant('ord-b');
        tenancy()->runAs($a, fn () => Order::create(['order_number' => 'ORD-A', 'status' => 'active']));

        $this->assertSame(1, tenancy()->runAs($a, fn () => Order::count()));
        $this->assertSame(0, tenancy()->runAs($b, fn () => Order::count()));
        $this->assertNull(tenancy()->runAs($b, fn () => Order::where('order_number', 'ORD-A')->first()));
    }

    public function test_same_promo_code_allowed_in_two_shops_but_not_twice_in_one(): void
    {
        $a = $this->makeTenant('promo-a');
        $b = $this->makeTenant('promo-b');

        tenancy()->runAs($a, fn () => PromoCode::create(['code' => 'SAVE10', 'status' => 'active']));
        tenancy()->runAs($b, fn () => PromoCode::create(['code' => 'SAVE10', 'status' => 'active']));   // ok

        $this->expectException(QueryException::class);
        DB::transaction(fn () => tenancy()->runAs($a, fn () => PromoCode::create(['code' => 'SAVE10', 'status' => 'active'])));
    }
}
