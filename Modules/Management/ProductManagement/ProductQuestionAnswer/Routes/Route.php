<?php

use Modules\Management\ProductManagement\ProductQuestionAnswer\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('product-question-answers')->middleware('auth:api')->group(function () {
        Route::get('', [Controller::class,'index'])->middleware('permission:product-question-answer-view');
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:product-question-answer-details|product-question-answer-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:product-question-answer-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:product-question-answer-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:product-question-answer-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:product-question-answer-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:product-question-answer-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:product-question-answer-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:product-question-answer-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:product-question-answer-delete');
    });
});