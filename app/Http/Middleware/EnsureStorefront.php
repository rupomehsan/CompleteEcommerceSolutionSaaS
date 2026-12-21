<?php

namespace App\Http\Middleware;

use App\Support\CurrentPackage;
use Closure;
use Illuminate\Http\Request;

/** Route::...->middleware('storefront:business'): the page exists only on shops with that storefront. */
class EnsureStorefront
{
    public function handle(Request $request, Closure $next, string $storefront): mixed
    {
        abort_unless(tenancy()->check() && CurrentPackage::storefront() === $storefront, 404);

        return $next($request);
    }
}
