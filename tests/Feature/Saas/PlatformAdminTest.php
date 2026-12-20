<?php

namespace Tests\Feature\Saas;

use Modules\Management\SaaSManagement\PlatformAdmin\Database\Models\Model as PlatformAdmin;
use Tests\TenancyTestCase;

/** F3.3 — platform admin is separate from shop users. */
class PlatformAdminTest extends TenancyTestCase
{
    public function test_platform_admin_sees_all_shops(): void
    {
        $this->makeTenant('plat-a');
        $this->makeTenant('plat-b');
        $token = $this->platformToken();

        $this->withToken($token)->getJson($this->centralUrl('api/platform/tenants?limit=100', 'platform'))
            ->assertOk()
            ->assertJsonFragment(['slug' => 'plat-a'])
            ->assertJsonFragment(['slug' => 'plat-b']);

        $this->assertFalse(tenancy()->isCentral(), 'central mode does not leak out of the request');
    }

    public function test_wrong_password_is_rejected(): void
    {
        PlatformAdmin::create(['name' => 'Boss', 'email' => 'boss2@platform.test', 'password' => 'platform-123']);

        $this->postJson($this->centralUrl('api/platform/login', 'platform'), ['email' => 'boss2@platform.test', 'password' => 'nope'])
            ->assertUnauthorized();
    }

    public function test_shop_tokens_do_not_open_the_platform_api(): void
    {
        $a = $this->makeTenant('plat-c');
        $this->makeOwner($a);
        $shopToken = $this->loginToken($a);

        $this->freshAuth()->withToken($shopToken)->getJson($this->centralUrl('api/platform/tenants', 'platform'))->assertUnauthorized();
        $this->freshAuth()->withToken('')->getJson($this->centralUrl('api/platform/tenants', 'platform'))->assertUnauthorized();
    }

    public function test_platform_routes_do_not_exist_on_shop_domains(): void
    {
        $a = $this->makeTenant('plat-d');

        $this->postJson($this->shopUrl($a, 'api/platform/login'), ['email' => 'x@y.z', 'password' => 'x'])->assertNotFound();
    }

    public function test_platform_token_is_not_a_shop_token(): void
    {
        $a = $this->makeTenant('plat-e');
        $token = $this->platformToken();

        $this->freshAuth()->withToken($token)->getJson($this->shopUrl($a, 'api/v1/check_user'))->assertUnauthorized();
    }
}
