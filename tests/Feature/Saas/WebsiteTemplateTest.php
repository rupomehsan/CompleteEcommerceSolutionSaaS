<?php

namespace Tests\Feature\Saas;

use App\Support\HomeTemplate;
use Tests\TenancyTestCase;

/** Settings → Website Template: five home page looks per shop, the same list for every package. */
class WebsiteTemplateTest extends TenancyTestCase
{
    private function shop(string $slug, string $plan = 'pro')
    {
        $shop = $this->makeTenant($slug, 'active', $plan);
        $this->makeOwner($shop);

        return $shop;
    }

    private function homeTemplate($shop, string $query = ''): ?string
    {
        $response = $this->freshAuth()->get($this->shopUrl($shop, '/' . $query))->assertOk();

        return $response->viewData('page')['props']['homeTemplate'] ?? null;
    }

    public function test_every_package_lists_five_templates_and_starts_on_classic(): void
    {
        foreach (['basic', 'medium', 'pro'] as $plan) {
            $shop = $this->shop("wt-$plan", $plan);
            $token = $this->loginToken($shop);

            $res = $this->freshAuth()->withToken($token)->getJson($this->shopUrl($shop, 'api/v1/website-templates'))->assertOk();
            $res->assertJsonPath('data.active', 't1')->assertJsonCount(5, 'data.templates');
            $this->assertSame(['t1', 't2', 't3', 't4', 't5'], collect($res->json('data.templates'))->pluck('key')->all());
            $this->assertSame([true, false, false, false, false], collect($res->json('data.templates'))->pluck('active')->all());
            $this->assertSame('t1', $this->homeTemplate($shop));
        }
    }

    public function test_activating_a_template_changes_the_home_page_of_every_package(): void
    {
        foreach (['basic', 'medium', 'pro'] as $i => $plan) {
            $shop = $this->shop("wt-act-$plan", $plan);
            $token = $this->loginToken($shop);
            $key = 't' . ($i + 3);

            $this->freshAuth()->withToken($token)->postJson($this->shopUrl($shop, 'api/v1/website-templates/activate'), ['key' => $key])
                ->assertOk()->assertJsonPath('data.active', $key);

            $this->assertSame($key, $this->homeTemplate($shop));
            $this->freshAuth()->withToken($token)->getJson($this->shopUrl($shop, 'api/v1/website-templates'))->assertJsonPath('data.active', $key);

            // choosing again replaces the value, it never piles up a second row
            $this->freshAuth()->withToken($token)->postJson($this->shopUrl($shop, 'api/v1/website-templates/activate'), ['key' => 't2'])->assertOk();
            $this->assertSame('t2', $this->homeTemplate($shop));
            tenancy()->runAs($shop, fn () => $this->assertSame(1, \Modules\Management\SettingManagement\WebsiteSettings\Database\Models\Model::where('title', HomeTemplate::SETTING)->count()));
        }
    }

    public function test_a_shops_template_never_reaches_another_shop(): void
    {
        $a = $this->shop('wt-iso-a');
        $b = $this->shop('wt-iso-b', 'basic');
        $token = $this->loginToken($a);

        $this->freshAuth()->withToken($token)->postJson($this->shopUrl($a, 'api/v1/website-templates/activate'), ['key' => 't4'])->assertOk();

        $this->assertSame('t4', $this->homeTemplate($a));
        $this->assertSame('t1', $this->homeTemplate($b));
    }

    public function test_the_cache_follows_the_choice_at_once_and_stays_per_shop(): void
    {
        config(['cache.shop_enabled' => true]);
        $a = $this->shop('wt-c-a');
        $b = $this->shop('wt-c-b');
        $tokenA = $this->loginToken($a);

        $this->assertSame('t1', $this->homeTemplate($a));
        $this->assertSame('t1', $this->homeTemplate($b));

        $this->freshAuth()->withToken($tokenA)->postJson($this->shopUrl($a, 'api/v1/website-templates/activate'), ['key' => 't5'])->assertOk();

        $this->assertSame('t5', $this->homeTemplate($a));
        $this->assertSame('t1', $this->homeTemplate($b));
    }

    public function test_preview_shows_a_template_without_saving_it(): void
    {
        $shop = $this->shop('wt-prev');
        $token = $this->loginToken($shop);
        $this->freshAuth()->withToken($token)->postJson($this->shopUrl($shop, 'api/v1/website-templates/activate'), ['key' => 't2'])->assertOk();

        $this->assertSame('t4', $this->homeTemplate($shop, '?tpl=t4'));
        $this->assertSame('t2', $this->homeTemplate($shop), 'a preview must not change the saved template');
        $this->assertSame('t2', $this->homeTemplate($shop, '?tpl=nonsense'), 'an unknown preview key is ignored');
        $this->assertSame('t2', $this->homeTemplate($shop, '?tpl[]=t3'));
    }

    public function test_only_a_valid_key_is_accepted(): void
    {
        $shop = $this->shop('wt-bad');
        $token = $this->loginToken($shop);
        $url = $this->shopUrl($shop, 'api/v1/website-templates/activate');

        foreach ([['key' => 't9'], ['key' => ''], [], ['key' => ['t1']], ['key' => '<script>']] as $payload) {
            $this->freshAuth()->withToken($token)->postJson($url, $payload)->assertStatus(422);
        }
        $this->assertSame('t1', $this->homeTemplate($shop));
    }

    public function test_guests_and_staff_without_settings_permission_are_refused(): void
    {
        $shop = $this->shop('wt-perm');
        $this->makeStaff($shop, [], 'nobody@shop.test');
        $this->makeStaff($shop, ['settings-edit'], 'editor@shop.test');
        $url = $this->shopUrl($shop, 'api/v1/website-templates/activate');

        $this->freshAuth()->postJson($url, ['key' => 't3'])->assertUnauthorized();
        $this->freshAuth()->getJson($this->shopUrl($shop, 'api/v1/website-templates'))->assertUnauthorized();

        $nobody = $this->loginToken($shop, 'nobody@shop.test');
        $this->freshAuth()->withToken($nobody)->postJson($url, ['key' => 't3'])->assertForbidden();
        $this->assertSame('t1', $this->homeTemplate($shop));

        $editor = $this->loginToken($shop, 'editor@shop.test');
        $this->freshAuth()->withToken($editor)->postJson($url, ['key' => 't3'])->assertOk();
        $this->assertSame('t3', $this->homeTemplate($shop));
    }

    public function test_outside_a_shop_there_is_only_the_default(): void
    {
        tenancy()->forgetCurrent();

        $this->assertSame('t1', HomeTemplate::saved());
        $this->assertSame('t3', HomeTemplate::active('t3'));
        $this->assertSame('t1', HomeTemplate::active('bogus'));
    }
}
