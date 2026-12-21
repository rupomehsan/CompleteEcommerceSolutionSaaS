<?php

use Modules\Management\CMSManagement\PriceHighlight\Controller\Controller;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('price-highlights')->group(function () {
        Route::get('', [Controller::class, 'index']);
    });

    Route::prefix('price-highlights')->middleware('auth:api')->group(function () {
        Route::get('{slug}', [Controller::class,'show'])->middleware('permission:price-highlight-details|price-highlight-edit');
        Route::post('store', [Controller::class,'store'])->middleware('permission:price-highlight-create');
        Route::post('update/{slug}', [Controller::class,'update'])->middleware('permission:price-highlight-edit');
        Route::post('update-status', [Controller::class,'updateStatus'])->middleware('permission:price-highlight-edit');
        Route::post('soft-delete', [Controller::class,'softDelete'])->middleware('permission:price-highlight-delete');
        Route::post('destroy/{slug}', [Controller::class,'destroy'])->middleware('permission:price-highlight-delete');
        Route::post('restore', [Controller::class,'restore'])->middleware('permission:price-highlight-delete');
        Route::post('import', [Controller::class,'import'])->middleware('permission:price-highlight-import');
        Route::post('bulk-action', [Controller::class, 'bulkAction'])->middleware('permission:price-highlight-delete');
    });
});
