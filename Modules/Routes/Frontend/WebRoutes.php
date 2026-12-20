<?php

use Illuminate\Support\Facades\Route;
use Modules\Controllers\Frontend\Auth\AuthController;
use Modules\Controllers\Frontend\FrontendController;
use Modules\Management\SaaSManagement\PlatformAdmin\Controller\PlatformAppController;
use Modules\Management\SaaSManagement\Signup\Controller\Controller as SignupController;
use Modules\Management\SaaSManagement\Tenant\Controller\MagicLoginController;
use Modules\Management\SaaSManagement\Tenant\Controller\TlsCheckController;
use Modules\Management\SaaSManagement\Subscription\Controller\PaymentController;

/*
|--------------------------------------------------------------------------
| SaaS: platform admin panel (platform.{base_domain}) — must come before "/"
|--------------------------------------------------------------------------
*/
Route::domain(config('tenancy.platform_domain'))->group(function () {
    Route::get('/', PlatformAppController::class)->name('platform.app');
});

/*
|--------------------------------------------------------------------------
| SaaS: signup (central domain) and one-time login links (shop domain)
|--------------------------------------------------------------------------
*/
Route::get('/signup', [SignupController::class, 'page'])->middleware('central')->name('saas.signup');
foreach (['terms', 'privacy', 'refund', 'help'] as $page) {
    Route::view('/' . $page, 'saas.legal.' . $page)->middleware('central')->name('saas.' . $page);
}
Route::get('/saas/magic-login/{user}', MagicLoginController::class)
    ->whereNumber('user')
    ->middleware(['signed:relative', 'throttle:saas-magic-login'])
    ->name('saas.magic-login');

// Merchant's browser returns from the payment gateway (gateway POSTs a form: CSRF exempt)
Route::match(['get', 'post'], '/saas/payment-return/{gateway}/{result}', [PaymentController::class, 'browserReturn'])
    ->whereAlpha('gateway')->whereIn('result', PaymentController::RESULTS)
    ->name('saas.payment-return');

// Uptime monitor
Route::get('/health', \Modules\Management\SaaSManagement\PlatformAdmin\Controller\HealthController::class)->name('saas.health');

// Caddy on-demand TLS "ask" endpoint (answers local requests only)
Route::get('/internal/tls-check', TlsCheckController::class)->name('saas.tls-check');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

Route::get('/',[FrontendController::class,"HomePage"])->name('home');

Route::get('/login', [AuthController::class, 'LoginPage'])->name('LoginPage');
Route::get('/forgot-password', [AuthController::class, 'ForgotPassword'])->name('ForgotPassword');
