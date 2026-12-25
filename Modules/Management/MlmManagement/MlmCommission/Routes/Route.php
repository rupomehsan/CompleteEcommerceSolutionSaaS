<?php

use Modules\Management\MlmManagement\MlmCommission\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('mlm-commissions')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:mlm-commission-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:mlm-commission-details|mlm-commission-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:mlm-commission-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:mlm-commission-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:mlm-commission-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:mlm-commission-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:mlm-commission-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:mlm-commission-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:mlm-commission-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:mlm-commission-delete');
    });
});