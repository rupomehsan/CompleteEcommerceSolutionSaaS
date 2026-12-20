<?php

use Illuminate\Support\Facades\Route;
use Modules\Management\SaaSManagement\PlatformAdmin\Controller\Controller;
use Modules\Management\SaaSManagement\PlatformAdmin\Controller\InvoiceAdminController;
use Modules\Management\SaaSManagement\PlatformAdmin\Controller\MetricsController;
use Modules\Management\SaaSManagement\PlatformAdmin\Controller\PlanAdminController;
use Modules\Management\SaaSManagement\PlatformAdmin\Controller\TenantAdminController;

/*
|--------------------------------------------------------------------------
| Platform admin API — only on the platform host (platform.{base_domain})
|--------------------------------------------------------------------------
| Shop domains never match these routes, so they 404 there.
*/

Route::domain(config('tenancy.platform_domain'))->prefix('platform')->group(function () {
    Route::post('login', [Controller::class, 'login'])->middleware('throttle:platform-login');

    Route::middleware('platform')->group(function () {
        Route::post('logout', [Controller::class, 'logout']);
        Route::get('me', [Controller::class, 'me']);

        Route::get('metrics', [MetricsController::class, 'index']);
        Route::get('audit-logs', [MetricsController::class, 'auditLogs']);

        Route::get('tenants', [Controller::class, 'tenants']);
        Route::get('tenants/{id}', [TenantAdminController::class, 'show'])->whereNumber('id');
        Route::post('tenants/{id}/suspend', [TenantAdminController::class, 'suspend'])->whereNumber('id');
        Route::post('tenants/{id}/activate', [TenantAdminController::class, 'activate'])->whereNumber('id');
        Route::post('tenants/{id}/extend-trial', [TenantAdminController::class, 'extendTrial'])->whereNumber('id');
        Route::post('tenants/{id}/plan', [TenantAdminController::class, 'changePlan'])->whereNumber('id');
        Route::post('tenants/{id}/impersonate', [TenantAdminController::class, 'impersonate'])->whereNumber('id');

        Route::get('plans', [PlanAdminController::class, 'index']);
        Route::post('plans', [PlanAdminController::class, 'store']);
        Route::put('plans/{id}', [PlanAdminController::class, 'update'])->whereNumber('id');

        Route::get('invoices', [InvoiceAdminController::class, 'index']);
        Route::post('invoices/{id}/mark-paid', [InvoiceAdminController::class, 'markPaid'])->whereNumber('id');
        Route::post('invoices/{id}/void', [InvoiceAdminController::class, 'void'])->whereNumber('id');
    });
});
