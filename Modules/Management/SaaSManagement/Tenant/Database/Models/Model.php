<?php

namespace Modules\Management\SaaSManagement\Tenant\Database\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Management\SaaSManagement\Plan\Database\Models\Model as Plan;
use Modules\Management\SaaSManagement\Subscription\Database\Models\Model as Subscription;

/**
 * A shop on the platform. Central model: never tenant-scoped.
 */
class Model extends EloquentModel
{
    use HasFactory, SoftDeletes;

    protected $table = 'tenants';
    protected $guarded = [];

    protected $casts = [
        'meta'          => 'array',
        'trial_ends_at' => 'datetime',
        'suspended_at'  => 'datetime',
    ];

    /** Statuses in which the public storefront is closed. */
    public const STOREFRONT_CLOSED = ['pending', 'suspended', 'cancelled'];

    /** Statuses in which the admin panel is read-only. */
    public const ADMIN_READ_ONLY = ['suspended', 'cancelled'];

    protected static function newFactory(): \Database\Factories\TenantFactory
    {
        return \Database\Factories\TenantFactory::new();
    }

    public function domains()
    {
        return $this->hasMany(TenantDomainModel::class, 'tenant_id');
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class, 'plan_id');
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class, 'tenant_id');
    }

    public function subscription()
    {
        return $this->hasOne(Subscription::class, 'tenant_id')->latestOfMany();
    }

    public function isStorefrontOpen(): bool
    {
        return !in_array($this->status, self::STOREFRONT_CLOSED, true);
    }

    public function isReadOnly(): bool
    {
        return in_array($this->status, self::ADMIN_READ_ONLY, true);
    }

    /** Shops without a plan (adopted before plans existed) keep their domain. */
    public function allowsCustomDomain(): bool
    {
        return !$this->plan || (bool) $this->plan->limit('custom_domain');
    }

    public function primaryDomain(): string
    {
        $own = $this->slug . '.' . config('tenancy.base_domain');
        if (!$this->allowsCustomDomain()) {
            return $own;
        }

        return $this->domains()->where('is_primary', true)->whereNotNull('verified_at')->value('domain')
            ?? $own;
    }
}
