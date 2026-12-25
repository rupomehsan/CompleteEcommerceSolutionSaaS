<?php

use Modules\Management\CrmManagement\CustomerNextContactDate\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('customer-next-contact-dates')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:customer-next-contact-date-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:customer-next-contact-date-details|customer-next-contact-date-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:customer-next-contact-date-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:customer-next-contact-date-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:customer-next-contact-date-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:customer-next-contact-date-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:customer-next-contact-date-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:customer-next-contact-date-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:customer-next-contact-date-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:customer-next-contact-date-delete');
    });
});