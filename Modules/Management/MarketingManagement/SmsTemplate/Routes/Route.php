<?php

use Modules\Management\MarketingManagement\SmsTemplate\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('sms-templates')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:sms-template-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:sms-template-details|sms-template-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:sms-template-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:sms-template-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:sms-template-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:sms-template-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:sms-template-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:sms-template-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:sms-template-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:sms-template-delete');
    });
});