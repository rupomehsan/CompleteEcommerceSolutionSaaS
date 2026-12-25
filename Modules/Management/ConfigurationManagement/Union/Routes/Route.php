<?php

use Modules\Management\ConfigurationManagement\Union\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('unions')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:union-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:union-details|union-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:union-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:union-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:union-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:union-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:union-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:union-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:union-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:union-delete');
    });
});