<?php

use Modules\Management\OrderManagement\OrderExchange\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('order-exchanges')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:order-exchange-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:order-exchange-details|order-exchange-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:order-exchange-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:order-exchange-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:order-exchange-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:order-exchange-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:order-exchange-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:order-exchange-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:order-exchange-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:order-exchange-delete');
    });
});