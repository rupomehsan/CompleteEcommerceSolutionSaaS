<?php

use Modules\Management\SettingManagement\WebsiteSettings\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Public: the storefront reads the shop's settings
    Route::prefix('website-settings')->group(function () {
        Route::get('', [Controller::class,'index']);
        Route::get('{slug}', [Controller::class,'show']);
    });

    // Admin only (these used to be open to anyone)
    Route::prefix('website-settings')->middleware(['auth:api', 'permission:settings-edit'])->group(function () {
        Route::post('store', [Controller::class,'store']);
        Route::post('update/{slug}', [Controller::class,'update']);
        Route::post('soft-delete', [Controller::class,'softDelete']);
        Route::post('destroy/{slug}', [Controller::class,'destroy']);
        Route::post('restore', [Controller::class,'restore']);
        Route::post('import', [Controller::class,'import']);
        Route::post('bulk-action', [Controller::class, 'bulkAction']);
    });
});