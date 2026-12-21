<?php

namespace App\Tenancy;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

/**
 * Query builder of every shop-owned model (see BelongsToTenant).
 *
 * Laravel's own forceDelete() and truncate() skip global scopes, so
 * Model::whereIn('id', $ids)->forceDelete() would delete another shop's rows.
 * Here both stay inside the current shop; with no shop they delete nothing.
 */
class TenantBuilder extends Builder
{
    /** Permanently delete the matching rows of this shop, trashed ones included. */
    public function forceDelete()
    {
        return $this->withoutGlobalScope(SoftDeletingScope::class)->toBase()->delete();
    }

    /** "Empty the table" means: this shop's rows only. */
    public function truncate()
    {
        $this->forceDelete();
    }
}
