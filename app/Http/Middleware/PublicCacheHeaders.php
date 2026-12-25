<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Lets the visitor's browser reuse a public, same-for-everybody GET answer (homepage content, FAQs, delivery areas …)
 * for a minute (route middleware "public.cache:60"). "private" = browser only, never a shared proxy/CDN; only a
 * successful GET is marked, and a request that carries a login token is left alone (the admin sees its own data).
 */
class PublicCacheHeaders
{
    public function handle(Request $request, Closure $next, int $seconds = 60): mixed
    {
        $response = $next($request);

        if ($request->isMethodCacheable() && $response->getStatusCode() === 200 && !$request->bearerToken() && !$response->headers->has('Set-Cookie')) {
            $response->headers->set('Cache-Control', "private, max-age={$seconds}");
        }

        return $response;
    }
}
