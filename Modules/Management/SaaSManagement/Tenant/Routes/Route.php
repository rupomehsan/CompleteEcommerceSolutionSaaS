<?php

use Illuminate\Support\Facades\Route;
use Modules\Management\SaaSManagement\Subscription\Controller\PaymentController;
use Modules\Management\SaaSManagement\Tenant\Controller\DomainController;
use Modules\Management\SaaSManagement\Tenant\Controller\ShopController;

/*
|--------------------------------------------------------------------------
| Merchant's SaaS API (shop domain, logged in)
|--------------------------------------------------------------------------
*/

Route::prefix('v1/saas')->middleware('auth:api')->group(function () {
    Route::get('shop', [ShopController::class, 'shop']);

    Route::middleware('permission:billing-manage')->group(function () {
        Route::get('billing', [ShopController::class, 'billing']);
        Route::post('billing/checkout', [ShopController::class, 'checkout']);
        Route::post('billing/invoices/{number}/pay', [ShopController::class, 'submitPayment'])->middleware('throttle:billing-pay');
        Route::post('billing/invoices/{number}/pay-online', [PaymentController::class, 'payOnline'])->middleware('throttle:billing-pay');
        Route::post('billing/change-plan', [ShopController::class, 'changePlan']);
        Route::post('billing/keep-plan', [ShopController::class, 'keepPlan']);
        Route::post('billing/cancel', [ShopController::class, 'cancel']);
        Route::post('billing/resume', [ShopController::class, 'resume']);
        Route::get('export', [ShopController::class, 'export'])->middleware('throttle:shop-export');
    });

    // Custom domains: Growth/Pro plans (plan feature custom_domain)
    Route::middleware(['permission:settings-edit', 'plan.feature:custom_domain'])->group(function () {
        Route::get('domains', [DomainController::class, 'index']);
        Route::post('domains', [DomainController::class, 'store'])->middleware('throttle:shop-domains');
        Route::post('domains/{id}/verify', [DomainController::class, 'verify'])->whereNumber('id')->middleware('throttle:shop-domains');
        Route::post('domains/{id}/primary', [DomainController::class, 'primary'])->whereNumber('id');
        Route::delete('domains/{id}', [DomainController::class, 'destroy'])->whereNumber('id');
    });

    Route::middleware('permission:settings-edit')->group(function () {
        Route::get('onboarding', [ShopController::class, 'onboarding']);
        Route::post('onboarding/{step}', [ShopController::class, 'saveStep']);
    });
});

/*
|--------------------------------------------------------------------------
| Payment gateway server-to-server notification (central domain)
|--------------------------------------------------------------------------
*/
Route::post('billing/ipn/{gateway}', [PaymentController::class, 'ipn'])
    ->middleware(['central', 'throttle:saas-ipn'])
    ->whereAlpha('gateway');
