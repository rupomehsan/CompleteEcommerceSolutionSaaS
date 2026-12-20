<?php

namespace App\Tenancy;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/** Helpers for "all data of one shop": export, purge, storage usage. */
class TenantData
{
    /** Tables with tenant_id that hold platform records, not shop content. */
    public const CENTRAL = ['tenant_domains', 'subscriptions', 'invoices', 'platform_audit_logs'];

    /** Every shop-content table (has tenant_id), discovered from the schema. */
    public static function tables(): array
    {
        return collect(DB::select(
            "SELECT DISTINCT TABLE_NAME AS t FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND COLUMN_NAME = 'tenant_id' ORDER BY TABLE_NAME"
        ))->pluck('t')->diff(self::CENTRAL)->values()->all();
    }

    public static function uploadDir(int $tenantId): string
    {
        return public_path('uploads/tenants/' . $tenantId);
    }

    public static function storageBytes(int $tenantId): int
    {
        $dir = self::uploadDir($tenantId);

        return File::isDirectory($dir) ? (int) collect(File::allFiles($dir))->sum(fn ($f) => $f->getSize()) : 0;
    }

    /** Write all of a shop's rows to a JSON file; returns the file path. */
    public static function export(int $tenantId, string $path): string
    {
        File::ensureDirectoryExists(dirname($path));
        $out = fopen($path, 'w');

        fwrite($out, '{"exported_at":' . json_encode(now()->toIso8601String()) . ',"tenant_id":' . $tenantId . ',"tables":{');
        foreach (self::tables() as $i => $table) {
            fwrite($out, ($i ? ',' : '') . json_encode($table) . ':[');
            $first = true;
            foreach (DB::table($table)->where('tenant_id', $tenantId)->orderBy(DB::raw('1'))->cursor() as $row) {
                $row = (array) $row;
                unset($row['password'], $row['remember_token']);       // never export secrets
                fwrite($out, ($first ? '' : ',') . json_encode($row, JSON_UNESCAPED_UNICODE));
                $first = false;
            }
            fwrite($out, ']');
        }

        $dir   = self::uploadDir($tenantId);
        $files = File::isDirectory($dir) ? collect(File::allFiles($dir))->map(fn ($f) => str_replace(public_path() . DIRECTORY_SEPARATOR, '', $f->getPathname()))->values()->all() : [];
        fwrite($out, '},"upload_files":' . json_encode(str_replace('\\', '/', $files)) . '}');
        fclose($out);

        return $path;
    }
}
