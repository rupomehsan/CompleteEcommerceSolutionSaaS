<?php

namespace App\Http\Middleware;

use App\Tenancy\PlanLimits;
use App\Tenancy\TenantData;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Plan storage quota (limits.storage_mb) for uploads. Only requests that
 * carry files are checked; usage is cached per shop for a few minutes.
 */
class EnsureStorageQuota
{
    public function handle(Request $request, Closure $next): mixed
    {
        $tenant = tenant();
        $files  = $request->allFiles();

        if (!$tenant || empty($files)) {
            return $next($request);
        }

        $limitMb = PlanLimits::limit('storage_mb');
        if ($limitMb === null) {
            return $next($request);
        }

        $incoming = collect($files)->flatten()->sum(fn ($f) => $f?->getSize() ?? 0);
        $used     = Cache::remember(tenant_key('storage-bytes'), now()->addMinutes(5), fn () => TenantData::storageBytes($tenant->id));

        if ($used + $incoming > (int) $limitMb * 1048576) {
            return messageResponse(
                "স্টোরেজ সীমা ({$limitMb} MB) শেষ। পুরনো ছবি মুছুন বা আপগ্রেড করুন।",
                ['code' => 'plan_limit', 'used_mb' => round($used / 1048576, 1)],
                403,
                'error'
            );
        }

        $response = $next($request);
        Cache::forget(tenant_key('storage-bytes'));                   // usage changed

        return $response;
    }
}
