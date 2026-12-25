<?php

use Modules\Management\ConfigurationManagement\Division\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('divisions')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:division-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:division-details|division-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:division-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:division-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:division-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:division-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:division-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:division-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:division-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:division-delete');
    });
});