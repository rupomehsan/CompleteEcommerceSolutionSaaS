<?php

use Modules\Management\ConfigurationManagement\SmsGateway\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('sms-gateways')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:sms-gateway-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:sms-gateway-details|sms-gateway-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:sms-gateway-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:sms-gateway-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:sms-gateway-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:sms-gateway-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:sms-gateway-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:sms-gateway-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:sms-gateway-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:sms-gateway-delete');
    });
});