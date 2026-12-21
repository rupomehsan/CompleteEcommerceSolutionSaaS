<?php

namespace Modules\Management\SaaSManagement\Subscription\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

/**
 * Central model. Has tenant_id but is NOT globally scoped: filter explicitly
 * with ->where('tenant_id', tenancy()->id()) on merchant-facing screens.
 */
class Model extends EloquentModel
{
    protected $table = 'subscriptions';
    protected $guarded = [];

    protected $casts = [
        'current_period_start' => 'datetime',
        'current_period_end'   => 'datetime',
        'cancel_at'            => 'datetime',
        'plan_changes_at'      => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class, 'plan_id');
    }

    /** Smaller plan that starts when the paid period ends. */
    public function nextPlan()
    {
        return $this->belongsTo(Plan::class, 'next_plan_id');
    }

    public function invoices()
    {
        return $this->hasMany(InvoiceModel::class, 'subscription_id');
    }
}
