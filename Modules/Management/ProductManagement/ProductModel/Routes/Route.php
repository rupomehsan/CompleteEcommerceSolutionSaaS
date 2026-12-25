<?php

use Modules\Management\ProductManagement\ProductModel\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('product-models')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:product-model-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:product-model-details|product-model-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:product-model-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:product-model-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:product-model-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:product-model-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:product-model-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:product-model-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:product-model-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:product-model-delete');
    });
});