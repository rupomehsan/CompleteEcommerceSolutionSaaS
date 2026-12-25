<?php

use Modules\Management\MarketingManagement\EmailTemplate\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('email-templates')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:email-template-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:email-template-details|email-template-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:email-template-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:email-template-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:email-template-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:email-template-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:email-template-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:email-template-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:email-template-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:email-template-delete');
    });
});