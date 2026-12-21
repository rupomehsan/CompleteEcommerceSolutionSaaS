<?php

use Illuminate\Support\Facades\Route;
use Modules\Management\SaaSManagement\PlatformAdmin\Controller\BulkController;
use Modules\Management\SaaSManagement\PlatformAdmin\Controller\Controller;
use Modules\Management\SaaSManagement\PlatformAdmin\Controller\InvoiceAdminController;
use Modules\Management\SaaSManagement\PlatformAdmin\Controller\MetricsController;
use Modules\Management\SaaSManagement\PlatformAdmin\Controller\PlanAdminController;
use Modules\Management\SaaSManagement\PlatformAdmin\Controller\TenantAdminController;
use Modules\Management\SaaSManagement\PlatformAdmin\Controller\TenantCreateController;

/*
|--------------------------------------------------------------------------
| Platform admin API — only on the main domain (tenancy.platform_domain)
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

        Route::post('tenants/bulk', [BulkController::class, 'tenants']);
        Route::post('plans/bulk', [BulkController::class, 'plans']);
        Route::post('invoices/bulk', [BulkController::class, 'invoices']);

        Route::get('demo-shops', [Controller::class, 'demoShops']);
        Route::get('tenants', [Controller::class, 'tenants']);
        Route::post('tenants', [TenantCreateController::class, 'store']);
        Route::get('tenants/{id}/domains', [TenantCreateController::class, 'domains'])->whereNumber('id');
        Route::post('tenants/{id}/domains', [TenantCreateController::class, 'storeDomain'])->whereNumber('id');
        Route::post('tenants/{id}/domains/{domainId}/primary', [TenantCreateController::class, 'primaryDomain'])->whereNumber(['id', 'domainId']);
        Route::delete('tenants/{id}/domains/{domainId}', [TenantCreateController::class, 'destroyDomain'])->whereNumber(['id', 'domainId']);
        Route::get('tenants/{id}', [TenantAdminController::class, 'show'])->whereNumber('id');
        Route::post('tenants/{id}/suspend', [TenantAdminController::class, 'suspend'])->whereNumber('id');
        Route::post('tenants/{id}/activate', [TenantAdminController::class, 'activate'])->whereNumber('id');
        Route::post('tenants/{id}/extend-trial', [TenantAdminController::class, 'extendTrial'])->whereNumber('id');
        Route::post('tenants/{id}/plan', [TenantAdminController::class, 'changePlan'])->whereNumber('id');
        Route::post('tenants/{id}/impersonate', [TenantAdminController::class, 'impersonate'])->whereNumber('id');

        Route::get('plans', [PlanAdminController::class, 'index']);
        Route::get('plans/{id}', [PlanAdminController::class, 'show'])->whereNumber('id');
        Route::post('plans', [PlanAdminController::class, 'store']);
        Route::put('plans/{id}', [PlanAdminController::class, 'update'])->whereNumber('id');

        Route::get('invoices', [InvoiceAdminController::class, 'index']);
        Route::post('invoices/{id}/mark-paid', [InvoiceAdminController::class, 'markPaid'])->whereNumber('id');
        Route::post('invoices/{id}/void', [InvoiceAdminController::class, 'void'])->whereNumber('id');
    });
});
