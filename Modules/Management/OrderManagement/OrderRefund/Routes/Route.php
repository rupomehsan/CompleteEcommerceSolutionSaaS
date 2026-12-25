<?php

use Modules\Management\OrderManagement\OrderRefund\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('order-refunds')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:order-refund-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:order-refund-details|order-refund-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:order-refund-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:order-refund-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:order-refund-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:order-refund-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:order-refund-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:order-refund-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:order-refund-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:order-refund-delete');
    });
});