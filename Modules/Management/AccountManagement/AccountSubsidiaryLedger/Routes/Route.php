<?php

use Modules\Management\AccountManagement\AccountSubsidiaryLedger\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('account-subsidiary-ledgers')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:account-subsidiary-ledger-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:account-subsidiary-ledger-details|account-subsidiary-ledger-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:account-subsidiary-ledger-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:account-subsidiary-ledger-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:account-subsidiary-ledger-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:account-subsidiary-ledger-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:account-subsidiary-ledger-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:account-subsidiary-ledger-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:account-subsidiary-ledger-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:account-subsidiary-ledger-delete');
    });
});