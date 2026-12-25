<?php

use Modules\Management\MlmManagement\MlmWithdrawalRequest\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('mlm-withdrawal-requests')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:mlm-withdrawal-request-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:mlm-withdrawal-request-details|mlm-withdrawal-request-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:mlm-withdrawal-request-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:mlm-withdrawal-request-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:mlm-withdrawal-request-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:mlm-withdrawal-request-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:mlm-withdrawal-request-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:mlm-withdrawal-request-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:mlm-withdrawal-request-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:mlm-withdrawal-request-delete');
    });
});