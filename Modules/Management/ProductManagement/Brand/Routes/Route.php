<?php

use Modules\Management\ProductManagement\Brand\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('brands')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:brand-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:brand-details|brand-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:brand-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:brand-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:brand-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:brand-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:brand-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:brand-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:brand-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:brand-delete');
    });
});