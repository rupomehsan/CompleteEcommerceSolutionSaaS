<?php

use Modules\Management\ConfigurationManagement\District\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('districts')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:district-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:district-details|district-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:district-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:district-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:district-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:district-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:district-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:district-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:district-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:district-delete');
    });
});