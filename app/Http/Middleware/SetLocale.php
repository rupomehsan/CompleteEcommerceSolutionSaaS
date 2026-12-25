<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Language of the messages a visitor gets back from the public storefront API.
 *
 * The storefront sends its language in the X-Lang header (and keeps it in the "lang"
 * cookie). Only the languages we actually have are accepted; anything else — or
 * nothing — means Bangla, the language the messages are written in. English comes
 * from lang/en.json, where the Bangla sentence is the key.
 */
class SetLocale
{
    public const LOCALES = ['bn', 'en'];

    public function handle(Request $request, Closure $next)
    {
        $wanted = $request->header('X-Lang') ?: $request->cookie('lang');

        app()->setLocale(in_array($wanted, self::LOCALES, true) ? $wanted : 'bn');

        return $next($request);
    }
}
