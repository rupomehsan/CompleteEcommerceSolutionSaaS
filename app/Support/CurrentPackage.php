<?php

namespace App\Support;

/**
 * The package (basic / medium / pro) the current request runs under, and
 * whether a permission slug's module is open in it. See config/packages.php.
 *
 * Resolution order:
 *   1. Local development with PACKAGE_SWITCHER=true: the header select,
 *      sent by the admin panel as the X-Package-Preview request header.
 *   2. (After the SaaS kit is ported) the current shop's plan.
 *   3. config('packages.default') / APP_PACKAGE.
 */
class CurrentPackage
{
    public const PREVIEW_HEADER = 'X-Package-Preview';

    public static function key(): string
    {
        $packages = config('packages.packages', []);

        if (self::switcherEnabled()) {
            $preview = request()?->header(self::PREVIEW_HEADER);
            if (is_string($preview) && isset($packages[$preview])) {
                return $preview;
            }
        }

        // SaaS kit (task 4.3): return tenant()?->plan?->package ?? default

        $default = (string) config('packages.default', 'pro');

        return isset($packages[$default]) ? $default : 'pro';
    }

    /** The header select is a local development tool only. */
    public static function switcherEnabled(): bool
    {
        return app()->environment('local') && (bool) config('packages.switcher');
    }

    /** Module key of a permission slug: blog-category-view -> blog-category. */
    public static function moduleOf(string $permissionSlug): string
    {
        $aliases = config('packages.aliases', []);
        if (isset($aliases[$permissionSlug])) {
            return $aliases[$permissionSlug];
        }

        $actions = implode('|', array_map('preg_quote', config('packages.actions', [])));

        return $actions === '' ? $permissionSlug : preg_replace('/-(' . $actions . ')$/', '', $permissionSlug);
    }

    /** Is the module of this permission slug open in the current package? */
    public static function allows(string $permissionSlug, ?string $package = null): bool
    {
        $package = $package ?? self::key();
        $config = config("packages.packages.$package");
        if (!$config) {
            return false;
        }

        $module = self::moduleOf($permissionSlug);

        if (in_array($module, $config['except'] ?? [], true)) {
            return false;
        }

        $open = array_merge(config('packages.common', []), $config['modules'] ?? []);

        return in_array('*', $open, true) || in_array($module, $open, true);
    }

    /** True when at least one slug of an OR list ("role-details|role-edit") is allowed. */
    public static function allowsAny(array $permissionSlugs): bool
    {
        foreach ($permissionSlugs as $slug) {
            if (self::allows(trim($slug))) {
                return true;
            }
        }

        return false;
    }

    /** What the admin panel needs to filter menus, routes and dashboard cards. */
    public static function forFrontend(): array
    {
        $key = self::key();
        $config = config("packages.packages.$key", []);

        return [
            'key'      => $key,
            'label'    => $config['label'] ?? $key,
            'common'   => config('packages.common', []),
            'modules'  => $config['modules'] ?? [],
            'except'   => $config['except'] ?? [],
            'actions'  => config('packages.actions', []),
            'aliases'  => config('packages.aliases', []),
            'switcher' => self::switcherEnabled(),
            'all'      => collect(config('packages.packages', []))
                ->map(fn ($package, $packageKey) => ['key' => $packageKey, 'label' => $package['label'] ?? $packageKey])
                ->values()
                ->all(),
        ];
    }
}
