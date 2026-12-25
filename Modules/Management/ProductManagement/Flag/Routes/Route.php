<?php

use Modules\Management\ProductManagement\Flag\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('flags')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:flag-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:flag-details|flag-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:flag-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:flag-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:flag-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:flag-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:flag-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:flag-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:flag-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:flag-delete');
    });
});