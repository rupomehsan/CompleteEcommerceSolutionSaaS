<?php

use Modules\Management\CMSManagement\AtAGlanceStat\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('at-a-glance-stats')->group(function () {
        Route::get('', [Controller::class, 'index']);
    });

    Route::prefix('at-a-glance-stats')->middleware('auth:api')->group(function () {
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:at-a-glance-stat-details|at-a-glance-stat-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:at-a-glance-stat-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:at-a-glance-stat-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:at-a-glance-stat-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:at-a-glance-stat-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:at-a-glance-stat-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:at-a-glance-stat-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:at-a-glance-stat-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:at-a-glance-stat-delete');
    });
});
