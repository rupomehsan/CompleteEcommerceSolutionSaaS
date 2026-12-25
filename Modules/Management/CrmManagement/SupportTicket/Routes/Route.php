<?php

use Modules\Management\CrmManagement\SupportTicket\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('support-tickets')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:support-ticket-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:support-ticket-details|support-ticket-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:support-ticket-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:support-ticket-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:support-ticket-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:support-ticket-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:support-ticket-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:support-ticket-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:support-ticket-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:support-ticket-delete');
    });
});