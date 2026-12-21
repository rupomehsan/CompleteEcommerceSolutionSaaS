<?php

namespace App\Jobs;

use App\Http\Middleware\FlushTenantCache;
use App\Tenancy\PackageContent;
use App\Tenancy\TenantManager;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

/** After a package change: default content for the new storefront, in empty tables only. */
class FillPackageContent implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public int $tries = 3;

    public function __construct(public int $tenantId)
    {
    }

    public function handle(TenantManager $tenancy): void
    {
        $tenant = Tenant::with('plan')->findOrFail($this->tenantId);

        PackageContent::fillEmpty($tenant);
        $tenancy->runAs($tenant, fn () => FlushTenantCache::flush());
    }
}
