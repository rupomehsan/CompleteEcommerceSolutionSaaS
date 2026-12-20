<?php

namespace Modules\Management\SaaSManagement\Tenant\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;

class TenantDomainModel extends EloquentModel
{
    protected $table = 'tenant_domains';
    protected $guarded = [];

    protected $casts = [
        'is_primary'  => 'boolean',
        'verified_at' => 'datetime',
    ];

    public function tenant()
    {
        return $this->belongsTo(Model::class, 'tenant_id');
    }
}
