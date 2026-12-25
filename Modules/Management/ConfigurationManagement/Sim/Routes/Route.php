<?php

use Modules\Management\ConfigurationManagement\Sim\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('sims')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:sim-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:sim-details|sim-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:sim-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:sim-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:sim-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:sim-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:sim-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:sim-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:sim-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:sim-delete');
    });
});