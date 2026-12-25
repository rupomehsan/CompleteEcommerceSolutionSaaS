<?php

use Modules\Management\ConfigurationManagement\DeviceCondition\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('device-conditions')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:device-condition-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:device-condition-details|device-condition-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:device-condition-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:device-condition-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:device-condition-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:device-condition-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:device-condition-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:device-condition-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:device-condition-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:device-condition-delete');
    });
});