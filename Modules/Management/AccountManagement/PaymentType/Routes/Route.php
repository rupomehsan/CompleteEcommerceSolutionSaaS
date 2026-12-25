<?php

use Modules\Management\AccountManagement\PaymentType\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('payment-types')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:payment-type-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:payment-type-details|payment-type-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:payment-type-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:payment-type-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:payment-type-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:payment-type-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:payment-type-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:payment-type-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:payment-type-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:payment-type-delete');
    });
});