<?php

use Modules\Management\WebsiteManagement\AboutPage\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('about-pages')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:about-page-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:about-page-details|about-page-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:about-page-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:about-page-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:about-page-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:about-page-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:about-page-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:about-page-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:about-page-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:about-page-delete');
    });
});