<?php

use Modules\Management\InventoryManagement\ProductPurchaseQuotation\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('product-purchase-quotations')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:product-purchase-quotation-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:product-purchase-quotation-details|product-purchase-quotation-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:product-purchase-quotation-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:product-purchase-quotation-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:product-purchase-quotation-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:product-purchase-quotation-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:product-purchase-quotation-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:product-purchase-quotation-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:product-purchase-quotation-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:product-purchase-quotation-delete');
    });
});