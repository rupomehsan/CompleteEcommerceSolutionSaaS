<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Storefront "My account" pages: a signed-in shop customer only, otherwise to the shop's login page. */
class EnsureCustomer
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (!Auth::guard('customer')->check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect('/account/login?next=' . urlencode($request->getRequestUri()));
        }

        return $next($request);
    }
}
