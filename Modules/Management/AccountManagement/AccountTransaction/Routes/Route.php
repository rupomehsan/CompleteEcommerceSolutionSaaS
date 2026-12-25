<?php

use Modules\Management\AccountManagement\AccountTransaction\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('account-transactions')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:account-transaction-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:account-transaction-details|account-transaction-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:account-transaction-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:account-transaction-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:account-transaction-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:account-transaction-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:account-transaction-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:account-transaction-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:account-transaction-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:account-transaction-delete');
    });
});