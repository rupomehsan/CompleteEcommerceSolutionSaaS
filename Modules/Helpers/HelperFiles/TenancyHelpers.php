<?php

/*
|--------------------------------------------------------------------------
| tenancy()  → the TenantManager singleton
| tenant()   → the current shop (Tenant model) or null
| tenant_key → cache key namespaced to the current shop
|--------------------------------------------------------------------------
*/

if (!function_exists('tenancy')) {
    function tenancy(): \App\Tenancy\TenantManager
    {
        return app(\App\Tenancy\TenantManager::class);
    }
}

if (!function_exists('tenant')) {
    function tenant(): ?\Modules\Management\SaaSManagement\Tenant\Database\Models\Model
    {
        return tenancy()->get();
    }
}

if (!function_exists('tenant_key')) {
    /** Shop-specific cache key, e.g. "t12:homepage-cms". */
    function tenant_key(string $key): string
    {
        return 't' . (tenancy()->id() ?? 'central') . ':' . $key;
    }
}

if (!function_exists('tenant_upload_path')) {
    /**
     * Shop-specific upload folder (relative to public/):
     *   uploads/CMSManagement/Banner → uploads/tenants/12/CMSManagement/Banner
     * Without a current shop the path is returned unchanged.
     */
    function tenant_upload_path(string $path): string
    {
        $tenantId = tenancy()->id();
        $path     = trim(str_replace('\\', '/', $path), '/');

        if (!$tenantId || str_starts_with($path, 'uploads/tenants/')) {
            return $path;
        }

        $rest = ltrim(\Illuminate\Support\Str::after($path, 'uploads'), '/');
        if (!str_starts_with($path, 'uploads')) {
            $rest = $path;                         // custom root folder: nest it under the shop
        }

        return rtrim('uploads/tenants/' . $tenantId . '/' . $rest, '/');
    }
}

if (!function_exists('tenant_exists')) {
    /**
     * "exists" validation rule limited to the current shop, so a request can
     * never point at another shop's row (e.g. its category or order).
     *   'category_id' => ['nullable', tenant_exists('product_categories')]
     */
    function tenant_exists(string $table, string $column = 'id'): \Illuminate\Validation\Rules\Exists
    {
        return \Illuminate\Validation\Rule::exists($table, $column)
            ->where('tenant_id', tenancy()->id() ?? 0)
            ->whereNull('deleted_at');
    }
}

if (!function_exists('tenant_url')) {
    /**
     * Absolute URL on a shop's primary domain, keeping the current scheme and
     * a non-standard port (so it works on http://demo.localhost:8000 too).
     */
    function tenant_url(\Modules\Management\SaaSManagement\Tenant\Database\Models\Model $tenant, string $path = '/'): string
    {
        $request = app()->runningInConsole() ? null : request();
        $appUrl  = parse_url((string) config('app.url'));

        $scheme = $request?->getScheme() ?? ($appUrl['scheme'] ?? 'http');
        $port   = $request?->getPort() ?? ($appUrl['port'] ?? null);
        $port   = ($port && !in_array((int) $port, [80, 443], true)) ? ':' . $port : '';

        return $scheme . '://' . $tenant->primaryDomain() . $port . '/' . ltrim($path, '/');
    }
}

if (!function_exists('platform_url')) {
    /** Absolute URL on the platform owner's host (the main domain, see tenancy.platform_domain). */
    function platform_url(string $path = '/'): string
    {
        $request = request();
        $port    = in_array((int) $request->getPort(), [80, 443], true) ? '' : ':' . $request->getPort();

        return $request->getScheme() . '://' . config('tenancy.platform_domain') . $port . '/' . ltrim($path, '/');
    }
}

if (!function_exists('central_url')) {
    /**
     * URL on the platform's own site (landing, signup, payment IPN).
     * TENANCY_CENTRAL_URL when the base domain itself is used by something
     * else (e.g. https://app.softvanta.info); otherwise {scheme}://{base_domain}.
     */
    function central_url(string $path = '/'): string
    {
        $configured = rtrim((string) config('tenancy.central_url'), '/');

        if ($configured === '') {
            $request = app()->runningInConsole() ? null : request();
            $scheme  = $request?->getScheme() ?? (parse_url((string) config('app.url'), PHP_URL_SCHEME) ?: 'http');
            $port    = $request?->getPort();
            $port    = ($port && !in_array((int) $port, [80, 443], true)) ? ':' . $port : '';
            $configured = $scheme . '://' . config('tenancy.base_domain') . $port;
        }

        return $configured . '/' . ltrim($path, '/');
    }
}
