<?php

namespace App\Tenancy;

use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

/**
 * Starter content per package (config tenancy.provision_seeders).
 *
 * New shops get "common" plus their package's list. A shop that changes
 * package gets the new package's list, but only for tables that are still
 * empty: what the owner wrote (or trashed) is never touched.
 */
class PackageContent
{
    /** @return class-string[] */
    public static function seeders(string $package): array
    {
        return array_merge(
            config('tenancy.provision_seeders.common', []),
            config("tenancy.provision_seeders.$package", [])
        );
    }

    public static function packageOf(Tenant $tenant): string
    {
        return $tenant->plan?->package ?: config('packages.default');
    }

    /** Fill a brand-new shop. */
    public static function provision(Tenant $tenant): void
    {
        app(TenantManager::class)->runAs($tenant, function () use ($tenant) {
            foreach (self::seeders(self::packageOf($tenant)) as $seeder) {
                app($seeder)->run();
            }
        });
    }

    /** Fill only what the shop has never used. Returns the seeders that ran. */
    public static function fillEmpty(Tenant $tenant): array
    {
        return app(TenantManager::class)->runAs($tenant, function () use ($tenant) {
            // Decide first: one seeder's rows must not make the next one look "used"
            $needed = array_values(array_filter(
                config('tenancy.provision_seeders.' . self::packageOf($tenant), []),
                fn ($seeder) => !self::used($seeder::$model)
            ));

            foreach ($needed as $seeder) {
                app($seeder)->run();
            }

            return $needed;
        });
    }

    private static function used(string $model): bool
    {
        $query = $model::query();

        // Trashed rows count: the owner had them and removed them on purpose
        return in_array(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses_recursive($model), true)
            ? $query->withTrashed()->exists()
            : $query->exists();
    }
}
