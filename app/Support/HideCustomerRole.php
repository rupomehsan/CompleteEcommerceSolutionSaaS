<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/** Role lists in the admin panel do not show the built-in "Customer" role. */
class HideCustomerRole implements Scope
{
    public const NAME = 'hide-customer-role';

    public function apply(Builder $builder, Model $model): void
    {
        $builder->where(fn ($q) => $q->whereNull($model->qualifyColumn('serial_no'))->orWhere($model->qualifyColumn('serial_no'), '!=', CustomerRole::SERIAL));
    }
}
