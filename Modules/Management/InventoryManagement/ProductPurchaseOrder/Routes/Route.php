<?php

use Modules\Management\InventoryManagement\ProductPurchaseOrder\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('product-purchase-orders')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:product-purchase-order-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:product-purchase-order-details|product-purchase-order-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:product-purchase-order-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:product-purchase-order-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:product-purchase-order-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:product-purchase-order-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:product-purchase-order-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:product-purchase-order-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:product-purchase-order-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:product-purchase-order-delete');
    });
});