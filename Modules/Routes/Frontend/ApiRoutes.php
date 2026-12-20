<?php

use Modules\Management\SettingManagement\WebsiteSettings\Controller\Controller as WebsiteSettingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Ecommerce Routes (no auth required, always inside a shop)
|--------------------------------------------------------------------------
| place-order, apply-promo, delivery-areas and faqs come with the shop
| modules (task-list 3.1, PublicOrderController + FAQManagement).
*/

Route::prefix('v1/public')->group(function () {
    Route::get('website-settings', [WebsiteSettingsController::class, 'index']);
});
