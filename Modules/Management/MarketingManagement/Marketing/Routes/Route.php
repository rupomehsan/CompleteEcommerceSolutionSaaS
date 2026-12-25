<?php

use Illuminate\Support\Facades\Route;
use Modules\Management\MarketingManagement\Marketing\Controller\Controller;

Route::prefix('v1/marketing')->middleware(['auth:api', 'permission:settings-edit'])->group(function () {
    Route::get('settings', [Controller::class, 'show']);
    Route::post('settings', [Controller::class, 'save']);
    Route::get('report', [Controller::class, 'report']);
    Route::get('leads', [Controller::class, 'leads']);
    Route::post('leads/{id}/delete', [Controller::class, 'deleteLead']);
});
