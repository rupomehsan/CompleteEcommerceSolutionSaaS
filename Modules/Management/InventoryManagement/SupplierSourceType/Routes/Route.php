<?php

use Modules\Management\InventoryManagement\SupplierSourceType\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('supplier-source-types')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:supplier-source-type-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:supplier-source-type-details|supplier-source-type-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:supplier-source-type-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:supplier-source-type-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:supplier-source-type-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:supplier-source-type-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:supplier-source-type-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:supplier-source-type-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:supplier-source-type-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:supplier-source-type-delete');
    });
});