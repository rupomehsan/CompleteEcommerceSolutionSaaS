<?php

use Modules\Management\WebsiteManagement\CustomPage\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('custom-pages')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:custom-page-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:custom-page-details|custom-page-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:custom-page-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:custom-page-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:custom-page-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:custom-page-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:custom-page-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:custom-page-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:custom-page-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:custom-page-delete');
    });
});