<?php

use Modules\Management\WebsiteManagement\TermsAndPolicy\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('terms-and-policies')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:terms-and-policy-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:terms-and-policy-details|terms-and-policy-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:terms-and-policy-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:terms-and-policy-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:terms-and-policy-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:terms-and-policy-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:terms-and-policy-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:terms-and-policy-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:terms-and-policy-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:terms-and-policy-delete');
    });
});