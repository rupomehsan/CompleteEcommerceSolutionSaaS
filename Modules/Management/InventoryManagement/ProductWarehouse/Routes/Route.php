<?php

use Modules\Management\InventoryManagement\ProductWarehouse\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('product-warehouses')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:product-warehouse-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:product-warehouse-details|product-warehouse-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:product-warehouse-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:product-warehouse-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:product-warehouse-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:product-warehouse-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:product-warehouse-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:product-warehouse-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:product-warehouse-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:product-warehouse-delete');
    });
});