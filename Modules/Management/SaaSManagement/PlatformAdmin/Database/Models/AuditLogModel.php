<?php

namespace Modules\Management\SaaSManagement\PlatformAdmin\Database\Models;

use Illuminate\Database\Eloquent\Model as EloquentModel;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

/** Central audit trail of platform-admin actions. */
class AuditLogModel extends EloquentModel
{
    public const UPDATED_AT = null;

    protected $table = 'platform_audit_logs';
    protected $guarded = [];
    protected $casts = ['payload' => 'array', 'created_at' => 'datetime'];

    public static function record(?int $adminId, string $action, ?int $tenantId = null, array $payload = []): self
    {
        return static::create([
            'platform_admin_id' => $adminId,
            'action'            => $action,
            'tenant_id'         => $tenantId,
            'payload'           => $payload ?: null,
            'ip'                => app()->runningInConsole() ? null : request()->ip(),
        ]);
    }

    public function admin()
    {
        return $this->belongsTo(Model::class, 'platform_admin_id');
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }
}
