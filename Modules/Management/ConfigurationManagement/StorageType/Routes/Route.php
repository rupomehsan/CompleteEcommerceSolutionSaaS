<?php

use Modules\Management\ConfigurationManagement\StorageType\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('storage-types')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:storage-type-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:storage-type-details|storage-type-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:storage-type-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:storage-type-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:storage-type-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:storage-type-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:storage-type-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:storage-type-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:storage-type-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:storage-type-delete');
    });
});