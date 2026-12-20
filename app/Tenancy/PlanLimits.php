<?php

namespace App\Tenancy;

/**
 * The current shop's plan limits (plans.limits JSON). A missing or null
 * limit means unlimited.
 */
class PlanLimits
{
    public static function limit(string $key): mixed
    {
        $limits = tenant()?->plan?->limits ?? [];

        return $limits[$key] ?? null;
    }

    public static function allows(string $key, int $currentUsage): bool
    {
        $limit = self::limit($key);

        return $limit === null || $currentUsage < (int) $limit;
    }

    /** Boolean features: custom_domain, remove_branding, sms_notifications… */
    public static function feature(string $key): bool
    {
        return (bool) self::limit($key);
    }

    /** Standard "upgrade" response for a reached limit. */
    public static function denied(string $message)
    {
        return messageResponse($message, ['code' => 'plan_limit'], 403, 'error');
    }
}
