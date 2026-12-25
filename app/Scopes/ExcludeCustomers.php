<?php

namespace App\Scopes;

use App\Models\CustomerAccount;
use App\Support\CustomerRole;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * The admin `users` model never returns a customer: not in the user list, not at the admin login,
 * and not when an API token is resolved. So a customer can never reach the admin panel,
 * whatever password they know. Only App\Models\CustomerAccount sees them.
 */
class ExcludeCustomers implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if ($model instanceof CustomerAccount) {
            return;
        }
        $col = $model->qualifyColumn('role_id');
        $builder->where(fn ($q) => $q->whereNull($col)->orWhereNotIn($col, CustomerRole::ids()));
    }
}
