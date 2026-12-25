<?php

use Modules\Management\ProductManagement\ProductWarranty\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('product-warranties')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:product-warranty-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:product-warranty-details|product-warranty-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:product-warranty-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:product-warranty-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:product-warranty-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:product-warranty-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:product-warranty-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:product-warranty-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:product-warranty-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:product-warranty-delete');
    });
});