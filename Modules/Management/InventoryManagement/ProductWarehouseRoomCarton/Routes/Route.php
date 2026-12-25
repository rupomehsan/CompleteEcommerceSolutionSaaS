<?php

use Modules\Management\InventoryManagement\ProductWarehouseRoomCarton\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('product-warehouse-room-cartons')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:product-warehouse-room-carton-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:product-warehouse-room-carton-details|product-warehouse-room-carton-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:product-warehouse-room-carton-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:product-warehouse-room-carton-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:product-warehouse-room-carton-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:product-warehouse-room-carton-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:product-warehouse-room-carton-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:product-warehouse-room-carton-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:product-warehouse-room-carton-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:product-warehouse-room-carton-delete');
    });
});