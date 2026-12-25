<?php

use Modules\Management\ConfigurationManagement\Country\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('countries')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:country-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:country-details|country-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:country-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:country-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:country-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:country-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:country-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:country-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:country-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:country-delete');
    });
});