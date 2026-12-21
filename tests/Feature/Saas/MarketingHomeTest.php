<?php

namespace Tests\Feature\Saas;

use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;
use Tests\TenancyTestCase;

/** The platform's marketing homepage (central domain). */
class MarketingHomeTest extends TenancyTestCase
{
    public function test_homepage_shows_features_live_prices_and_signup(): void
    {
        $res = $this->get($this->centralUrl('/'))->assertOk();

        $res->assertSee('ফিচার')->assertSee('প্রাইসিং')->assertSee('প্রশ্নোত্তর')
            ->assertSee('/signup?plan=medium', false)              // plan buttons
            ->assertSee('৯৯৯')                                      // Medium price from the plans table (Bangla digits)
            ->assertSee('<meta name="description"', false)
            ->assertDontSee('ডেমো শপ দেখুন');                       // no demo shop yet
    }

    public function test_demo_link_appears_when_a_demo_shop_exists(): void
    {
        Tenant::factory()->create(['slug' => 'demo-medium', 'status' => 'trialing']);

        $this->get($this->centralUrl('/'))->assertOk()->assertSee('ডেমো শপ দেখুন')->assertSee('demo-medium.localhost', false);
    }

    public function test_shop_domains_still_serve_the_shop_not_the_marketing_page(): void
    {
        $this->withoutVite();
        $shop = Tenant::factory()->create(['slug' => 'mk-shop']);

        $this->get($this->shopUrl($shop, '/'))->assertOk()->assertDontSee('সহজ, স্বচ্ছ দাম');
    }
}
