<?php

use Modules\Management\ConfigurationManagement\ConfigSetup\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('config-setups')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:config-setup-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:config-setup-details|config-setup-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:config-setup-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:config-setup-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:config-setup-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:config-setup-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:config-setup-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:config-setup-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:config-setup-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:config-setup-delete');
    });
});