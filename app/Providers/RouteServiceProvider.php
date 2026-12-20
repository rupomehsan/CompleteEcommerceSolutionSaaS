<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/admin';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // SaaS: public order form, counted per shop and visitor IP (one shop's
        // spam cannot block another shop's buyers behind the same IP)
        RateLimiter::for('place-order', function (Request $request) {
            return Limit::perMinute((int) config('tenancy.orders_per_minute', 5))->by((tenancy()->id() ?? 0) . '|' . $request->ip());
        });

        // SaaS: plain throttle:N,M shares ONE counter per IP across every route that
        // uses it, so typing a shop name on the signup page (check-slug) used up the
        // send-OTP allowance. Each limiter below has its own counter, per shop and
        // per visitor (user id, or IP for guests).
        foreach ([
            'saas-check-slug'   => [60, 1],
            'saas-send-otp'     => [5, 1],
            'saas-signup'       => [10, 1],
            'saas-ipn'          => [60, 1],
            'saas-magic-login'  => [20, 1],
            'platform-login'    => [10, 1],
            'billing-pay'       => [10, 1],
            'shop-export'       => [3, 10],
            'shop-domains'      => [20, 1],
        ] as $name => [$max, $minutes]) {
            RateLimiter::for($name, fn (Request $request) => Limit::perMinutes($minutes, $max)
                ->by($name . '|' . (tenancy()->id() ?? 0) . '|' . ($request->user()?->id ?: $request->ip())));
        }

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            // Modules/Routes/{Backend,Frontend}/ApiRoutes.php are loaded by routes/api.php
            // (with plain require, so they register in every app instance — tests, Octane).
        });
    }
}
