<?php

namespace App\Console\Commands\Saas;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Modules\Management\SaaSManagement\PlatformAdmin\Database\Models\AuditLogModel;
use Modules\Management\SaaSManagement\Subscription\Database\Models\Model as Subscription;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

/**
 * 1) Shops suspended longer than purge_after_days become "cancelled".
 * 2) Shops cancelled longer than purge_after_days are listed — and their data
 *    is deleted ONLY with --force (take a backup first). Billing records
 *    (subscriptions, invoices) are kept for accounting.
 */
class PurgeCancelled extends SaasCommand
{
    protected $signature = 'saas:purge-cancelled {--force : Really delete the data (otherwise only report)}';
    protected $description = 'Cancel long-suspended shops and purge long-cancelled ones';

    /** Tables with tenant_id that are NOT purged. */
    private const KEEP = ['tenant_domains', 'subscriptions', 'invoices', 'platform_audit_logs'];

    public function handle(): int
    {
        $days   = (int) config('tenancy.purge_after_days');
        $cutoff = now()->subDays($days);

        Subscription::with('tenant')->where('status', 'suspended')
            ->whereHas('tenant', fn ($q) => $q->where('suspended_at', '<', $cutoff))
            ->each(fn (Subscription $sub) => $this->setStatus($sub, 'cancelled', [
                'meta' => array_merge($sub->tenant->meta ?? [], ['cancelled_at' => now()->toIso8601String()]),
            ]));

        $due = Tenant::where('status', 'cancelled')->get()->filter(function (Tenant $t) use ($cutoff) {
            $at = $t->meta['cancelled_at'] ?? null;
            return empty($t->meta['purged_at']) && $at && now()->parse($at)->lt($cutoff);
        });

        if ($due->isEmpty()) {
            $this->info('Nothing to purge.');
            return self::SUCCESS;
        }

        $this->table(['id', 'slug', 'cancelled_at'], $due->map(fn ($t) => [$t->id, $t->slug, $t->meta['cancelled_at']]));

        if (!$this->option('force')) {
            $this->warn('Dry run: re-run with --force to delete these shops\' data (back up first).');
            return self::SUCCESS;
        }

        $tables = \App\Tenancy\TenantData::tables();

        foreach ($due as $tenant) {
            DB::transaction(function () use ($tables, $tenant) {
                foreach ($tables as $table) {
                    DB::table($table)->where('tenant_id', $tenant->id)->delete();
                }
                $tenant->domains()->delete();
                $tenant->update(['meta' => array_merge($tenant->meta ?? [], ['purged_at' => now()->toIso8601String()])]);
                $tenant->delete();                               // soft delete: the slug stays reserved
            });
            File::deleteDirectory(public_path('uploads/tenants/' . $tenant->id));
            AuditLogModel::record(null, 'tenant.purged', $tenant->id, ['slug' => $tenant->slug]);
            $this->line("Purged {$tenant->slug}");
        }

        return self::SUCCESS;
    }
}
