<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Who may show our pages in a frame: the page's own site, and for a shop also the
 * platform panel, which opens a shop's admin inside itself. Nobody else can
 * (clickjacking). Browsers follow this header over X-Frame-Options.
 */
class FrameGuard
{
    public function handle(Request $request, Closure $next): mixed
    {
        // Read before the request runs: the shop is forgotten again afterwards
        $platform = tenancy()->check() ? ' ' . rtrim(platform_url('/'), '/') : '';
        $response = $next($request);
        $response->headers->set('Content-Security-Policy', "frame-ancestors 'self'" . $platform);

        return $response;
    }
}
