<?php

namespace Modules\Management\SaaSManagement\Plan\Database\Seeders;

use Illuminate\Database\Seeder as SeederClass;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;

/**
 * Global seeder. Prices are placeholders: set real ones from the platform panel.
 * Limits fit a multi-item (catalog) shop: a new shop starts with 15 sample
 * products, so even Starter must allow a real catalog.
 */
class Seeder extends SeederClass
{
    public function run(): void
    {
        $plans = [
            ['slug' => 'starter', 'name' => 'Starter', 'price_monthly' => 499, 'price_yearly' => 4990, 'sort_order' => 1, 'limits' => [
                'max_products' => 50, 'max_orders_per_month' => 300, 'max_staff' => 1, 'storage_mb' => 200,
                'custom_domain' => false, 'remove_branding' => false, 'sms_notifications' => false,
            ]],
            ['slug' => 'growth', 'name' => 'Growth', 'price_monthly' => 999, 'price_yearly' => 9990, 'sort_order' => 2, 'limits' => [
                'max_products' => 300, 'max_orders_per_month' => 1500, 'max_staff' => 3, 'storage_mb' => 1024,
                'custom_domain' => true, 'remove_branding' => true, 'sms_notifications' => true,
            ]],
            ['slug' => 'pro', 'name' => 'Pro', 'price_monthly' => 1999, 'price_yearly' => 19990, 'sort_order' => 3, 'limits' => [
                'max_products' => null, 'max_orders_per_month' => null, 'max_staff' => 10, 'storage_mb' => 5120,
                'custom_domain' => true, 'remove_branding' => true, 'sms_notifications' => true,
            ]],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['slug' => $plan['slug']], $plan + ['trial_days' => 14, 'is_active' => true]);
        }
    }
}
