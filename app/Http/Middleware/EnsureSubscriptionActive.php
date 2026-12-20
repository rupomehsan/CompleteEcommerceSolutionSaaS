<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Like EnforceDemoReadOnly: when a shop is suspended or cancelled its admin
 * becomes read-only. Login, logout and the billing API stay open so the
 * merchant can pay and come back.
 */
class EnsureSubscriptionActive
{
    private const ALWAYS_ALLOWED = [
        'api/v1/login', 'api/v1/logout', 'api/v1/send-otp', 'api/v1/verify-otp', 'api/v1/reset-password',
        'api/v1/saas/billing', 'api/v1/saas/billing/*',
    ];

    public function handle(Request $request, Closure $next): mixed
    {
        $tenant = tenant();

        if ($tenant
            && $tenant->isReadOnly()
            && !in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)
            && !$request->is(...self::ALWAYS_ALLOWED)) {
            return response()->json([
                'status'  => 'error',
                'code'    => 'subscription_inactive',
                'message' => 'আপনার সাবস্ক্রিপশন বন্ধ আছে। চালু করতে বিলিং পেজ থেকে পেমেন্ট করুন।',
            ], 402);
        }

        return $next($request);
    }
}
