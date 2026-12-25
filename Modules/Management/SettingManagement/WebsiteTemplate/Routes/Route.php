<?php

use Illuminate\Support\Facades\Route;
use Modules\Management\SettingManagement\WebsiteTemplate\Controller\Controller;

Route::prefix('v1/website-templates')->middleware(['auth:api', 'permission:settings-edit'])->group(function () {
    Route::get('', [Controller::class, 'index']);
    Route::post('activate', [Controller::class, 'activate']);
});
