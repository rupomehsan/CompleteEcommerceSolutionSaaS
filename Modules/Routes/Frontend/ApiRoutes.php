<?php

use Modules\Controllers\Frontend\PublicOrderController;
use Modules\Controllers\Frontend\HomePageCmsController;
use Modules\Controllers\Frontend\PublicReviewController;
use Modules\Management\FAQManagement\FAQ\Controller\Controller as FaqController;
use Modules\Management\SettingManagement\WebsiteSettings\Controller\Controller as WebsiteSettingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Ecommerce Routes (no auth required, always inside a shop)
|--------------------------------------------------------------------------
*/

Route::prefix('v1/public')->middleware('locale')->group(function () {
    Route::post('place-order',     [PublicOrderController::class, 'placeOrder'])->middleware('throttle:place-order');
    Route::post('products/{slug}/reviews', [PublicReviewController::class, 'store'])->middleware(['storefront:business', 'throttle:place-order']);
    Route::post('apply-promo',     [PublicOrderController::class, 'applyPromo']);
    Route::get('delivery-areas',   [PublicOrderController::class, 'deliveryAreas'])->middleware('public.cache:60');
    Route::get('faqs',             [FaqController::class, 'index'])->middleware('public.cache:60');
    Route::get('homepage-cms',     [HomePageCmsController::class, 'index'])->middleware('public.cache:60');
    Route::get('website-settings', [WebsiteSettingsController::class, 'index'])->middleware('public.cache:60');
    Route::get('marketing-config', [\Modules\Management\MarketingManagement\Marketing\Controller\Controller::class, 'publicConfig'])->middleware('public.cache:60');
    Route::post('lead',            [\Modules\Management\MarketingManagement\Marketing\Controller\Controller::class, 'storeLead'])->middleware('throttle:place-order');
    Route::get('catalog-feed',     [\Modules\Management\MarketingManagement\Marketing\Controller\Controller::class, 'feed']);
});
