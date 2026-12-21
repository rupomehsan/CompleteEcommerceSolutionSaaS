<?php

namespace Modules\Management\SaaSManagement\Tenant\Database\Models;

use App\Tenancy\DomainVerifier;
use Illuminate\Database\Eloquent\Model as EloquentModel;

class TenantDomainModel extends EloquentModel
{
    protected $table = 'tenant_domains';
    protected $guarded = [];

    protected $casts = [
        'is_primary'  => 'boolean',
        'verified_at' => 'datetime',
    ];

    /** {slug}.{base_domain}: always there, can't be removed. */
    public function isPlatformSubdomain(): bool
    {
        return str_ends_with($this->domain, '.' . strtolower(config('tenancy.base_domain')));
    }

    /**
     * DNS records the domain's owner has to add. The TXT record proves ownership,
     * so it is only needed while the domain is not verified.
     */
    public function dnsRecords(): array
    {
        $records = [
            ['type' => 'CNAME', 'name' => $this->domain, 'value' => config('tenancy.cname_target'), 'note' => 'সাবডোমেইন (www.…) হলে'],
            ['type' => 'A', 'name' => $this->domain, 'value' => config('tenancy.server_ip') ?: 'SERVER_IP', 'note' => 'মূল ডোমেইন (rupomwatch.com) হলে'],
        ];
        if (!$this->verified_at) {
            array_unshift($records, ['type' => 'TXT', 'name' => DomainVerifier::recordName($this->domain), 'value' => $this->verification_token]);
        }

        return $records;
    }

    public function tenant()
    {
        return $this->belongsTo(Model::class, 'tenant_id');
    }
}
