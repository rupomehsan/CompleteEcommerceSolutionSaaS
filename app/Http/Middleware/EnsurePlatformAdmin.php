<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\Management\SaaSManagement\PlatformAdmin\Database\Models\Model as PlatformAdmin;

/**
 * Platform (SaaS owner) API guard.
 *
 * - only on a central host (never on a shop's domain)
 * - only with a Sanctum token issued to a PlatformAdmin
 *   (a shop user's Passport token is rejected)
 * - then switches to central mode: tenant scopes are lifted
 */
class EnsurePlatformAdmin
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (tenancy()->check()) {
            return response()->json(['status' => 'error', 'message' => 'Not found.'], 404);
        }

        $admin = auth('sanctum')->user();

        if (!$admin instanceof PlatformAdmin) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated.'], 401);
        }

        tenancy()->enterCentral();

        return $next($request);
    }
}
