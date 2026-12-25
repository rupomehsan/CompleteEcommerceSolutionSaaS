<?php

namespace Tests\Feature\Saas;

use App\Models\CustomerAccount as Account;
use App\Support\ShopCache;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Modules\Management\ProductManagement\Product\Database\Models\Model as Product;
use Modules\Management\ProductManagement\Brand\Database\Models\Model as Brand;
use Modules\Management\SettingManagement\WebsiteSettings\Database\Models\Model as SettingTitle;
use Tests\TenancyTestCase;

/**
 * The shop read cache (App\Support\ShopCache): it must never mix shops, never go stale after a change,
 * never hand one visitor's data or one role's permissions to another, and never keep secrets.
 * (The rest of the suite runs with SHOP_CACHE=false; here it is switched on.)
 */
class ShopCacheTest extends TenancyTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['cache.shop_enabled' => true]);
    }

    private function shop(string $slug, string $product = 'Borka One', int $quantity = 5): array
    {
        $tenant = $this->makeTenant($slug);
        $item = tenancy()->runAs($tenant, fn () => Product::create(['name' => $product, 'regular_price' => 2000, 'status' => 'active', 'quantity' => $quantity]));

        return [$tenant, $item->fresh()];
    }

    private function props($response): array
    {
        return $response->assertOk()->viewData('page')['props'];
    }

    private function names(array $props): array
    {
        return collect($props['products']['data'] ?? [])->pluck('name')->all();
    }

    public function test_a_page_is_served_from_the_cache_and_shops_never_share_it(): void
    {
        [$a] = $this->shop('sc-a', 'Only In A');
        [$b] = $this->shop('sc-b', 'Only In B');

        $this->assertSame(['Only In A'], $this->names($this->props($this->get($this->shopUrl($a, 'shop')))));

        // a second visit is answered without touching the product table
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->assertSame(['Only In A'], $this->names($this->props($this->get($this->shopUrl($a, 'shop')))));
        $this->assertEmpty(array_filter(DB::getQueryLog(), fn ($q) => str_contains($q['query'], 'from `products`')), 'the product list should come from the cache');
        DB::disableQueryLog();

        // the other shop has its own page (the cache key carries the shop)
        $this->assertSame(['Only In B'], $this->names($this->props($this->get($this->shopUrl($b, 'shop')))));
        $this->assertSame(['Only In A'], $this->names($this->props($this->get($this->shopUrl($a, 'shop')))));
    }

    public function test_a_change_shows_at_once_and_only_in_its_own_shop(): void
    {
        [$a, $pa] = $this->shop('sc-c', 'Old Name');
        [$b] = $this->shop('sc-d', 'Shop B');

        $this->assertSame(['Old Name'], $this->names($this->props($this->get($this->shopUrl($a, 'shop')))));
        $this->get($this->shopUrl($a, "product/{$pa->slug}"))->assertOk();
        $this->assertSame(['Shop B'], $this->names($this->props($this->get($this->shopUrl($b, 'shop')))));

        // a change outside the admin API (a command, an import, a customer order) still drops the shop's cache
        tenancy()->runAs($a, fn () => Product::find($pa->id)->update(['name' => 'New Name']));

        $this->assertSame(['New Name'], $this->names($this->props($this->get($this->shopUrl($a, 'shop')))));
        $this->assertSame('New Name', $this->props($this->get($this->shopUrl($a, "product/{$pa->slug}")))['product']['name']);
        $this->assertSame('New Name', $this->props($this->get($this->shopUrl($a, '/')))['tabs']['new'][0]['name']);

        // a new product appears in the list, the header's category menu and the product counts
        tenancy()->runAs($a, fn () => Product::create(['name' => 'Second', 'regular_price' => 10, 'status' => 'active']));
        $this->assertCount(2, $this->names($this->props($this->get($this->shopUrl($a, 'shop')))));
        $this->assertSame(['Shop B'], $this->names($this->props($this->get($this->shopUrl($b, 'shop')))));
    }

    public function test_an_admin_api_write_drops_the_cache_too(): void
    {
        [$a, $pa] = $this->shop('sc-e', 'Before');
        $this->makeOwner($a);
        $token = $this->loginToken($a);

        $this->assertSame(['Before'], $this->names($this->props($this->get($this->shopUrl($a, 'shop')))));

        $this->freshAuth()->withToken($token)->postJson($this->shopUrl($a, "api/v1/products/update/{$pa->slug}"), ['name' => 'After', 'regular_price' => 2000])
            ->assertSuccessful();

        $this->assertSame(['After'], $this->names($this->props($this->freshAuth()->withToken('')->get($this->shopUrl($a, 'shop')))));
    }

    public function test_stock_changes_show_at_once_and_an_order_drops_the_cache(): void
    {
        [$a, $pa] = $this->shop('sc-f', 'Last One', 1);
        $version = fn () => Cache::get('t' . $a->id . ':cache-version');

        $this->assertTrue($this->props($this->get($this->shopUrl($a, "product/{$pa->slug}")))['product']['in_stock']);

        tenancy()->runAs($a, fn () => Product::find($pa->id)->update(['quantity' => 0]));
        $this->assertFalse($this->props($this->get($this->shopUrl($a, "product/{$pa->slug}")))['product']['in_stock']);

        // a customer's order changes what the best-seller blocks and the order counts show: the cache is dropped
        tenancy()->runAs($a, fn () => Product::find($pa->id)->update(['quantity' => 5]));
        $before = $version();
        $this->postJson($this->shopUrl($a, 'checkout/place-order'), [
            'customer_name' => 'Rina', 'customer_phone' => '01711111111', 'delivery_address' => 'House 1',
            'shipping_charge' => 60, 'items' => [['product_id' => $pa->id, 'quantity' => 1]],
        ])->assertSuccessful();
        $this->assertNotSame($before, $version());
    }

    public function test_one_visitors_account_is_never_part_of_a_cached_page(): void
    {
        [$a] = $this->shop('sc-g');
        $account = tenancy()->runAs($a, fn () => Account::register(['name' => 'Rina Secret', 'phone' => '01711111111', 'password' => 'secret12']));

        $signedIn = $this->props($this->actingAs($account, 'customer')->get($this->shopUrl($a, 'shop')));
        $this->assertSame('Rina Secret', $signedIn['customer']['name']);

        $this->freshAuth();
        $guest = $this->props($this->get($this->shopUrl($a, 'shop')));
        $this->assertNull($guest['customer']);
        $this->assertStringNotContainsString('Rina Secret', json_encode($guest));
    }

    public function test_free_text_search_and_price_ranges_are_not_cached(): void
    {
        [$a] = $this->shop('sc-h', 'Searchable');

        $this->get($this->shopUrl($a, 'shop?q=Searchable'))->assertOk();
        $this->get($this->shopUrl($a, 'shop?min=1&max=99999'))->assertOk();
        $this->get($this->shopUrl($a, 'shop?page=999'))->assertOk();

        $prefix = 't' . $a->id . ':sc:';
        $store  = Cache::getStore();
        $keys   = array_filter(array_keys((fn () => $this->storage)->call($store)), fn ($k) => str_starts_with($k, $prefix) && str_contains($k, ':list'));
        $this->assertCount(0, $keys, 'search, price range and far pages must not create cache entries');

        $this->get($this->shopUrl($a, 'shop'))->assertOk();
        $keys = array_filter(array_keys((fn () => $this->storage)->call($store)), fn ($k) => str_starts_with($k, $prefix) && str_contains($k, ':list'));
        $this->assertCount(1, $keys);
    }

    public function test_admin_lookup_lists_are_cached_but_permissions_still_apply_and_changes_show_at_once(): void
    {
        $a = $this->makeTenant('sc-i');
        $this->makeOwner($a);
        $this->makeStaff($a, [], 'nobody@shop.test');
        $owner = $this->loginToken($a);
        $nobody = $this->loginToken($a, 'nobody@shop.test');
        $url = $this->shopUrl($a, 'api/v1/brands?get_all=1&status=active');

        tenancy()->runAs($a, fn () => Brand::create(['name' => 'Burka House', 'status' => 'active']));

        $this->freshAuth()->withToken($owner)->getJson($url)->assertOk()->assertJsonFragment(['name' => 'Burka House']);
        // the list is warm now: a user without the permission, or without a login, still gets nothing
        $this->freshAuth()->withToken($nobody)->getJson($url)->assertStatus(403)->assertDontSee('Burka House');
        $this->freshAuth()->withToken('')->getJson($url)->assertStatus(401)->assertDontSee('Burka House');

        // a change through the admin API shows in the next call
        $this->freshAuth()->withToken($owner)->postJson($this->shopUrl($a, 'api/v1/brands/store'), ['name' => 'Hijab Studio', 'status' => 'active'])->assertSuccessful();
        $this->freshAuth()->withToken($owner)->getJson($url)->assertJsonFragment(['name' => 'Hijab Studio']);

        // and it is another shop's list that never shows these
        $b = $this->makeTenant('sc-i2');
        $this->makeOwner($b);
        $this->freshAuth()->withToken($this->loginToken($b))->getJson($this->shopUrl($b, 'api/v1/brands?get_all=1&status=active'))->assertOk()->assertDontSee('Burka House')->assertDontSee('Hijab Studio');
    }

    public function test_admin_tables_with_search_and_paging_are_cached_and_never_stale(): void
    {
        $a = $this->makeTenant('sc-l');
        $this->makeOwner($a);
        $this->makeStaff($a, [], 'nobody@shop.test');
        $owner = $this->loginToken($a);
        $nobody = $this->loginToken($a, 'nobody@shop.test');
        $url = $this->shopUrl($a, 'api/v1/brands?limit=10&search=Hijab&sort_by_col=id&sort_type=desc');
        tenancy()->runAs($a, fn () => Brand::create(['name' => 'Hijab One', 'status' => 'active']));

        $this->freshAuth()->withToken($owner)->getJson($url)->assertOk()->assertJsonFragment(['name' => 'Hijab One']);

        // the second call is answered from the cache (no brand query) ...
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->freshAuth()->withToken($owner)->getJson($url)->assertOk()->assertJsonFragment(['name' => 'Hijab One']);
        $this->assertEmpty(array_filter(DB::getQueryLog(), fn ($q) => str_contains($q['query'], 'from `brands`')));
        DB::disableQueryLog();

        // ... a user without the permission still does not get it ...
        $this->freshAuth()->withToken($nobody)->getJson($url)->assertStatus(403)->assertDontSee('Hijab One');

        // ... and an edit, a delete or a new row shows in the table at once
        tenancy()->runAs($a, fn () => Brand::create(['name' => 'Hijab Two', 'status' => 'active']));
        $this->freshAuth()->withToken($owner)->getJson($url)->assertJsonFragment(['name' => 'Hijab Two']);
        $this->freshAuth()->withToken($owner)->postJson($this->shopUrl($a, 'api/v1/brands/soft-delete'), ['slug' => tenancy()->runAs($a, fn () => Brand::where('name', 'Hijab One')->value('slug'))])->assertOk();
        $this->freshAuth()->withToken($owner)->getJson($url)->assertDontSee('Hijab One')->assertJsonFragment(['name' => 'Hijab Two']);
    }

    public function test_a_visitor_cannot_fill_the_cache_with_searches_on_public_lists(): void
    {
        $a = $this->makeTenant('sc-m');
        tenancy()->runAs($a, fn () => Brand::create(['name' => 'Public Brand', 'status' => 'active']));
        $prefix = 't' . $a->id . ':sc:';
        $keys = fn () => array_filter(array_keys((fn () => $this->storage)->call(Cache::getStore())), fn ($k) => str_starts_with($k, $prefix) && str_contains($k, 'list'));

        // a public list (no login): free-text search is answered but not stored
        $this->getJson($this->shopUrl($a, 'api/v1/product-categories?search=abc'))->assertOk();
        $this->getJson($this->shopUrl($a, 'api/v1/product-categories?search=xyz&limit=5000'))->assertOk();
        $this->assertCount(0, $keys());
        $this->getJson($this->shopUrl($a, 'api/v1/product-categories?get_all=1&status=active'))->assertOk();
        $this->assertCount(1, $keys());
    }

    public function test_public_settings_never_leak_secrets_through_the_cache(): void
    {
        $a = $this->makeTenant('sc-j');
        $this->makeOwner($a);
        tenancy()->runAs($a, function () {
            foreach (['site_name' => 'Cached Shop', 'mail_password' => 'TOP-SECRET-PASSWORD'] as $title => $value) {
                $row = SettingTitle::create(['title' => $title, 'status' => 'active']);
                $row->setting_values()->create(['value' => $value, 'status' => 'active']);
            }
        });
        $url   = $this->shopUrl($a, 'api/v1/public/website-settings?get_all=1&limit=100');
        $token = $this->loginToken($a);

        // the admin reads it first (secrets included for them) ...
        $this->freshAuth()->withToken($token)->getJson($url)->assertOk()->assertSee('TOP-SECRET-PASSWORD');
        // ... a visitor never sees them, neither on the first nor on the cached answer
        $this->freshAuth()->withToken('')->getJson($url)->assertOk()->assertSee('Cached Shop')->assertDontSee('TOP-SECRET-PASSWORD');
        $this->freshAuth()->withToken('')->getJson($url)->assertOk()->assertSee('Cached Shop')->assertDontSee('TOP-SECRET-PASSWORD');
    }

    public function test_the_cache_is_off_outside_a_shop_and_bump_changes_the_version(): void
    {
        $this->assertFalse(ShopCache::enabled());   // central domain / no shop

        $a = $this->makeTenant('sc-k');
        tenancy()->runAs($a, function () {
            $this->assertTrue(ShopCache::enabled());
            $calls = 0;
            $make = function () use (&$calls) { $calls++; return ['n' => $calls]; };

            $this->assertSame(['n' => 1], ShopCache::remember('x', 60, $make));
            $this->assertSame(['n' => 1], ShopCache::remember('x', 60, $make));
            $this->assertSame(['n' => 2], ShopCache::remember('x', 60, $make, ['other']));   // another variation
            ShopCache::bump();
            $this->assertSame(['n' => 3], ShopCache::remember('x', 60, $make));
            $this->assertNull(ShopCache::remember('nothing', 60, fn () => null));           // a cached null is still a hit
        });
    }
}
