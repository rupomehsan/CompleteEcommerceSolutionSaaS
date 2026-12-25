<?php

use Modules\Management\ConfigurationManagement\PaymentGateway\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('payment-gateways')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:payment-gateway-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:payment-gateway-details|payment-gateway-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:payment-gateway-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:payment-gateway-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:payment-gateway-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:payment-gateway-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:payment-gateway-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:payment-gateway-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:payment-gateway-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:payment-gateway-delete');
    });
});