<?php

namespace Tests\Feature\Saas;

use Illuminate\Support\Facades\DB;
use Modules\Management\SaaSManagement\Subscription\Database\Models\Model as Subscription;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;
use Tests\TenancyTestCase;

/** F9.2 — pre-SaaS rows (tenant_id NULL) are adopted into one shop. */
class AdoptExistingShopTest extends TenancyTestCase
{
    public function test_legacy_rows_are_assigned_and_the_old_domain_keeps_working(): void
    {
        $this->withoutVite();
        $other = Tenant::factory()->create(['slug' => 'adopt-other']);
        DB::table('products')->insert(['tenant_id' => $other->id, 'name' => 'Other shop product', 'status' => 'active', 'created_at' => now()]);

        // legacy data: rows without a shop
        $roleId = DB::table('roles')->insertGetId(['name' => 'super_admin', 'serial_no' => 1, 'status' => 'active']);
        $userId = DB::table('users')->insertGetId(['name' => 'Old Admin', 'email' => 'old@shop.test', 'role_id' => $roleId, 'status' => 'active',
            'password' => bcrypt('old-pass-1')]);
        DB::table('products')->insert(['name' => 'Legacy product', 'status' => 'active', 'created_at' => now()]);
        DB::table('hero_sections')->insert(['heading' => 'Legacy hero', 'status' => 'active', 'created_at' => now()]);

        $this->artisan('saas:adopt-existing-shop', ['--slug' => 'oldshop', '--domain' => ['oldshop.test'], '--plan' => 'pro'])
            ->assertSuccessful();

        $tenant = Tenant::where('slug', 'oldshop')->firstOrFail();
        $this->assertSame(0, DB::table('products')->whereNull('tenant_id')->count());
        $this->assertSame($tenant->id, (int) DB::table('users')->where('id', $userId)->value('tenant_id'));
        $this->assertSame($userId, (int) $tenant->owner_user_id);
        $this->assertSame('oldshop.test', $tenant->primaryDomain());
        $this->assertSame('active', Subscription::where('tenant_id', $tenant->id)->value('status'));
        $this->assertSame($other->id, (int) DB::table('products')->where('name', 'Other shop product')->value('tenant_id'), 'other shops untouched');

        // the old domain serves the adopted shop, the old admin can log in
        $this->getJson('http://oldshop.test/api/v1/hero-sections?status=active')->assertOk()->assertSee('Legacy hero')->assertDontSee('Other shop');
        $this->getJson('http://oldshop.test/api/v1/products?status=active')->assertOk()->assertSee('Legacy product')->assertDontSee('Other shop product');
        $this->postJson('http://oldshop.test/api/v1/login', ['email' => 'old@shop.test', 'password' => 'old-pass-1'])->assertOk();

        // running it again changes nothing
        $this->artisan('saas:adopt-existing-shop', ['--slug' => 'oldshop', '--domain' => ['oldshop.test']])->assertSuccessful();
        $this->assertSame(1, Tenant::where('slug', 'oldshop')->count());
        $this->assertSame(1, Subscription::where('tenant_id', $tenant->id)->count());
    }

    public function test_dry_run_changes_nothing(): void
    {
        DB::table('products')->insert(['name' => 'Legacy', 'status' => 'active', 'created_at' => now()]);

        $this->artisan('saas:adopt-existing-shop', ['--slug' => 'dryshop', '--dry-run' => true])->assertSuccessful();

        $this->assertFalse(Tenant::where('slug', 'dryshop')->exists());
        $this->assertSame(1, DB::table('products')->whereNull('tenant_id')->count());
    }
}
