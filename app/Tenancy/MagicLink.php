<?php

namespace App\Tenancy;

use Illuminate\Support\Facades\URL;
use Modules\Management\SaaSManagement\Tenant\Database\Models\Model as Tenant;

/**
 * One-time, 5-minute login links into a shop's admin panel.
 * Used after signup (auto-login) and for platform-admin impersonation.
 *
 * The signature covers only the path (relative), so the link can be built on
 * the central domain and opened on the shop's domain.
 */
class MagicLink
{
    public const MINUTES = 5;

    public static function url(Tenant $tenant, int $userId, string $redirect = '/admin#/dashboard', ?int $impersonatorId = null): string
    {
        $params = ['user' => $userId, 'redirect' => self::safeRedirect($redirect)];
        if ($impersonatorId) {
            $params['by'] = $impersonatorId;
        }

        $path = URL::temporarySignedRoute('saas.magic-login', now()->addMinutes(self::MINUTES), $params, false);

        return tenant_url($tenant, $path);
    }

    /** Only allow redirects into this shop's admin panel (no open redirect). */
    public static function safeRedirect(?string $redirect): string
    {
        return is_string($redirect) && preg_match('#^/admin(?:[/\#?].*)?$#', $redirect) ? $redirect : '/admin#/dashboard';
    }
}
