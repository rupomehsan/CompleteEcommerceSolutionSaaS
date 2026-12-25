<?php

use Modules\Management\AccountManagement\AccountGroup\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('account-groups')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:account-group-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:account-group-details|account-group-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:account-group-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:account-group-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:account-group-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:account-group-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:account-group-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:account-group-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:account-group-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:account-group-delete');
    });
});