<?php

/*
|--------------------------------------------------------------------------
| SaaS: make generated modules tenant-aware
|--------------------------------------------------------------------------
| make:module / make:table pass their generated migration and model source
| through these. Use the --central flag for platform tables (plans, tenants…)
| that must NOT be scoped to a shop.
*/

if (!function_exists('tenancyMigrationStub')) {
    /** Adds a tenant_id column right after $table->id(). */
    function tenancyMigrationStub(string $content, bool $central = false): string
    {
        if ($central || str_contains($content, "'tenant_id'")) {
            return $content;
        }

        return preg_replace(
            '/^(\s*)\$table->id\(\);(\R)/m',
            "$1\$table->id();$2$1\$table->unsignedBigInteger('tenant_id')->nullable()->index();   // SaaS: owning shop$2",
            $content,
            1
        );
    }
}

if (!function_exists('tenancyModelStub')) {
    /** Adds the BelongsToTenant trait as the first line inside the class body. */
    function tenancyModelStub(string $content, bool $central = false): string
    {
        if ($central || str_contains($content, 'BelongsToTenant')) {
            return $content;
        }

        return preg_replace(
            '/(class\s+\w+\s+extends\s+[\w\\\\]+[^{]*\{)(\R)/',
            "$1$2    use \\App\\Tenancy\\Concerns\\BelongsToTenant;   // SaaS: rows belong to one shop$2",
            $content,
            1
        );
    }
}
