<?php

use Modules\Management\CMSManagement\FaqHeader\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('faq-headers')->group(function () {
        Route::get('', [Controller::class, 'index']);
    });

    Route::prefix('faq-headers')->middleware('auth:api')->group(function () {
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:faq-header-details|faq-header-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:faq-header-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:faq-header-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:faq-header-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:faq-header-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:faq-header-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:faq-header-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:faq-header-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:faq-header-delete');
    });
});