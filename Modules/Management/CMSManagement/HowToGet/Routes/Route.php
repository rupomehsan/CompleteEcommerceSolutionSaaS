<?php

use Modules\Management\CMSManagement\HowToGet\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('how-to-gets')->group(function () {
        Route::get('', [Controller::class, 'index']);
    });

    Route::prefix('how-to-gets')->middleware('auth:api')->group(function () {
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:how-to-get-details|how-to-get-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:how-to-get-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:how-to-get-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:how-to-get-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:how-to-get-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:how-to-get-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:how-to-get-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:how-to-get-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:how-to-get-delete');
    });
});
