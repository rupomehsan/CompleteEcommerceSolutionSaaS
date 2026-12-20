<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnforceDemoReadOnly
{
    /**
     * Blanket safety net: the "demo" role (serial_no 3) may only make GET/HEAD/OPTIONS
     * requests. This backstops modules whose routes don't declare per-action
     * permission middleware, so the demo account stays read-only everywhere,
     * not just on routes that happen to be gated.
     */
    public function handle(Request $request, Closure $next): mixed
    {
        if (in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'])) {
            return $next($request);
        }

        // SaaS: demo users only exist inside shops. On central hosts (platform admin,
        // signup) never touch the Passport guard: when Passport sees a bearer token it
        // cannot parse (a platform Sanctum token) it blanks the Authorization header.
        if (!tenancy()->check()) {
            return $next($request);
        }

        $user = auth('api')->user();

        if ($user) {
            $role = $user->role()->first();

            // SaaS: signup gives every shop a "Staff" role with serial_no 3 too, so
            // the demo account is the role named "demo", not just serial_no 3.
            if ($role && $role->serial_no == 3 && strtolower((string) $role->name) === 'demo') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Demo account is read-only. Create, edit and delete actions are disabled.',
                ], 403);
            }
        }

        return $next($request);
    }
}
