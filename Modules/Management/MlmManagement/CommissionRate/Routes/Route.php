<?php

use Modules\Management\MlmManagement\CommissionRate\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('commission-rates')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:commission-rate-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:commission-rate-details|commission-rate-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:commission-rate-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:commission-rate-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:commission-rate-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:commission-rate-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:commission-rate-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:commission-rate-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:commission-rate-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:commission-rate-delete');
    });
});