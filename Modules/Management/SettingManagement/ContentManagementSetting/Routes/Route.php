<?php

use Modules\Management\SettingManagement\ContentManagementSetting\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('content-management-settings')->group(function () {
        Route::get('', [Controller::class, 'index']);
    });

    Route::prefix('content-management-settings')->middleware('auth:api')->group(function () {
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:content-management-setting-details|content-management-setting-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:content-management-setting-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:content-management-setting-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:content-management-setting-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:content-management-setting-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:content-management-setting-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:content-management-setting-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:content-management-setting-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:content-management-setting-delete');
    });
});
