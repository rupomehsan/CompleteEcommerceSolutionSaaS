<?php

use Modules\Management\ConfigurationManagement\Upazila\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('upazilas')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:upazila-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:upazila-details|upazila-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:upazila-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:upazila-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:upazila-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:upazila-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:upazila-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:upazila-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:upazila-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:upazila-delete');
    });
});