<?php

use Modules\Management\WebsiteManagement\VideoGallery\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('video-galleries')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:video-gallery-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:video-gallery-details|video-gallery-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:video-gallery-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:video-gallery-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:video-gallery-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:video-gallery-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:video-gallery-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:video-gallery-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:video-gallery-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:video-gallery-delete');
    });
});