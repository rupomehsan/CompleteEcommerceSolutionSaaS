<?php

namespace Modules\Management\SaaSManagement\Subscription\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

/**
 * Central model. Has tenant_id but is NOT globally scoped.
 */
class InvoiceModel extends EloquentModel
{
    public const RENEWAL = 'renewal';
    public const UPGRADE = 'upgrade';      // price difference of the running period

    protected $table = 'invoices';
    protected $guarded = [];

    protected $casts = [
        'amount'          => 'decimal:2',
        'due_date'        => 'date',
        'paid_at'         => 'datetime',
        'gateway_payload' => 'array',
        'payment_submission' => 'array',
        'submitted_at'    => 'datetime',
        'period_start'    => 'datetime',
        'period_end'      => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function plan()
    {
        return $this->belongsTo(\Modules\Management\SaaSManagement\Plan\Database\Models\Model::class, 'plan_id');
    }

    public function subscription()
    {
        return $this->belongsTo(Model::class, 'subscription_id');
    }
}
