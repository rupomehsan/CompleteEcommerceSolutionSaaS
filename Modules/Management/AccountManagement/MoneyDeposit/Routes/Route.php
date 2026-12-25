<?php

use Modules\Management\AccountManagement\MoneyDeposit\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('money-deposits')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:money-deposit-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:money-deposit-details|money-deposit-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:money-deposit-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:money-deposit-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:money-deposit-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:money-deposit-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:money-deposit-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:money-deposit-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:money-deposit-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:money-deposit-delete');
    });
});