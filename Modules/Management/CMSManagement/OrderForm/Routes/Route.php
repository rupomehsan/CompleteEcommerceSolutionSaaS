<?php

use Modules\Management\CMSManagement\OrderForm\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('order-forms')->group(function () {
        Route::get('', [Controller::class, 'index']);
    });

    Route::prefix('order-forms')->middleware('auth:api')->group(function () {
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:order-form-details|order-form-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:order-form-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:order-form-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:order-form-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:order-form-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:order-form-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:order-form-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:order-form-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:order-form-delete');
    });
});