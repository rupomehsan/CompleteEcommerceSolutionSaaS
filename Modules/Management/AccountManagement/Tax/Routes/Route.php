<?php

use Modules\Management\AccountManagement\Tax\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('taxes')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:tax-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:tax-details|tax-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:tax-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:tax-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:tax-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:tax-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:tax-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:tax-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:tax-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:tax-delete');
    });
});