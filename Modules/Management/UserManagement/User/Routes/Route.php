<?php

use Modules\Management\UserManagement\User\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Permission checks added (they were missing: any logged-in staff could create
    // or edit users, including giving themselves the Owner role).
    Route::prefix('users')->middleware(['auth:api','log.activity'])->group(function () {
        Route::get('', [Controller::class, 'index'])->middleware('permission:user-view');
        Route::get('{slug}', [Controller::class, 'show'])->middleware('permission:user-details|user-edit');
        Route::post('store', [Controller::class, 'store'])->middleware('permission:user-create');
        Route::post('update/{slug}', [Controller::class, 'update'])->middleware('permission:user-edit');
        Route::post('soft-delete', [Controller::class, 'softDelete'])->middleware('permission:user-delete');
        Route::post('destroy/{slug}', [Controller::class, 'destroy'])->middleware('permission:user-delete');
        Route::post('restore', [Controller::class, 'restore'])->middleware('permission:user-delete');
        Route::post('import', [Controller::class, 'import'])->middleware('permission:user-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:user-delete');
    // Move image-delete under users prefix to avoid route collision with other modules
    Route::post('{dbName}/image-delete/{slug}', [Controller::class, 'imageDelete']);
    });
    //
    Route::middleware('auth:api')->group(function () {
        Route::post('user-profile-update', [Controller::class, 'UserProfileUpdate']);
        Route::post('user-change-password', [Controller::class, 'UserChangePassword']);
    });
});
