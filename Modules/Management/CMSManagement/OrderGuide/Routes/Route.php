<?php

use Modules\Management\CMSManagement\OrderGuide\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('order-guides')->group(function () {
        Route::get('', [Controller::class, 'index']);
    });

    Route::prefix('order-guides')->middleware('auth:api')->group(function () {
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:order-guide-details|order-guide-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:order-guide-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:order-guide-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:order-guide-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:order-guide-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:order-guide-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:order-guide-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:order-guide-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:order-guide-delete');
    });
});