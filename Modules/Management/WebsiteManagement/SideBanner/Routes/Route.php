<?php

use Modules\Management\WebsiteManagement\SideBanner\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('side-banners')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:side-banner-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:side-banner-details|side-banner-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:side-banner-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:side-banner-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:side-banner-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:side-banner-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:side-banner-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:side-banner-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:side-banner-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:side-banner-delete');
    });
});