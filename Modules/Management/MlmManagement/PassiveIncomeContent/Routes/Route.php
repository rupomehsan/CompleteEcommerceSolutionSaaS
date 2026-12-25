<?php

use Modules\Management\MlmManagement\PassiveIncomeContent\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('passive-income-contents')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:passive-income-content-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:passive-income-content-details|passive-income-content-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:passive-income-content-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:passive-income-content-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:passive-income-content-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:passive-income-content-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:passive-income-content-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:passive-income-content-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:passive-income-content-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:passive-income-content-delete');
    });
});