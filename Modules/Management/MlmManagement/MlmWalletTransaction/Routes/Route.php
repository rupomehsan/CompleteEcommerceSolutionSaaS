<?php

use Modules\Management\MlmManagement\MlmWalletTransaction\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('mlm-wallet-transactions')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:mlm-wallet-transaction-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:mlm-wallet-transaction-details|mlm-wallet-transaction-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:mlm-wallet-transaction-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:mlm-wallet-transaction-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:mlm-wallet-transaction-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:mlm-wallet-transaction-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:mlm-wallet-transaction-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:mlm-wallet-transaction-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:mlm-wallet-transaction-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:mlm-wallet-transaction-delete');
    });
});