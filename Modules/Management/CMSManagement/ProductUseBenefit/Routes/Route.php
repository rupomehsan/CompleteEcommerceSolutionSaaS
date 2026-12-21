<?php

use Modules\Management\CMSManagement\ProductUseBenefit\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('product-use-benefits')->group(function () {
        Route::get('', [Controller::class, 'index']);
    });

    Route::prefix('product-use-benefits')->middleware('auth:api')->group(function () {
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:product-use-benefit-details|product-use-benefit-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:product-use-benefit-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:product-use-benefit-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:product-use-benefit-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:product-use-benefit-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:product-use-benefit-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:product-use-benefit-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:product-use-benefit-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:product-use-benefit-delete');
    });
});
