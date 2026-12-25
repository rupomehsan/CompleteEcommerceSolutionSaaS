<?php

use Modules\Management\AccountManagement\MoneyTransfer\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('money-transfers')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:money-transfer-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:money-transfer-details|money-transfer-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:money-transfer-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:money-transfer-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:money-transfer-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:money-transfer-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:money-transfer-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:money-transfer-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:money-transfer-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:money-transfer-delete');
    });
});