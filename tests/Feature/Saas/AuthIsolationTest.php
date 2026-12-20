<?php

namespace Tests\Feature\Saas;

use Illuminate\Support\Facades\Hash;
use Modules\Management\UserManagement\Role\Database\Models\Model as Role;
use Modules\Management\UserManagement\User\Database\Models\Model as User;
use Tests\TenancyTestCase;

/** F3.1 + F3.2 — logins, tokens and roles are bound to one shop. */
class AuthIsolationTest extends TenancyTestCase
{
    public function test_a_user_cannot_log_in_to_another_shop(): void
    {
        $a = $this->makeTenant('auth-a');
        $b = $this->makeTenant('auth-b');
        $this->makeOwner($a, 'only-a@test.com');

        $this->postJson($this->shopUrl($b, 'api/v1/login'), ['email' => 'only-a@test.com', 'password' => 'secret-123'])
            ->assertNotFound();
        $this->postJson($this->shopUrl($a, 'api/v1/login'), ['email' => 'only-a@test.com', 'password' => 'secret-123'])
            ->assertOk();
    }

    public function test_same_email_in_two_shops_are_separate_accounts(): void
    {
        $a = $this->makeTenant('auth-c');
        $b = $this->makeTenant('auth-d');
        $this->makeOwner($a, 'same@test.com', 'password-a');
        $this->makeOwner($b, 'same@test.com', 'password-b');

        $this->postJson($this->shopUrl($a, 'api/v1/login'), ['email' => 'same@test.com', 'password' => 'password-b'])
            ->assertStatus(404);   // B's password does not open A's account
        $this->postJson($this->shopUrl($b, 'api/v1/login'), ['email' => 'same@test.com', 'password' => 'password-b'])
            ->assertOk();
    }

    public function test_a_token_only_works_on_its_own_shop(): void
    {
        $a = $this->makeTenant('auth-e');
        $b = $this->makeTenant('auth-f');
        $this->makeOwner($a);
        $token = $this->loginToken($a);

        $this->withToken($token)->getJson($this->shopUrl($a, 'api/v1/check_user'))
            ->assertOk()->assertJsonPath('data.email', 'owner@shop.test');

        $this->freshAuth()->withToken($token)->getJson($this->shopUrl($b, 'api/v1/check_user'))->assertUnauthorized();

        // owner (serial_no 1) of A has no power in B, even on permission routes
        $this->freshAuth()->withToken($token)->postJson($this->shopUrl($b, 'api/v1/products/update-status'), ['slug' => 'x'])
            ->assertUnauthorized();
    }

    public function test_roles_are_per_shop_and_permissions_still_apply(): void
    {
        $a = $this->makeTenant('auth-g');
        $b = $this->makeTenant('auth-h');
        $this->makeOwner($a);
        $this->makeOwner($b, 'owner-b@test.com');

        $this->assertSame(1, tenancy()->runAs($a, fn () => Role::count()));
        $this->assertSame(1, tenancy()->runAs($b, fn () => Role::count()));

        // a staff role without permissions is refused
        tenancy()->runAs($a, function () {
            $staff = Role::create(['name' => 'Staff', 'serial_no' => 3]);
            User::create(['name' => 'Staff', 'email' => 'staff@test.com', 'password' => Hash::make('secret-123'),
                'role_id' => $staff->id, 'status' => 'active']);
        });
        $token = $this->loginToken($a, 'staff@test.com');

        $this->withToken($token)->postJson($this->shopUrl($a, 'api/v1/products/update-status'), ['slug' => 'x'])
            ->assertForbidden();
    }
}
