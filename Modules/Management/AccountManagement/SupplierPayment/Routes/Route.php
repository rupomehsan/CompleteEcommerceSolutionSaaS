<?php

use Modules\Management\AccountManagement\SupplierPayment\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('supplier-payments')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:supplier-payment-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:supplier-payment-details|supplier-payment-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:supplier-payment-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:supplier-payment-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:supplier-payment-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:supplier-payment-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:supplier-payment-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:supplier-payment-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:supplier-payment-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:supplier-payment-delete');
    });
});