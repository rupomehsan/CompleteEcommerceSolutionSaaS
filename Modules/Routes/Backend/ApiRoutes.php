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
include base_path("Modules/Management/MarketingManagement/Marketing/Routes/Route.php");
include base_path("Modules/Management/SettingManagement/WebsiteTemplate/Routes/Route.php");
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

include base_path("Modules/Management/ConfigurationManagement/Sim/Routes/Route.php");

include base_path("Modules/Management/ConfigurationManagement/StorageType/Routes/Route.php");

include base_path("Modules/Management/ConfigurationManagement/DeviceCondition/Routes/Route.php");

include base_path("Modules/Management/ConfigurationManagement/Country/Routes/Route.php");

include base_path("Modules/Management/ConfigurationManagement/Division/Routes/Route.php");

include base_path("Modules/Management/ConfigurationManagement/District/Routes/Route.php");

include base_path("Modules/Management/ConfigurationManagement/Upazila/Routes/Route.php");

include base_path("Modules/Management/ConfigurationManagement/Union/Routes/Route.php");

include base_path("Modules/Management/ConfigurationManagement/EmailConfigure/Routes/Route.php");

include base_path("Modules/Management/ConfigurationManagement/SmsGateway/Routes/Route.php");

include base_path("Modules/Management/ConfigurationManagement/PaymentGateway/Routes/Route.php");

include base_path("Modules/Management/ConfigurationManagement/ConfigSetup/Routes/Route.php");

include base_path("Modules/Management/CrmManagement/CustomerCategory/Routes/Route.php");

include base_path("Modules/Management/CrmManagement/CustomerSourceType/Routes/Route.php");

include base_path("Modules/Management/CrmManagement/CustomerContactHistory/Routes/Route.php");

include base_path("Modules/Management/CrmManagement/CustomerNextContactDate/Routes/Route.php");

include base_path("Modules/Management/CrmManagement/ContactRequest/Routes/Route.php");

include base_path("Modules/Management/CrmManagement/SubscribedUser/Routes/Route.php");

include base_path("Modules/Management/CrmManagement/SupportTicket/Routes/Route.php");

include base_path("Modules/Management/WebsiteManagement/Outlet/Routes/Route.php");

include base_path("Modules/Management/WebsiteManagement/PromotionalBanner/Routes/Route.php");

include base_path("Modules/Management/WebsiteManagement/SideBanner/Routes/Route.php");

include base_path("Modules/Management/WebsiteManagement/CustomPage/Routes/Route.php");

include base_path("Modules/Management/WebsiteManagement/VideoGallery/Routes/Route.php");

include base_path("Modules/Management/WebsiteManagement/TermsAndPolicy/Routes/Route.php");

include base_path("Modules/Management/WebsiteManagement/AboutPage/Routes/Route.php");

include base_path("Modules/Management/SettingManagement/GoogleRecaptcha/Routes/Route.php");

include base_path("Modules/Management/SettingManagement/SocialLogin/Routes/Route.php");

include base_path("Modules/Management/ProductManagement/Brand/Routes/Route.php");

include base_path("Modules/Management/ProductManagement/Flag/Routes/Route.php");

include base_path("Modules/Management/ProductManagement/ProductModel/Routes/Route.php");

include base_path("Modules/Management/ProductManagement/Unit/Routes/Route.php");

include base_path("Modules/Management/ProductManagement/ProductWarranty/Routes/Route.php");

include base_path("Modules/Management/ProductManagement/ProductQuestionAnswer/Routes/Route.php");

include base_path("Modules/Management/InventoryManagement/ProductWarehouse/Routes/Route.php");

include base_path("Modules/Management/InventoryManagement/ProductWarehouseRoom/Routes/Route.php");

include base_path("Modules/Management/InventoryManagement/ProductWarehouseRoomCarton/Routes/Route.php");

include base_path("Modules/Management/InventoryManagement/SupplierSourceType/Routes/Route.php");

include base_path("Modules/Management/InventoryManagement/ProductSupplier/Routes/Route.php");

include base_path("Modules/Management/InventoryManagement/ProductPurchaseOtherCharge/Routes/Route.php");

include base_path("Modules/Management/InventoryManagement/ProductPurchaseQuotation/Routes/Route.php");

include base_path("Modules/Management/InventoryManagement/ProductPurchaseOrder/Routes/Route.php");

include base_path("Modules/Management/InventoryManagement/ProductStock/Routes/Route.php");

include base_path("Modules/Management/AccountManagement/AccountsConfiguration/Routes/Route.php");

include base_path("Modules/Management/AccountManagement/AccountType/Routes/Route.php");

include base_path("Modules/Management/AccountManagement/AccountGroup/Routes/Route.php");

include base_path("Modules/Management/AccountManagement/AccountSubsidiaryLedger/Routes/Route.php");

include base_path("Modules/Management/AccountManagement/AccountTransaction/Routes/Route.php");

include base_path("Modules/Management/AccountManagement/PaymentVoucher/Routes/Route.php");

include base_path("Modules/Management/AccountManagement/PaymentType/Routes/Route.php");

include base_path("Modules/Management/AccountManagement/Tax/Routes/Route.php");

include base_path("Modules/Management/AccountManagement/ExpenseCategory/Routes/Route.php");

include base_path("Modules/Management/AccountManagement/Expense/Routes/Route.php");

include base_path("Modules/Management/AccountManagement/MoneyDeposit/Routes/Route.php");

include base_path("Modules/Management/AccountManagement/MoneyTransfer/Routes/Route.php");

include base_path("Modules/Management/AccountManagement/CustomerPayment/Routes/Route.php");

include base_path("Modules/Management/AccountManagement/SupplierPayment/Routes/Route.php");

include base_path("Modules/Management/AccountManagement/PurchasePayment/Routes/Route.php");

include base_path("Modules/Management/MlmManagement/MlmCommissionSetting/Routes/Route.php");

include base_path("Modules/Management/MlmManagement/CommissionRate/Routes/Route.php");

include base_path("Modules/Management/MlmManagement/MlmCommission/Routes/Route.php");

include base_path("Modules/Management/MlmManagement/PassiveIncomeContent/Routes/Route.php");

include base_path("Modules/Management/MlmManagement/MlmWalletTransaction/Routes/Route.php");

include base_path("Modules/Management/MlmManagement/MlmWithdrawalRequest/Routes/Route.php");

include base_path("Modules/Management/MarketingManagement/PushNotification/Routes/Route.php");

include base_path("Modules/Management/MarketingManagement/SmsTemplate/Routes/Route.php");

include base_path("Modules/Management/MarketingManagement/SmsHistory/Routes/Route.php");

include base_path("Modules/Management/MarketingManagement/EmailTemplate/Routes/Route.php");

include base_path("Modules/Management/OrderManagement/OrderReturn/Routes/Route.php");

include base_path("Modules/Management/OrderManagement/OrderRefund/Routes/Route.php");

include base_path("Modules/Management/OrderManagement/OrderExchange/Routes/Route.php");
