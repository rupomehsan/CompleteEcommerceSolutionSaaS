<?php

namespace App\Http\Middleware;

use App\Tenancy\TenantManager;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

/**
 * Global middleware: works out which shop a request belongs to from its host.
 *
 *   demo.localhost        → tenant with slug "demo"     (sub-domain of base_domain)
 *   rupomwatch.com        → tenant owning that verified custom domain
 *   localhost / platform. → central host, no tenant
 */
class IdentifyTenant
{
    public function __construct(protected TenantManager $tenancy)
    {
    }

    public function handle(Request $request, Closure $next): mixed
    {
        // Every request starts with a clean context and the previous one is
        // restored afterwards (matters for long-running processes and tests).
        $this->tenancy->push(null);

        try {
            return $this->resolve($request, $next);
        } finally {
            $this->tenancy->pop();
        }
    }

    private function resolve(Request $request, Closure $next): mixed
    {
        $host = strtolower($request->getHost());

        // 1) Central hosts: marketing, signup, platform admin
        if (in_array($host, config('tenancy.central_domains', []), true)) {
            return $next($request);
        }

        // 2) Host → tenant id (cached). Status is always read fresh below.
        $tenantId = Cache::remember(
            self::cacheKey($host),
            now()->addMinutes((int) config('tenancy.host_cache_minutes', 10)),
            fn () => self::lookupTenantId($host)
        );

        $tenant = $tenantId ? Tenant::find($tenantId) : null;

        if (!$tenant) {
            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => 'এই ঠিকানায় কোনো শপ পাওয়া যায়নি।'], 404)
                : response()->view('saas.shop-not-found', ['host' => $host], 404);
        }

        // 3) Closed shops: storefront shows "unavailable"; admin stays reachable for billing
        $isStorefront = $request->is('/', 'api/v1/public/*', 'shop', 'category/*', 'product/*', 'cart', 'checkout', 'blog', 'blog/*');
        if ($isStorefront && !$tenant->isStorefrontOpen()) {
            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'message' => 'এই শপটি সাময়িকভাবে বন্ধ আছে।'], 402)
                : response()->view('saas.shop-unavailable', ['tenant' => $tenant], 402);
        }

        $this->tenancy->set($tenant);
        Log::withContext(['tenant_id' => $tenant->id, 'tenant' => $tenant->slug]);

        return $next($request);
    }

    public static function cacheKey(string $host): string
    {
        return 'tenancy:host:' . strtolower($host);
    }

    /** Forget the cached lookup after a slug or domain changes. */
    public static function forgetHost(string $host): void
    {
        Cache::forget(self::cacheKey($host));
    }

    private static function lookupTenantId(string $host): ?int
    {
        $base = strtolower(config('tenancy.base_domain'));

        if (str_ends_with($host, '.' . $base)) {
            $slug = substr($host, 0, -strlen('.' . $base));

            // Only one label deep: "a.b.localhost" is not a shop
            if ($slug !== '' && !str_contains($slug, '.')) {
                return Tenant::where('slug', $slug)->value('id');
            }

            return null;
        }

        $tenant = Tenant::with('plan')->whereHas('domains', fn ($q) => $q
                ->where('domain', $host)
                ->whereNotNull('verified_at'))
            ->first();

        // The record stays after a downgrade, but only answers while the plan includes it
        return $tenant?->allowsCustomDomain() ? $tenant->id : null;
    }
}
