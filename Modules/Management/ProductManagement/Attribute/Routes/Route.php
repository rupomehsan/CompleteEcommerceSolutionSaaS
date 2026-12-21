<?php

use Modules\Management\ProductManagement\Attribute\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('attributes')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:attribute-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:attribute-details|attribute-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:attribute-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:attribute-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:attribute-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:attribute-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:attribute-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:attribute-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:attribute-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:attribute-delete');
    });
});