<?php

namespace Tests;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;
use Modules\Management\UserManagement\Role\Database\Models\Model as Role;
use Modules\Management\UserManagement\User\Database\Models\Model as User;

/**
 * Base class for SaaS tests.
 *
 * - Migrates the _test database once (all module paths) if it is empty.
 * - Wraps every test in a transaction (rolled back afterwards).
 * - Helpers to create shops, users and to call a shop's host.
 */
abstract class TenancyTestCase extends TestCase
{
    use DatabaseTransactions;

    private static bool $schemaReady = false;

    protected function setUpTraits()
    {
        // Must run before DatabaseTransactions opens its transaction (DDL auto-commits in MySQL)
        $this->ensureSchema();

        return parent::setUpTraits();
    }

    private function ensureSchema(): void
    {
        if (self::$schemaReady) {
            return;
        }

        if (!Schema::hasTable('migrations')) {
            Artisan::call('migrate:fresh', ['--force' => true]);
        }
        // Always apply pending migrations (only new ones run), same order as `npm run reload`
        Artisan::call('migrate', ['--force' => true]);
        foreach (['Modules/Management/*/Migrations', 'Modules/Management/*/*/Migrations', 'Modules/Management/*/*/*/Migrations'] as $path) {
            Artisan::call('migrate', ['--force' => true, '--path' => $path]);
        }
        Artisan::call('db:seed', ['--class' => \Modules\Management\UserManagement\Role\Database\Seeders\PermissionSeeder::class, '--force' => true]);

        if (!DB::table('oauth_personal_access_clients')->exists()) {
            Artisan::call('passport:client', ['--personal' => true, '--name' => 'Test Personal Client', '--no-interaction' => true]);
        }

        // updateOrCreate: always run, so plan changes in the seeder reach the test DB
        Artisan::call('db:seed', ['--class' => \Modules\Management\SaaSManagement\Plan\Database\Seeders\Seeder::class, '--force' => true]);

        self::$schemaReady = true;
    }

    protected function tearDown(): void
    {
        tenancy()->forgetCurrent();

        parent::tearDown();
    }

    /** A shop reachable at http://{slug}.localhost */
    protected function makeTenant(string $slug, string $status = 'active', string $plan = 'pro'): Tenant
    {
        $tenant = Tenant::create([
            'name'    => ucfirst($slug) . ' Shop',
            'slug'    => $slug,
            'status'  => $status,
            'plan_id' => Plan::where('slug', $plan)->value('id'),
        ]);

        $tenant->domains()->create([
            'domain'      => $slug . '.' . config('tenancy.base_domain'),
            'is_primary'  => true,
            'verified_at' => now(),
        ]);

        return $tenant;
    }

    /** Turn a plan feature off (e.g. custom_domain), to test a plan that lacks it. */
    protected function closeFeature(string $planSlug, string $feature): void
    {
        $plan = Plan::where('slug', $planSlug)->firstOrFail();
        $plan->update(['limits' => array_merge($plan->limits ?? [], [$feature => false])]);
    }

    /** Owner (serial_no 1) of the given shop. */
    protected function makeOwner(Tenant $tenant, string $email = 'owner@shop.test', string $password = 'secret-123'): User
    {
        $owner = tenancy()->runAs($tenant, function () use ($email, $password) {
            $role = Role::create(['name' => 'Owner', 'serial_no' => 1]);

            return User::create([
                'name'     => 'Owner',
                'email'    => $email,
                'password' => Hash::make($password),
                'role_id'  => $role->id,
                'status'   => 'active',
            ]);
        });

        if (!$tenant->owner_user_id) {
            $tenant->update(['owner_user_id' => $owner->id]);
        }

        return $owner;
    }

    /**
     * Laravel keeps the resolved user on the auth guards for the lifetime of
     * the app instance. Production builds a fresh app per request; tests that
     * make several requests must reset them to behave like separate requests.
     */
    protected function freshAuth(): static
    {
        $this->app['auth']->forgetGuards();

        return $this;
    }

    /** A subscription for the shop (central row). */
    protected function makeSubscription(Tenant $tenant, string $status = 'active', $periodEnd = null, ?string $plan = null, string $cycle = 'monthly'): \Modules\Management\SaaSManagement\Subscription\Database\Models\Model
    {
        $planId = $plan ? Plan::where('slug', $plan)->value('id') : $tenant->plan_id;

        return \Modules\Management\SaaSManagement\Subscription\Database\Models\Model::create([
            'tenant_id'            => $tenant->id,
            'plan_id'              => $planId,
            'billing_cycle'        => $cycle,
            'status'               => $status,
            'current_period_start' => now()->subMonth(),
            'current_period_end'   => $periodEnd ?? now()->addDays(20),
        ]);
    }

    /** A logged-in-able user with a role that has exactly these permission slugs. */
    protected function makeStaff(Tenant $tenant, array $permissions = [], string $email = 'staff@shop.test', string $password = 'secret-123'): User
    {
        return tenancy()->runAs($tenant, function () use ($permissions, $email, $password) {
            $role = Role::create(['name' => 'Staff ' . uniqid(), 'serial_no' => 3]);
            if ($permissions) {
                $role->permissions()->sync(\Modules\Management\UserManagement\Role\Database\Models\Permission::whereIn('slug', $permissions)->pluck('id'));
            }

            return User::create(['name' => 'Staff', 'email' => $email, 'password' => Hash::make($password),
                'role_id' => $role->id, 'status' => 'active']);
        });
    }

    /** Sanctum token of a fresh platform admin (main domain). */
    protected function platformToken(string $email = 'boss@platform.test'): string
    {
        \Modules\Management\SaaSManagement\PlatformAdmin\Database\Models\Model::firstOrCreate(
            ['email' => $email], ['name' => 'Boss', 'password' => 'platform-123']
        );

        return $this->postJson($this->centralUrl('api/platform/login'), ['email' => $email, 'password' => 'platform-123'])
            ->assertOk()->json('data.access_token');
    }

    protected function platformUrl(string $path): string
    {
        return $this->centralUrl('api/platform/' . ltrim($path, '/'));
    }

    /** Absolute URL on a shop's host. */
    protected function shopUrl(Tenant|string $tenant, string $path = '/'): string
    {
        $slug = $tenant instanceof Tenant ? $tenant->slug : $tenant;

        return 'http://' . $slug . '.' . config('tenancy.base_domain') . '/' . ltrim($path, '/');
    }

    protected function centralUrl(string $path = '/', string $sub = ''): string
    {
        return 'http://' . ($sub ? $sub . '.' : '') . config('tenancy.base_domain') . '/' . ltrim($path, '/');
    }

    /** Log a shop user in through the real API and return the Passport token. */
    protected function loginToken(Tenant $tenant, string $email = 'owner@shop.test', string $password = 'secret-123'): string
    {
        $response = $this->postJson($this->shopUrl($tenant, 'api/v1/login'), compact('email', 'password'));
        $response->assertOk();

        return $response->json('data.access_token');
    }
}
