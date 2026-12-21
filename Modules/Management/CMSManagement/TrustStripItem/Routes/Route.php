<?php

use Modules\Management\CMSManagement\TrustStripItem\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('trust-strip-items')->group(function () {
        Route::get('', [Controller::class, 'index']);
    });

    Route::prefix('trust-strip-items')->middleware('auth:api')->group(function () {
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:trust-strip-item-details|trust-strip-item-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:trust-strip-item-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:trust-strip-item-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:trust-strip-item-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:trust-strip-item-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:trust-strip-item-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:trust-strip-item-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:trust-strip-item-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:trust-strip-item-delete');
    });
});
