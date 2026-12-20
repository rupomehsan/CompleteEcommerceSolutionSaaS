<?php

use Illuminate\Support\Facades\Route;
use Modules\Management\SaaSManagement\Signup\Controller\Controller;

/*
|--------------------------------------------------------------------------
| SaaS signup API — central domain only (404 on shop domains)
|--------------------------------------------------------------------------
*/

Route::prefix('saas')->middleware('central')->group(function () {
    Route::get('plans', [Controller::class, 'plans']);
    Route::get('check-slug', [Controller::class, 'checkSlug'])->middleware('throttle:saas-check-slug');
    Route::post('signup/send-otp', [Controller::class, 'sendOtp'])->middleware('throttle:saas-send-otp');
    Route::post('signup', [Controller::class, 'register'])->middleware('throttle:saas-signup');
});
