<?php

use Modules\Management\CMSManagement\ProductDetail\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('product-details')->group(function () {
        Route::get('', [Controller::class, 'index']);
    });

    Route::prefix('product-details')->middleware('auth:api')->group(function () {
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:product-detail-details|product-detail-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:product-detail-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:product-detail-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:product-detail-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:product-detail-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:product-detail-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:product-detail-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:product-detail-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:product-detail-delete');
    });
});
