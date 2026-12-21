<?php

use Modules\Management\CMSManagement\VideoBottomText\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('video-bottom-texts')->group(function () {
        Route::get('', [Controller::class, 'index']);
    });

    Route::prefix('video-bottom-texts')->middleware('auth:api')->group(function () {
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:video-bottom-text-details|video-bottom-text-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:video-bottom-text-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:video-bottom-text-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:video-bottom-text-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:video-bottom-text-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:video-bottom-text-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:video-bottom-text-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:video-bottom-text-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:video-bottom-text-delete');
    });
});
