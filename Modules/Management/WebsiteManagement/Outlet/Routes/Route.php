<?php

use Modules\Management\WebsiteManagement\Outlet\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('outlets')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:outlet-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:outlet-details|outlet-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:outlet-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:outlet-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:outlet-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:outlet-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:outlet-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:outlet-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:outlet-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:outlet-delete');
    });
});