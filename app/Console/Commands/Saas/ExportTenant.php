<?php

namespace App\Console\Commands\Saas;

use App\Tenancy\TenantData;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

class ExportTenant extends SaasCommand
{
    protected $signature = 'saas:export-tenant {tenant : Tenant id or slug} {--path= : Output file (default: storage/app/exports/SLUG-DATE.json)}';
    protected $description = "Export one shop's data (all tenant tables + list of uploaded files) to JSON";

    public function handle(): int
    {
        $key    = $this->argument('tenant');
        $tenant = Tenant::withTrashed()->where(is_numeric($key) ? 'id' : 'slug', $key)->first();

        if (!$tenant) {
            $this->error("Shop [{$key}] not found.");
            return self::FAILURE;
        }

        $path = $this->option('path') ?: storage_path('app/exports/' . $tenant->slug . '-' . now()->format('Ymd-His') . '.json');
        TenantData::export($tenant->id, $path);

        $this->info("Exported {$tenant->slug} → {$path} (" . round(filesize($path) / 1024, 1) . ' KB)');

        return self::SUCCESS;
    }
}
