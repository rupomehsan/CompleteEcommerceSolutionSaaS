<?php

use Modules\Management\OrderManagement\OrderReturn\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('order-returns')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:order-return-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:order-return-details|order-return-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:order-return-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:order-return-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:order-return-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:order-return-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:order-return-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:order-return-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:order-return-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:order-return-delete');
    });
});