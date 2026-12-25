<?php

use Modules\Management\AccountManagement\PurchasePayment\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('purchase-payments')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:purchase-payment-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:purchase-payment-details|purchase-payment-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:purchase-payment-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:purchase-payment-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:purchase-payment-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:purchase-payment-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:purchase-payment-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:purchase-payment-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:purchase-payment-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:purchase-payment-delete');
    });
});