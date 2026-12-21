<?php

use Modules\Controllers\Frontend\PublicOrderController;
use Modules\Controllers\Frontend\HomePageCmsController;
use Modules\Management\FAQManagement\FAQ\Controller\Controller as FaqController;
use Modules\Management\SettingManagement\WebsiteSettings\Controller\Controller as WebsiteSettingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Ecommerce Routes (no auth required, always inside a shop)
|--------------------------------------------------------------------------
*/

Route::prefix('v1/public')->group(function () {
    Route::post('place-order',     [PublicOrderController::class, 'placeOrder'])->middleware('throttle:place-order');
    Route::post('apply-promo',     [PublicOrderController::class, 'applyPromo']);
    Route::get('delivery-areas',   [PublicOrderController::class, 'deliveryAreas']);
    Route::get('faqs',             [FaqController::class, 'index']);
    Route::get('homepage-cms',     [HomePageCmsController::class, 'index']);
    Route::get('website-settings', [WebsiteSettingsController::class, 'index']);
});
