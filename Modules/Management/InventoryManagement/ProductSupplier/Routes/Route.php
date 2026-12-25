<?php

use Modules\Management\InventoryManagement\ProductSupplier\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('product-suppliers')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:product-supplier-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:product-supplier-details|product-supplier-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:product-supplier-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:product-supplier-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:product-supplier-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:product-supplier-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:product-supplier-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:product-supplier-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:product-supplier-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:product-supplier-delete');
    });
});