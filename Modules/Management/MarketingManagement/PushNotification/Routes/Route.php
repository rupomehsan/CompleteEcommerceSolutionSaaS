<?php

use Modules\Management\MarketingManagement\PushNotification\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('push-notifications')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:push-notification-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:push-notification-details|push-notification-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:push-notification-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:push-notification-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:push-notification-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:push-notification-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:push-notification-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:push-notification-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:push-notification-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:push-notification-delete');
    });
});