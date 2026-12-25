<?php

use Modules\Management\AccountManagement\AccountsConfiguration\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('accounts-configurations')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:accounts-configuration-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:accounts-configuration-details|accounts-configuration-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:accounts-configuration-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:accounts-configuration-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:accounts-configuration-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:accounts-configuration-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:accounts-configuration-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:accounts-configuration-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:accounts-configuration-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:accounts-configuration-delete');
    });
});