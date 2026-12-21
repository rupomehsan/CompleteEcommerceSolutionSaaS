<?php

namespace App\Tenancy\Concerns;

use App\Tenancy\TenantBuilder;
use App\Tenancy\TenantManager;
use Illuminate\Database\Eloquent\Builder;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

/**
 * Makes a model belong to one shop.
 *
 *  - Every query gets  WHERE {table}.tenant_id = <current shop>
 *  - New rows get tenant_id filled in automatically
 *  - FAIL-CLOSED: with no current shop (and not in central mode) queries
 *    return nothing and creates throw, instead of leaking every shop's data.
 *
 * Bulk forceDelete() and truncate() are kept inside the shop by TenantBuilder.
 *
 * Not covered (filter by hand): DB::table(), DB::select(),
 * withoutGlobalScopes(), and the unique:/exists: validation rules.
 */
trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope('tenant', function (Builder $query) {
            $tenancy = app(TenantManager::class);

            if ($tenancy->isCentral()) {
                return;                                   // platform admin sees every shop
            }

            // No shop known → id 0 never exists → no rows
            $query->where($query->qualifyColumn('tenant_id'), $tenancy->id() ?? 0);
        });

        static::creating(function ($model) {
            if (!empty($model->tenant_id)) {
                return;
            }

            $tenantId = app(TenantManager::class)->id();

            if ($tenantId === null) {
                throw new \RuntimeException('Tenant context ছাড়া ' . static::class . ' তৈরি করা যাবে না।');
            }

            $model->tenant_id = $tenantId;
        });

        // A row can never be moved to another shop by mass assignment
        static::updating(function ($model) {
            if ($model->isDirty('tenant_id') && $model->getOriginal('tenant_id') !== null
                && !app(TenantManager::class)->isCentral()) {
                $model->tenant_id = $model->getOriginal('tenant_id');
            }
        });
    }

    public function newEloquentBuilder($query)
    {
        return new TenantBuilder($query);
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }
}
