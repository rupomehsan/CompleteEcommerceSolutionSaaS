<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * After a successful admin write (POST/PUT/PATCH/DELETE by a logged-in shop
 * user) clear that shop's cache (homepage CMS + App\Support\ShopCache). Catches every CMS change,
 * including bulk actions that bypass model events.
 */
class FlushTenantCache
{
    /** Cache keys (without the shop prefix) rebuilt from CMS data. */
    public const KEYS = ['homepage-cms'];

    public function handle(Request $request, Closure $next): mixed
    {
        $response = $next($request);

        if (!in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)
            && tenancy()->check()
            && $request->bearerToken()
            && $response->getStatusCode() < 400
            && auth('api')->check()) {
            self::flush();
        }

        return $response;
    }

    public static function flush(): void
    {
        foreach (self::KEYS as $key) {
            Cache::forget(tenant_key($key));
        }

        \App\Support\ShopCache::bump();   // storefront pages, header/footer data, admin look-up lists
    }
}
