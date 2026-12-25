<?php

use Modules\Management\AccountManagement\AccountType\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('account-types')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:account-type-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:account-type-details|account-type-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:account-type-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:account-type-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:account-type-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:account-type-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:account-type-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:account-type-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:account-type-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:account-type-delete');
    });
});