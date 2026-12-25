<?php

use Modules\Management\ProductManagement\Unit\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('units')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:unit-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:unit-details|unit-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:unit-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:unit-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:unit-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:unit-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:unit-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:unit-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:unit-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:unit-delete');
    });
});