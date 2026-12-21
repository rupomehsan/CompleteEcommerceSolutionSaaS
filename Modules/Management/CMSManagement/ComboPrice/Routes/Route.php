<?php

use Modules\Management\CMSManagement\ComboPrice\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('combo-prices')->group(function () {
        Route::get('', [Controller::class, 'index']);
    });

    Route::prefix('combo-prices')->middleware('auth:api')->group(function () {
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:combo-price-details|combo-price-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:combo-price-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:combo-price-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:combo-price-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:combo-price-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:combo-price-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:combo-price-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:combo-price-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:combo-price-delete');
    });
});
