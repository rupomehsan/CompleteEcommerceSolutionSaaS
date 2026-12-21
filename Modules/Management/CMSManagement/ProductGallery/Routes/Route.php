<?php

use Modules\Management\CMSManagement\ProductGallery\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('product-galleries')->group(function () {
        Route::get('', [Controller::class, 'index']);
    });

    Route::prefix('product-galleries')->middleware('auth:api')->group(function () {
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:product-gallery-details|product-gallery-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:product-gallery-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:product-gallery-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:product-gallery-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:product-gallery-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:product-gallery-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:product-gallery-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:product-gallery-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:product-gallery-delete');
    });
});
