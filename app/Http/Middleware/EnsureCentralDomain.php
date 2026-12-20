<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Routes that only exist on the platform's own domain (signup, marketing). */
class EnsureCentralDomain
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (tenancy()->check()) {
            abort(404);
        }

        return $next($request);
    }
}
