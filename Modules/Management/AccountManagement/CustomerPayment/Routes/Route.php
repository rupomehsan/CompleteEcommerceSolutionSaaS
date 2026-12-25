<?php

use Modules\Management\AccountManagement\CustomerPayment\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('customer-payments')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:customer-payment-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:customer-payment-details|customer-payment-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:customer-payment-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:customer-payment-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:customer-payment-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:customer-payment-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:customer-payment-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:customer-payment-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:customer-payment-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:customer-payment-delete');
    });
});