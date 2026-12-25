<?php

use Modules\Management\CrmManagement\CustomerCategory\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('customer-categories')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:customer-category-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:customer-category-details|customer-category-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:customer-category-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:customer-category-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:customer-category-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:customer-category-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:customer-category-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:customer-category-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:customer-category-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:customer-category-delete');
    });
});