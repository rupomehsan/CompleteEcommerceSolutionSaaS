<?php

use Modules\Management\InventoryManagement\ProductStock\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('product-stocks')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:product-stock-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:product-stock-details|product-stock-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:product-stock-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:product-stock-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:product-stock-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:product-stock-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:product-stock-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:product-stock-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:product-stock-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:product-stock-delete');
    });
});