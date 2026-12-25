<?php

use Illuminate\Support\Facades\Route;
use Modules\Controllers\Frontend\Auth\AuthController;
use Modules\Controllers\Frontend\BusinessController;
use Modules\Controllers\Frontend\FrontendController;
use Modules\Management\SaaSManagement\Signup\Controller\Controller as SignupController;
use Modules\Management\SaaSManagement\Tenant\Controller\MagicLoginController;
use Modules\Management\SaaSManagement\Tenant\Controller\TlsCheckController;
use Modules\Management\SaaSManagement\Subscription\Controller\PaymentController;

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

/*
|--------------------------------------------------------------------------
| Business storefront (Professional): 404 on Basic and Medium shops
|--------------------------------------------------------------------------
*/
Route::controller(BusinessController::class)->middleware('storefront:business')->group(function () {
    Route::get('/shop', 'shop')->name('shop');
    Route::get('/category/{slug}', 'category')->name('shop.category');
    Route::get('/product/{slug}', 'product')->name('shop.product');
    Route::get('/cart', 'cart')->name('shop.cart');
    Route::get('/checkout', 'checkout')->name('shop.checkout');
    Route::get('/blog', 'blog')->name('shop.blog');
    Route::get('/blog/{slug}', 'post')->name('shop.post');
});

/* Professional storefront: customer accounts (guests can still order and follow it on /track) */
Route::controller(\Modules\Controllers\Frontend\CustomerAccountController::class)->middleware(['storefront:business', 'locale'])->group(function () {
    Route::get('/quick/{slug}', 'quick')->middleware('throttle:120,1');
    Route::get('/track', 'track')->name('shop.track')->middleware('throttle:30,1');
    Route::get('/account/login', 'loginPage')->name('shop.account.login');
    Route::post('/account/login', 'login')->middleware('throttle:20,1');
    Route::get('/account/register', 'registerPage')->name('shop.account.register');
    Route::post('/account/register', 'register')->middleware('throttle:10,1');
    Route::post('/account/logout', 'logout')->name('shop.account.logout');
    Route::get('/account/forgot', 'forgotPage');
    Route::post('/account/forgot', 'forgot')->middleware('throttle:5,1');
    Route::get('/account/reset/{id}', 'resetPage')->middleware('signed')->name('shop.account.reset');
    Route::post('/account/reset/{id}', 'reset')->middleware(['signed', 'throttle:10,1']);

    Route::middleware('customer')->group(function () {
        Route::get('/account', 'dashboard')->name('shop.account');
        Route::get('/account/orders', 'orders');
        Route::get('/account/orders/{number}', 'order');
        Route::post('/account/orders/{number}/cancel', 'cancel');
        Route::get('/account/profile', 'profilePage');
        Route::post('/account/profile', 'profile');
        Route::post('/account/password', 'password');
        Route::get('/wishlist', 'wishlistPage')->name('shop.wishlist');
        Route::get('/wishlist/items', 'wishlistItems')->middleware('throttle:60,1');
        Route::post('/account/wishlist/sync', 'wishlistSync');
        Route::post('/account/wishlist/toggle', 'wishlistToggle');
    });
});

// Checkout of a logged-in buyer needs the session, so Professional shops post the order here (the public API stays for the other themes)
Route::post('/checkout/place-order', [\Modules\Controllers\Frontend\PublicOrderController::class, 'placeOrder'])
    ->middleware(['storefront:business', 'locale', 'throttle:place-order'])->name('shop.place-order');

Route::get('/login', [AuthController::class, 'LoginPage'])->name('LoginPage');
Route::get('/forgot-password', [AuthController::class, 'ForgotPassword'])->name('ForgotPassword');
