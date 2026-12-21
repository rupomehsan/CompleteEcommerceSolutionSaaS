<?php

use Modules\Management\CMSManagement\WhyFromUs\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('why-from-uses')->group(function () {
        Route::get('', [Controller::class, 'index']);
    });

    Route::prefix('why-from-uses')->middleware('auth:api')->group(function () {
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:why-from-us-details|why-from-us-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:why-from-us-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:why-from-us-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:why-from-us-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:why-from-us-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:why-from-us-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:why-from-us-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:why-from-us-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:why-from-us-delete');
    });
});
