<?php

use Modules\Management\CrmManagement\ContactRequest\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('contact-requests')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:contact-request-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:contact-request-details|contact-request-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:contact-request-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:contact-request-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:contact-request-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:contact-request-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:contact-request-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:contact-request-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:contact-request-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:contact-request-delete');
    });
});