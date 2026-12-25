<?php

use Modules\Management\SettingManagement\GoogleRecaptcha\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('google-recaptchas')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:google-recaptcha-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:google-recaptcha-details|google-recaptcha-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:google-recaptcha-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:google-recaptcha-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:google-recaptcha-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:google-recaptcha-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:google-recaptcha-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:google-recaptcha-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:google-recaptcha-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:google-recaptcha-delete');
    });
});