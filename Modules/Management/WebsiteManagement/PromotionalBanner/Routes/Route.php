<?php

use Modules\Management\WebsiteManagement\PromotionalBanner\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('promotional-banners')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:promotional-banner-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:promotional-banner-details|promotional-banner-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:promotional-banner-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:promotional-banner-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:promotional-banner-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:promotional-banner-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:promotional-banner-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:promotional-banner-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:promotional-banner-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:promotional-banner-delete');
    });
});