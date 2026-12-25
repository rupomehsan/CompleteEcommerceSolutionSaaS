<?php

use Modules\Management\CrmManagement\SubscribedUser\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('subscribed-users')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:subscribed-user-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:subscribed-user-details|subscribed-user-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:subscribed-user-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:subscribed-user-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:subscribed-user-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:subscribed-user-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:subscribed-user-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:subscribed-user-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:subscribed-user-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:subscribed-user-delete');
    });
});