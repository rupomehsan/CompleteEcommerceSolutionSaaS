<?php

use Modules\Management\MarketingManagement\SmsHistory\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('sms-histories')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:sms-history-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:sms-history-details|sms-history-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:sms-history-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:sms-history-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:sms-history-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:sms-history-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:sms-history-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:sms-history-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:sms-history-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:sms-history-delete');
    });
});