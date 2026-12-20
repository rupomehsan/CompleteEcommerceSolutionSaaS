<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

/**
 * SaaS seeding:
 *
 *  1) Global data, once: permissions, plans, the first platform admin
 *     (config('tenancy.global_seeders')).
 *  2) Two demo shops, each with its own default content
 *     (config('tenancy.provision_seeders')), seeded inside runAs() so every
 *     row gets that shop's tenant_id.
 *
 * Locally (TENANCY_BASE_DOMAIN=localhost):
 *   http://demo.localhost:8000   and   http://shop2.localhost:8000
 *   platform API: http://platform.localhost:8000/api/platform/login
 */
class DatabaseSeeder extends Seeder
{
    /** Demo shops created on a fresh database. */
    private const DEMO_SHOPS = [
        ['slug' => 'demo',  'name' => 'Demo Shop',   'plan' => 'pro'],
        ['slug' => 'shop2', 'name' => 'Second Shop', 'plan' => 'starter'],
    ];

    public function run(): void
    {
        $this->call(config('tenancy.global_seeders'));

        foreach (self::DEMO_SHOPS as $shop) {
            $tenant = Tenant::firstOrCreate(
                ['slug' => $shop['slug']],
                [
                    'name'    => $shop['name'],
                    'status'  => 'active',
                    'plan_id' => Plan::where('slug', $shop['plan'])->value('id'),
                ]
            );

            $tenant->domains()->firstOrCreate(
                ['domain' => $tenant->slug . '.' . config('tenancy.base_domain')],
                ['is_primary' => true, 'verified_at' => now()]
            );

            tenancy()->runAs($tenant, function () {
                $this->call([...config('tenancy.demo_seeders'), ...config('tenancy.provision_seeders')]);
            });
        }
    }
}
