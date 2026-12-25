<?php

use Modules\Management\CrmManagement\CustomerContactHistory\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('customer-contact-histories')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:customer-contact-history-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:customer-contact-history-details|customer-contact-history-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:customer-contact-history-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:customer-contact-history-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:customer-contact-history-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:customer-contact-history-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:customer-contact-history-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:customer-contact-history-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:customer-contact-history-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:customer-contact-history-delete');
    });
});