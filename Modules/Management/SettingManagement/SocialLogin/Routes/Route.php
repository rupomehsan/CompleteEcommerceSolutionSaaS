<?php

use Modules\Management\SettingManagement\SocialLogin\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('social-logins')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:social-login-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:social-login-details|social-login-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:social-login-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:social-login-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:social-login-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:social-login-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:social-login-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:social-login-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:social-login-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:social-login-delete');
    });
});