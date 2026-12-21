<?php

/*
|--------------------------------------------------------------------------
| Auth Management Module
|--------------------------------------------------------------------------
*/
include base_path("Modules/Management/Auth/Routes/Route.php");

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/
include base_path("Modules/Management/Dashboard/Routes/Route.php");

/*
|--------------------------------------------------------------------------
| Setting Management Module
|--------------------------------------------------------------------------
*/
include base_path("Modules/Management/SettingManagement/WebsiteSettings/Routes/Route.php");

/*
|--------------------------------------------------------------------------
| User Management Module
|--------------------------------------------------------------------------
*/
include base_path("Modules/Management/UserManagement/User/Routes/Route.php");
include base_path("Modules/Management/UserManagement/Role/Routes/Route.php");

/*
|--------------------------------------------------------------------------
| Shop modules (every package)
|--------------------------------------------------------------------------
*/
include base_path("Modules/Management/ProductManagement/ProductCategory/Routes/Route.php");
include base_path("Modules/Management/ProductManagement/Attribute/Routes/Route.php");
include base_path("Modules/Management/ProductManagement/Product/Routes/Route.php");
include base_path("Modules/Management/OrderManagement/Order/Routes/Route.php");
include base_path("Modules/Management/CustomerManagement/Customer/Routes/Route.php");
include base_path("Modules/Management/DeliveryManagement/DeliveryArea/Routes/Route.php");
include base_path("Modules/Management/PromoCodeManagement/PromoCode/Routes/Route.php");
include base_path("Modules/Management/ReviewManagement/Review/Routes/Route.php");
include base_path("Modules/Management/FAQManagement/FAQ/Routes/Route.php");
include base_path("Modules/Management/CMSManagement/HeroSection/Routes/Route.php");
include base_path("Modules/Management/CMSManagement/BenefitCard/Routes/Route.php");
include base_path("Modules/Management/CMSManagement/HowItWorksStep/Routes/Route.php");
include base_path("Modules/Management/CMSManagement/Testimonial/Routes/Route.php");
include base_path("Modules/Management/CMSManagement/Banner/Routes/Route.php");

/*
|--------------------------------------------------------------------------
| Landing-page sections (Basic package)
|--------------------------------------------------------------------------
*/
include base_path("Modules/Management/CMSManagement/AtAGlanceStat/Routes/Route.php");
include base_path("Modules/Management/CMSManagement/ComboPrice/Routes/Route.php");
include base_path("Modules/Management/CMSManagement/FaqHeader/Routes/Route.php");
include base_path("Modules/Management/CMSManagement/HowToGet/Routes/Route.php");
include base_path("Modules/Management/CMSManagement/OrderForm/Routes/Route.php");
include base_path("Modules/Management/CMSManagement/OrderGuide/Routes/Route.php");
include base_path("Modules/Management/CMSManagement/PriceHighlight/Routes/Route.php");
include base_path("Modules/Management/CMSManagement/ProductDetail/Routes/Route.php");
include base_path("Modules/Management/CMSManagement/ProductGallery/Routes/Route.php");
include base_path("Modules/Management/CMSManagement/ProductUseBenefit/Routes/Route.php");
include base_path("Modules/Management/CMSManagement/TrustStripItem/Routes/Route.php");
include base_path("Modules/Management/CMSManagement/VideoBottomText/Routes/Route.php");
include base_path("Modules/Management/CMSManagement/WhyFromUs/Routes/Route.php");
include base_path("Modules/Management/SettingManagement/ContentManagementSetting/Routes/Route.php");

/*
|--------------------------------------------------------------------------
| Blog (Professional package)
|--------------------------------------------------------------------------
*/
include base_path("Modules/Management/BlogManagement/BlogCategory/Routes/Route.php");

include base_path("Modules/Management/BlogManagement/BlogTag/Routes/Route.php");

include base_path("Modules/Management/BlogManagement/BlogWriter/Routes/Route.php");

include base_path("Modules/Management/BlogManagement/Blog/Routes/Route.php");

/*
|--------------------------------------------------------------------------
| SaaS: platform admin (platform host), signup (central host), shop billing
|--------------------------------------------------------------------------
*/
include base_path("Modules/Management/SaaSManagement/PlatformAdmin/Routes/Route.php");
include base_path("Modules/Management/SaaSManagement/Signup/Routes/Route.php");
include base_path("Modules/Management/SaaSManagement/Tenant/Routes/Route.php");
