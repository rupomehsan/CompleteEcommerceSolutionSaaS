<?php

namespace Modules\Management\SaaSManagement\Plan\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

/**
 * Central model (not tenant-scoped).
 */
class Model extends EloquentModel
{
    protected $table = 'plans';
    protected $guarded = [];

    protected $casts = [
        'limits'        => 'array',
        'is_active'     => 'boolean',
        'price_monthly' => 'decimal:2',
        'price_yearly'  => 'decimal:2',
    ];

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    /** A single limit; null means unlimited / not set. */
    public function limit(string $key): mixed
    {
        return $this->limits[$key] ?? null;
    }
}
