<?php

namespace Database\Seeders;

use App\Jobs\ProvisionTenantContent;
use App\Tenancy\PackageContent;
use Illuminate\Database\Seeder;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Modules\Management\SaaSManagement\Subscription\Database\Models\Model as Subscription;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

/**
 * SaaS seeding:
 *
 *  1) Global data, once: permissions, plans, the first platform admin
 *     (config('tenancy.global_seeders')).
 *  2) One demo shop per package (config('tenancy.demo_shops')) with that
 *     package's starter content plus sample customers, orders and reviews.
 *     A demo shop that already exists is left alone, so seeding twice is safe.
 *
 * Locally (TENANCY_BASE_DOMAIN=localhost):
 *   http://demo-basic.localhost:8000, demo-medium…, demo-pro…
 *   platform owner: http://localhost:8000/login
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(config('tenancy.global_seeders'));

        foreach (config('tenancy.demo_shops') as $package => $slug) {
            $tenant = Tenant::firstOrCreate(
                ['slug' => $slug],
                [
                    'name'    => config("packages.packages.$package.label") . ' Demo',
                    'status'  => 'active',
                    'plan_id' => Plan::where('slug', $package)->value('id'),
                ]
            );

            if (!$tenant->wasRecentlyCreated) {
                continue;
            }

            $tenant->domains()->firstOrCreate(
                ['domain' => $tenant->slug . '.' . config('tenancy.base_domain')],
                ['is_primary' => true, 'verified_at' => now()]
            );

            Subscription::create([
                'tenant_id'            => $tenant->id,
                'plan_id'              => $tenant->plan_id,
                'billing_cycle'        => 'monthly',
                'status'               => 'active',
                'current_period_start' => now(),
                'current_period_end'   => now()->addYears(5),          // a demo never expires
            ]);

            // Shop content first: demo orders and reviews are built from its products
            PackageContent::provision($tenant);
            tenancy()->runAs($tenant, function () use ($tenant, $package) {
                $this->call(config('tenancy.demo_seeders'));
                // Professional demo: sample data for every Professional module (docs/Command.txt)
                if ($package === 'pro') {
                    $this->call(ProDemoSeeder::class);
                    $this->call(ProStorefrontDemoSeeder::class);
                    $this->call(BorkaDemoSeeder::class);   // the Professional demo is a borka / abaya store
                }
                if ($package !== 'pro') {
                    ProvisionTenantContent::setSetting('site_name', $tenant->name);
                    ProvisionTenantContent::setSetting('meta_title', $tenant->name);
                }
            });
        }
    }
}
