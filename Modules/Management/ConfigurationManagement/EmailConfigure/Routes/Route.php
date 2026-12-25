<?php

use Modules\Management\ConfigurationManagement\EmailConfigure\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('email-configures')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:email-configure-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:email-configure-details|email-configure-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:email-configure-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:email-configure-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:email-configure-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:email-configure-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:email-configure-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:email-configure-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:email-configure-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:email-configure-delete');
    });
});