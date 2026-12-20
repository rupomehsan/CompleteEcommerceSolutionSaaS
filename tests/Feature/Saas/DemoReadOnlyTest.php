<?php

namespace Tests\Feature\Saas;

use Illuminate\Support\Facades\Hash;
use Modules\Management\CMSManagement\HeroSection\Database\Models\Model as Hero;
use Modules\Management\UserManagement\Role\Database\Models\Model as Role;
use Modules\Management\UserManagement\User\Database\Models\Model as User;
use Tests\TenancyTestCase;

/**
 * This project's read-only demo account (EnforceDemoReadOnly) must not catch a
 * real shop's Staff role: signup gives Staff serial_no 3, the same number the
 * demo role uses.
 */
class DemoReadOnlyTest extends TenancyTestCase
{
    public function test_demo_role_is_read_only(): void
    {
        $shop = $this->makeTenant('demo-ro');
        $hero = $this->userWithRole($shop, 'demo', 'demo@shop.test');

        $token = $this->loginToken($shop, 'demo@shop.test');
        $this->withToken($token)->postJson($this->shopUrl($shop, 'api/v1/hero-sections/update-status'), ['slug' => $hero->slug])
            ->assertForbidden();
    }

    public function test_staff_role_with_the_same_serial_can_still_write(): void
    {
        $shop = $this->makeTenant('staff-rw');
        $hero = $this->userWithRole($shop, 'Staff', 'staff@shop.test', ['hero-section-edit']);

        $token = $this->loginToken($shop, 'staff@shop.test');
        $this->withToken($token)->postJson($this->shopUrl($shop, 'api/v1/hero-sections/update-status'), ['slug' => $hero->slug])
            ->assertSuccessful();
    }

    /** Creates a serial_no 3 role + user in the shop and returns a hero to edit. */
    private function userWithRole($shop, string $roleName, string $email, array $permissions = []): Hero
    {
        return tenancy()->runAs($shop, function () use ($roleName, $email, $permissions) {
            $role = Role::create(['name' => $roleName, 'serial_no' => 3]);
            if ($permissions) {
                $role->permissions()->sync(\Modules\Management\UserManagement\Role\Database\Models\Permission::whereIn('slug', $permissions)->pluck('id'));
            }
            User::create(['name' => $roleName, 'email' => $email, 'password' => Hash::make('secret-123'),
                'role_id' => $role->id, 'status' => 'active']);

            return Hero::create(['heading' => 'Hero', 'status' => 'active']);
        });
    }
}
