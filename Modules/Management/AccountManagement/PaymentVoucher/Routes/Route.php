<?php

use Modules\Management\AccountManagement\PaymentVoucher\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('payment-vouchers')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:payment-voucher-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:payment-voucher-details|payment-voucher-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:payment-voucher-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:payment-voucher-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:payment-voucher-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:payment-voucher-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:payment-voucher-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:payment-voucher-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:payment-voucher-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:payment-voucher-delete');
    });
});