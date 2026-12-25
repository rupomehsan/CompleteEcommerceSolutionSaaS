<template>
  <aside id="sidebar-wrapper" class="app-sidebar" aria-label="Main navigation">
    <!-- Brand -->
    <div class="sb-brand">
      <router-link :to="{ name: 'adminDashboard' }" class="sb-brand-link" :title="brandName">
        <span class="sb-logo" :class="{ 'has-image': showLogo }">
          <img v-if="showLogo" :src="logo" alt="" @error="logoFailed = true" />
          <span v-else aria-hidden="true">{{ brandInitial }}</span>
        </span>
        <span class="sb-brand-text">
          <span class="sb-brand-name">{{ brandName }}</span>
          <span class="sb-brand-sub">Admin console</span>
        </span>
      </router-link>
      <button type="button" class="sb-close" aria-label="Close menu" @click="layout.close_mobile_sidebar()">
        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
      </button>
    </div>

    <!-- Search -->
    <div class="sb-search">
      <i class="fa-solid fa-magnifying-glass sb-search-icon" aria-hidden="true"></i>
      <input
        ref="search"
        v-model="sidebar.state.query"
        type="search"
        class="sb-search-input"
        placeholder="Search menu…"
        aria-label="Search menu"
        autocomplete="off"
        @keydown.esc.prevent="clearSearch(true)"
      />
      <button v-if="sidebar.searching.value" type="button" class="sb-search-clear" aria-label="Clear search" @click="clearSearch(false)">
        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
      </button>
      <kbd v-else class="sb-kbd">{{ shortcutLabel }}</kbd>
    </div>

    <!-- Navigation -->
    <nav class="sb-nav">
      <ul id="menu" class="sb-menu metismenu">
        <!-- Platform owner (main domain): never mixed with a shop's menu -->
        <template v-if="is_platform">
          <li v-show="!sidebar.searching.value" class="sb-section">Platform</li>
          <side-bar-single-menu
            :icon="`fa-solid fa-gauge-high`"
            :menu_title="`Dashboard`"
            :route_name="`adminDashboard`"
          />
          <side-bar-single-menu
            :icon="`fa-solid fa-store`"
            :menu_title="`Shops`"
            :route_name="`AllPlatformShop`"
          />
          <side-bar-single-menu
            :icon="`fa-solid fa-file-invoice`"
            :menu_title="`Invoices & payments`"
            :route_name="`AllPlatformInvoice`"
          />
          <side-bar-single-menu
            :icon="`fa-solid fa-box-open`"
            :menu_title="`Plans`"
            :route_name="`AllPlatformPlan`"
          />
          <side-bar-single-menu
            :icon="`fa-solid fa-clipboard-list`"
            :menu_title="`Audit log`"
            :route_name="`AllPlatformAuditLog`"
          />
        </template>

        <template v-else>
        <li v-show="!sidebar.searching.value" class="sb-section">Overview</li>

        <side-bar-single-menu
          permission="dashboard-view"
          :icon="`fa-solid fa-gauge-high`"
          :menu_title="`Dashboard`"
          :route_name="`adminDashboard`"
        />

        <!-- Basic: the single-product page is the shop, so its content comes right after Dashboard -->
        <side-bar-single-menu
          permission="content-management-setting-view"
          :icon="`fa-solid fa-layer-group`"
          :menu_title="`Website content`"
          :route_name="`WebsiteContentManagement`"
        />

        <!-- Basic and Medium keep Shop / Website sections; Professional has everything under Management -->
        <template v-if="!isPro">
        <!-- Shop modules. A module closed in the current package is hidden by has_permission(). -->
        <li v-show="!sidebar.searching.value" class="sb-section">Shop</li>

        <side-bar-single-menu
          permission="order-view"
          :icon="`fa-solid fa-receipt`"
          :menu_title="`Orders`"
          :route_name="`AllOrder`"
        />
        <side-bar-single-menu
          v-if="isBasic"
          permission="product-edit"
          :icon="`fa-solid fa-box`"
          :menu_title="`Product`"
          :route_name="`SingleProduct`"
        />
        <side-bar-drop-down-menus
          v-if="!isBasic"
          :icon="`fa-solid fa-boxes-stacked`"
          :menu_title="`Products`"
          :menus="[
            {
              route_name: `AllProduct`,
              title: `Products`,
              icon: `fa-solid fa-box`,
              permission: 'product-view',
            },
            {
              route_name: `AllProductCategory`,
              title: `Categories`,
              icon: `fa-regular fa-folder`,
              permission: 'product-category-view',
            },
            {
              route_name: `AllAttribute`,
              title: `Attributes`,
              icon: `fa-solid fa-tags`,
              permission: 'attribute-view',
            },
          ]"
        />
        <side-bar-single-menu
          permission="customer-view"
          :icon="`fa-solid fa-address-book`"
          :menu_title="`Customers`"
          :route_name="`AllCustomer`"
        />
        <side-bar-single-menu
          permission="review-view"
          :icon="`fa-regular fa-star`"
          :menu_title="`Reviews`"
          :route_name="`AllReview`"
        />
        <side-bar-single-menu
          permission="promo-code-view"
          :icon="`fa-solid fa-ticket`"
          :menu_title="`Promo codes`"
          :route_name="`AllPromoCode`"
        />
        <side-bar-single-menu
          permission="delivery-area-view"
          :icon="`fa-solid fa-truck`"
          :menu_title="`Delivery areas`"
          :route_name="`AllDeliveryArea`"
        />

        <li v-if="!isBasic" v-show="!sidebar.searching.value" class="sb-section">Website</li>

        <side-bar-drop-down-menus
          v-if="!isBasic"
          :icon="`fa-solid fa-layer-group`"
          :menu_title="`Home page`"
          :menus="[
            {
              route_name: `AllHeroSection`,
              title: `Hero section`,
              icon: `fa-regular fa-image`,
              permission: 'hero-section-view',
            },
            {
              route_name: `AllBanner`,
              title: `Banners`,
              icon: `fa-solid fa-panorama`,
              permission: 'banner-view',
            },
            {
              route_name: `AllBenefitCard`,
              title: `Benefit cards`,
              icon: `fa-solid fa-award`,
              permission: 'benefit-card-view',
            },
            {
              route_name: `AllHowItWorksStep`,
              title: `How it works`,
              icon: `fa-solid fa-list-ol`,
              permission: 'how-it-works-step-view',
            },
            {
              route_name: `AllTestimonial`,
              title: `Testimonials`,
              icon: `fa-regular fa-comment`,
              permission: 'testimonial-view',
            },
          ]"
        />
        <side-bar-single-menu
          v-if="!isBasic"
          permission="f-a-q-view"
          :icon="`fa-regular fa-circle-question`"
          :menu_title="`FAQ`"
          :route_name="`AllFAQ`"
        />

        </template>

        <li v-show="!sidebar.searching.value" class="sb-section">Management</li>

<!-- Management start -->
        <li v-if="isPro" v-show="!sidebar.searching.value" class="sb-section sb-step">1 · Setup</li>
        <side-bar-drop-down-menus
          v-if="has_permission('user-view') || has_permission('role-view')"
          :icon="`fa-solid fa-users`"
          :menu_title="`UserManagement`"
          :menus="[
            {
              route_name: `AllUser`,
              title: `Users`,
              icon: `fa-regular fa-user`,
              permission: 'user-view',
            },
            {
              route_name: `AllRole`,
              title: `Roles & Permissions`,
              icon: `fa-solid fa-user-shield`,
              permission: 'role-view',
            },
          ]"
        />
        <side-bar-drop-down-menus
        v-if="!isBasic"
        :icon="`fa-solid fa-layer-group`"
        :menu_title="`ConfigurationManagement`"
        :menus="[

          {
            route_name: `AllDivision`,
            title: `Division`,
            icon: `fa-regular fa-circle`,
            permission: 'division-view',
          },
          {
            route_name: `AllDistrict`,
            title: `District`,
            icon: `fa-regular fa-circle`,
            permission: 'district-view',
          },
          {
            route_name: `AllUpazila`,
            title: `Station`,
            icon: `fa-regular fa-circle`,
            permission: 'upazila-view',
          },
          { route_name: `AllDeliveryArea`, title: `Delivery areas`, icon: `fa-solid fa-truck`, permission: 'delivery-area-view', only: 'pro' },
          {
            route_name: `AllSim`,
            title: `Sim`,
            icon: `fa-regular fa-circle`,
            permission: 'sim-view',
          },
          {
            route_name: `AllStorageType`,
            title: `StorageType`,
            icon: `fa-regular fa-circle`,
            permission: 'storage-type-view',
          },
          {
            route_name: `AllDeviceCondition`,
            title: `DeviceCondition`,
            icon: `fa-regular fa-circle`,
            permission: 'device-condition-view',
          },
          {
            route_name: `AllEmailConfigure`,
            title: `EmailConfigure`,
            icon: `fa-regular fa-circle`,
            permission: 'email-configure-view',
          },
          {
            route_name: `AllSmsGateway`,
            title: `SmsGateway`,
            icon: `fa-regular fa-circle`,
            permission: 'sms-gateway-view',
          },
          {
            route_name: `AllPaymentGateway`,
            title: `PaymentGateway`,
            icon: `fa-regular fa-circle`,
            permission: 'payment-gateway-view',
          },
          {
            route_name: `AllConfigSetup`,
            title: `ConfigSetup`,
            icon: `fa-regular fa-circle`,
            permission: 'config-setup-view',
          },
        ]"
/>
<side-bar-drop-down-menus
        v-if="!isBasic"
        :icon="`fa-solid fa-layer-group`"
        :menu_title="`SettingManagement`"
        :menus="[
          {
            route_name: `AllGoogleRecaptcha`,
            title: `GoogleRecaptcha`,
            icon: `fa-regular fa-circle`,
            permission: 'google-recaptcha-view',
          },
          {
            route_name: `AllSocialLogin`,
            title: `SocialLogin`,
            icon: `fa-regular fa-circle`,
            permission: 'social-login-view',
          },
        ]"
/>
        <li v-if="isPro" v-show="!sidebar.searching.value" class="sb-section sb-step">2 · Website & content</li>
        <side-bar-drop-down-menus
            v-if="isPro"
            :icon="`fa-regular fa-image`"
            :menu_title="`Home page`"
            :menus="[
              { route_name: `AllHeroSection`, title: `Hero section`, icon: `fa-regular fa-image`, permission: 'hero-section-view' },
              { route_name: `AllBanner`, title: `Banners`, icon: `fa-solid fa-panorama`, permission: 'banner-view' },
              { route_name: `AllBenefitCard`, title: `Benefit cards`, icon: `fa-solid fa-award`, permission: 'benefit-card-view' },
              { route_name: `AllHowItWorksStep`, title: `How it works`, icon: `fa-solid fa-list-ol`, permission: 'how-it-works-step-view' },
              { route_name: `AllTestimonial`, title: `Testimonials`, icon: `fa-regular fa-comment`, permission: 'testimonial-view' },
              { route_name: `AllFAQ`, title: `FAQ`, icon: `fa-regular fa-circle-question`, permission: 'f-a-q-view' },
            ]"
          />
<side-bar-drop-down-menus
        v-if="!isBasic"
        :icon="`fa-solid fa-layer-group`"
        :menu_title="`WebsiteManagement`"
        :menus="[
          {
            route_name: `AllOutlet`,
            title: `Outlet`,
            icon: `fa-regular fa-circle`,
            permission: 'outlet-view',
          },
          {
            route_name: `AllPromotionalBanner`,
            title: `PromotionalBanner`,
            icon: `fa-regular fa-circle`,
            permission: 'promotional-banner-view',
          },
          {
            route_name: `AllSideBanner`,
            title: `SideBanner`,
            icon: `fa-regular fa-circle`,
            permission: 'side-banner-view',
          },
          {
            route_name: `AllCustomPage`,
            title: `CustomPage`,
            icon: `fa-regular fa-circle`,
            permission: 'custom-page-view',
          },
          {
            route_name: `AllVideoGallery`,
            title: `VideoGallery`,
            icon: `fa-regular fa-circle`,
            permission: 'video-gallery-view',
          },
          {
            route_name: `AllTermsAndPolicy`,
            title: `TermsAndPolicy`,
            icon: `fa-regular fa-circle`,
            permission: 'terms-and-policy-view',
          },
          {
            route_name: `AllAboutPage`,
            title: `AboutPage`,
            icon: `fa-regular fa-circle`,
            permission: 'about-page-view',
          },
        ]"
/>
        <side-bar-drop-down-menus
          v-if="!isBasic"
          :icon="`fa-regular fa-newspaper`"
          :menu_title="`BlogManagement`"
          :menus="[
            {
              route_name: `AllBlog`,
              title: `Posts`,
              icon: `fa-regular fa-file-lines`,
              permission: 'blog-view',
            },
            {
              route_name: `AllBlogCategory`,
              title: `Categories`,
              icon: `fa-regular fa-folder`,
              permission: 'blog-category-view',
            },
            {
              route_name: `AllBlogTag`,
              title: `Tags`,
              icon: `fa-solid fa-tags`,
              permission: 'blog-tag-view',
            },
            {
              route_name: `AllBlogWriter`,
              title: `Writers`,
              icon: `fa-solid fa-pen-nib`,
              permission: 'blog-writer-view',
            },
          ]"
        />
        <li v-if="isPro" v-show="!sidebar.searching.value" class="sb-section sb-step">3 · Catalog</li>
<side-bar-drop-down-menus
        v-if="!isBasic"
        :icon="`fa-solid fa-layer-group`"
        :menu_title="`ProductManagement`"
        :menus="[

          { route_name: `AllProductCategory`, title: `Categories`, icon: `fa-regular fa-folder`, permission: 'product-category-view', only: 'pro' },
          { route_name: `AllAttribute`, title: `Attributes`, icon: `fa-solid fa-tags`, permission: 'attribute-view', only: 'pro' },
          {
            route_name: `AllBrand`,
            title: `Brand`,
            icon: `fa-regular fa-circle`,
            permission: 'brand-view',
          },
          {
            route_name: `AllFlag`,
            title: `Flag`,
            icon: `fa-regular fa-circle`,
            permission: 'flag-view',
          },
          {
            route_name: `AllProductModel`,
            title: `ProductModel`,
            icon: `fa-regular fa-circle`,
            permission: 'product-model-view',
          },
          {
            route_name: `AllUnit`,
            title: `Unit`,
            icon: `fa-regular fa-circle`,
            permission: 'unit-view',
          },
          {
            route_name: `AllProductWarranty`,
            title: `ProductWarranty`,
            icon: `fa-regular fa-circle`,
            permission: 'product-warranty-view',
          },
          { route_name: `AllProduct`, title: `Products`, icon: `fa-solid fa-box`, permission: 'product-view', only: 'pro' },
          { route_name: `AllReview`, title: `Reviews`, icon: `fa-regular fa-star`, permission: 'review-view', only: 'pro' },
          {
            route_name: `AllProductQuestionAnswer`,
            title: `ProductQuestionAnswer`,
            icon: `fa-regular fa-circle`,
            permission: 'product-question-answer-view',
          },
        ]"
/>
        <li v-if="isPro" v-show="!sidebar.searching.value" class="sb-section sb-step">4 · Suppliers & stock</li>
<side-bar-drop-down-menus
        v-if="!isBasic"
        :icon="`fa-solid fa-layer-group`"
        :menu_title="`InventoryManagement`"
        :menus="[

          {
            route_name: `AllSupplierSourceType`,
            title: `SupplierSourceType`,
            icon: `fa-regular fa-circle`,
            permission: 'supplier-source-type-view',
          },
          {
            route_name: `AllProductSupplier`,
            title: `ProductSupplier`,
            icon: `fa-regular fa-circle`,
            permission: 'product-supplier-view',
          },
          {
            route_name: `AllProductWarehouse`,
            title: `ProductWarehouse`,
            icon: `fa-regular fa-circle`,
            permission: 'product-warehouse-view',
          },
          {
            route_name: `AllProductWarehouseRoom`,
            title: `ProductWarehouseRoom`,
            icon: `fa-regular fa-circle`,
            permission: 'product-warehouse-room-view',
          },
          {
            route_name: `AllProductWarehouseRoomCarton`,
            title: `ProductWarehouseRoomCarton`,
            icon: `fa-regular fa-circle`,
            permission: 'product-warehouse-room-carton-view',
          },
          {
            route_name: `AllProductPurchaseOtherCharge`,
            title: `ProductPurchaseOtherCharge`,
            icon: `fa-regular fa-circle`,
            permission: 'product-purchase-other-charge-view',
          },
          {
            route_name: `AllProductPurchaseQuotation`,
            title: `ProductPurchaseQuotation`,
            icon: `fa-regular fa-circle`,
            permission: 'product-purchase-quotation-view',
          },
          {
            route_name: `AllProductPurchaseOrder`,
            title: `ProductPurchaseOrder`,
            icon: `fa-regular fa-circle`,
            permission: 'product-purchase-order-view',
          },
          {
            route_name: `AllProductStock`,
            title: `ProductStock`,
            icon: `fa-regular fa-circle`,
            permission: 'product-stock-view',
          },
        ]"
/>
        <li v-if="isPro" v-show="!sidebar.searching.value" class="sb-section sb-step">5 · Customers & marketing</li>
<side-bar-drop-down-menus
        v-if="!isBasic"
        :icon="`fa-solid fa-layer-group`"
        :menu_title="`CrmManagement`"
        :menus="[

          {
            route_name: `AllCustomerCategory`,
            title: `CustomerCategory`,
            icon: `fa-regular fa-circle`,
            permission: 'customer-category-view',
          },
          {
            route_name: `AllCustomerSourceType`,
            title: `CustomerSourceType`,
            icon: `fa-regular fa-circle`,
            permission: 'customer-source-type-view',
          },
          { route_name: `AllCustomer`, title: `Customers`, icon: `fa-solid fa-address-book`, permission: 'customer-view', only: 'pro' },
          {
            route_name: `AllCustomerContactHistory`,
            title: `CustomerContactHistory`,
            icon: `fa-regular fa-circle`,
            permission: 'customer-contact-history-view',
          },
          {
            route_name: `AllCustomerNextContactDate`,
            title: `CustomerNextContactDate`,
            icon: `fa-regular fa-circle`,
            permission: 'customer-next-contact-date-view',
          },
          {
            route_name: `AllContactRequest`,
            title: `ContactRequest`,
            icon: `fa-regular fa-circle`,
            permission: 'contact-request-view',
          },
          {
            route_name: `AllSubscribedUser`,
            title: `SubscribedUser`,
            icon: `fa-regular fa-circle`,
            permission: 'subscribed-user-view',
          },
          {
            route_name: `AllSupportTicket`,
            title: `SupportTicket`,
            icon: `fa-regular fa-circle`,
            permission: 'support-ticket-view',
          },
        ]"
/>
<side-bar-drop-down-menus
        v-if="!isBasic"
        :icon="`fa-solid fa-layer-group`"
        :menu_title="`MarketingManagement`"
        :menus="[
          { route_name: `AllPromoCode`, title: `Promo codes`, icon: `fa-solid fa-ticket`, permission: 'promo-code-view', only: 'pro' },
          {
            route_name: `AllPushNotification`,
            title: `PushNotification`,
            icon: `fa-regular fa-circle`,
            permission: 'push-notification-view',
          },
          {
            route_name: `AllSmsTemplate`,
            title: `SmsTemplate`,
            icon: `fa-regular fa-circle`,
            permission: 'sms-template-view',
          },
          {
            route_name: `AllSmsHistory`,
            title: `SmsHistory`,
            icon: `fa-regular fa-circle`,
            permission: 'sms-history-view',
          },
          {
            route_name: `AllEmailTemplate`,
            title: `EmailTemplate`,
            icon: `fa-regular fa-circle`,
            permission: 'email-template-view',
          },
        ]"
/>
        <li v-if="isPro" v-show="!sidebar.searching.value" class="sb-section sb-step">6 · Orders & after-sales</li>
<side-bar-drop-down-menus
        v-if="!isBasic"
        :icon="`fa-solid fa-layer-group`"
        :menu_title="`OrderManagement`"
        :menus="[

          { route_name: `AllOrder`, title: `Orders`, icon: `fa-solid fa-receipt`, permission: 'order-view', only: 'pro' },
          {
            route_name: `AllOrderReturn`,
            title: `OrderReturn`,
            icon: `fa-regular fa-circle`,
            permission: 'order-return-view',
          },
          {
            route_name: `AllOrderRefund`,
            title: `OrderRefund`,
            icon: `fa-regular fa-circle`,
            permission: 'order-refund-view',
          },
          {
            route_name: `AllOrderExchange`,
            title: `OrderExchange`,
            icon: `fa-regular fa-circle`,
            permission: 'order-exchange-view',
          },
        ]"
/>
        <li v-if="isPro" v-show="!sidebar.searching.value" class="sb-section sb-step">7 · Accounts & referral</li>
<side-bar-drop-down-menus
        v-if="!isBasic"
        :icon="`fa-solid fa-layer-group`"
        :menu_title="`AccountManagement`"
        :menus="[

          {
            route_name: `AllAccountsConfiguration`,
            title: `AccountsConfiguration`,
            icon: `fa-regular fa-circle`,
            permission: 'accounts-configuration-view',
          },
          {
            route_name: `AllAccountType`,
            title: `AccountType`,
            icon: `fa-regular fa-circle`,
            permission: 'account-type-view',
          },
          {
            route_name: `AllAccountGroup`,
            title: `AccountGroup`,
            icon: `fa-regular fa-circle`,
            permission: 'account-group-view',
          },
          {
            route_name: `AllAccountSubsidiaryLedger`,
            title: `AccountSubsidiaryLedger`,
            icon: `fa-regular fa-circle`,
            permission: 'account-subsidiary-ledger-view',
          },
          {
            route_name: `AllPaymentType`,
            title: `PaymentType`,
            icon: `fa-regular fa-circle`,
            permission: 'payment-type-view',
          },
          {
            route_name: `AllTax`,
            title: `Tax`,
            icon: `fa-regular fa-circle`,
            permission: 'tax-view',
          },
          {
            route_name: `AllExpenseCategory`,
            title: `ExpenseCategory`,
            icon: `fa-regular fa-circle`,
            permission: 'expense-category-view',
          },
          {
            route_name: `AllAccountTransaction`,
            title: `AccountTransaction`,
            icon: `fa-regular fa-circle`,
            permission: 'account-transaction-view',
          },
          {
            route_name: `AllPaymentVoucher`,
            title: `PaymentVoucher`,
            icon: `fa-regular fa-circle`,
            permission: 'payment-voucher-view',
          },
          {
            route_name: `AllExpense`,
            title: `Expense`,
            icon: `fa-regular fa-circle`,
            permission: 'expense-view',
          },
          {
            route_name: `AllMoneyDeposit`,
            title: `MoneyDeposit`,
            icon: `fa-regular fa-circle`,
            permission: 'money-deposit-view',
          },
          {
            route_name: `AllMoneyTransfer`,
            title: `MoneyTransfer`,
            icon: `fa-regular fa-circle`,
            permission: 'money-transfer-view',
          },
          {
            route_name: `AllCustomerPayment`,
            title: `CustomerPayment`,
            icon: `fa-regular fa-circle`,
            permission: 'customer-payment-view',
          },
          {
            route_name: `AllSupplierPayment`,
            title: `SupplierPayment`,
            icon: `fa-regular fa-circle`,
            permission: 'supplier-payment-view',
          },
          {
            route_name: `AllPurchasePayment`,
            title: `PurchasePayment`,
            icon: `fa-regular fa-circle`,
            permission: 'purchase-payment-view',
          },
        ]"
/>
<side-bar-drop-down-menus
        v-if="!isBasic"
        :icon="`fa-solid fa-layer-group`"
        :menu_title="`MlmManagement`"
        :menus="[
          {
            route_name: `AllMlmCommissionSetting`,
            title: `MlmCommissionSetting`,
            icon: `fa-regular fa-circle`,
            permission: 'mlm-commission-setting-view',
          },
          {
            route_name: `AllCommissionRate`,
            title: `CommissionRate`,
            icon: `fa-regular fa-circle`,
            permission: 'commission-rate-view',
          },
          {
            route_name: `AllMlmCommission`,
            title: `MlmCommission`,
            icon: `fa-regular fa-circle`,
            permission: 'mlm-commission-view',
          },
          {
            route_name: `AllPassiveIncomeContent`,
            title: `PassiveIncomeContent`,
            icon: `fa-regular fa-circle`,
            permission: 'passive-income-content-view',
          },
          {
            route_name: `AllMlmWalletTransaction`,
            title: `MlmWalletTransaction`,
            icon: `fa-regular fa-circle`,
            permission: 'mlm-wallet-transaction-view',
          },
          {
            route_name: `AllMlmWithdrawalRequest`,
            title: `MlmWithdrawalRequest`,
            icon: `fa-regular fa-circle`,
            permission: 'mlm-withdrawal-request-view',
          },
        ]"
/>
        <!-- Management end -->

        <!-- SaaS: billing, shop setup, custom domain -->
        <li
          v-if="has_permission('billing-manage') || has_permission('settings-edit')"
          v-show="!sidebar.searching.value"
          class="sb-section"
        >
          My shop
        </li>

        <side-bar-single-menu
          permission="billing-manage"
          :icon="`fa-regular fa-credit-card`"
          :menu_title="`বিলিং ও প্ল্যান`"
          :route_name="`SaasBilling`"
        />
        <side-bar-single-menu
          permission="settings-edit"
          :icon="`fa-regular fa-flag`"
          :menu_title="`শপ সেটআপ`"
          :route_name="`SaasOnboarding`"
        />
        <side-bar-single-menu
          permission="settings-edit"
          :icon="`fa-solid fa-globe`"
          :menu_title="`কাস্টম ডোমেইন`"
          :route_name="`SaasDomains`"
        />
        <side-bar-single-menu
          permission="settings-edit"
          :icon="`fa-solid fa-bullhorn`"
          :menu_title="`মার্কেটিং ও পিক্সেল`"
          :route_name="`AdminMarketing`"
        />
        <side-bar-single-menu
          permission="settings-edit"
          :icon="`fa-solid fa-palette`"
          :menu_title="`Website Template`"
          :route_name="`AdminTemplates`"
        />

        <li v-show="!sidebar.searching.value" class="sb-section">System</li>

        <side-bar-single-menu
          :icon="`fa-solid fa-sliders`"
          :menu_title="`Site Settings`"
          :route_name="`AdminSiteSettings`"
        />

        <side-bar-single-menu
          :icon="`fa-regular fa-circle-user`"
          :menu_title="`My Profile`"
          :route_name="`AdminProfileSettings`"
        />

        </template>

        <li v-if="sidebar.searching.value && !sidebar.hasResults.value" class="sb-empty">
          <i class="fa-regular fa-face-meh" aria-hidden="true"></i>
          No menu items match “{{ sidebar.state.query.trim() }}”.
        </li>
      </ul>
    </nav>

    <!-- Signed-in user -->
    <div class="sb-footer">
      <router-link :to="{ name: is_platform ? 'adminDashboard' : 'AdminProfileSettings' }" class="sb-user" :title="auth_info.name">
        <span class="sb-avatar">
          <user-avatar :src="auth_info.image" :name="auth_info.name" :size="34" />
        </span>
        <span class="sb-user-meta">
          <span class="sb-user-name">{{ auth_info.name || "Administrator" }}</span>
          <span class="sb-user-role">{{ roleName }}</span>
        </span>
      </router-link>
      <button type="button" class="sb-logout" title="Sign out" aria-label="Sign out" @click="sign_out()">
        <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>
      </button>
    </div>
  </aside>
</template>

<script>
import { auth_store } from "../../../../GlobalStore/auth_store";
import { site_settings_store } from "../../../../GlobalStore/site_settings_store";
import { layout_store } from "../../../../GlobalStore/layout_store";
import { is_platform } from "../../../../utils/context.js";
import { mapActions, mapState } from "pinia";
import { provide } from "vue";
import SideBarDropDownMenus from "./SideBarDropDownMenus.vue";
import SideBarSingleMenu from "./SideBarSingleMenu.vue";
import { SIDEBAR_KEY, createSidebarContext } from "./sidebar_context";

const isMac = /Mac|iPhone|iPad/i.test(navigator.userAgent || "");

export default {
  components: { SideBarDropDownMenus, SideBarSingleMenu },

  setup() {
    // Plain (non-reactive) holder of refs, shared with every menu item.
    const sidebar = createSidebarContext();
    provide(SIDEBAR_KEY, sidebar);
    return { sidebar };
  },

  data() {
    return {
      is_platform,
      logoFailed: false,
      shortcutLabel: isMac ? "⌘K" : "Ctrl K",
    };
  },

  computed: {
    ...mapState(auth_store, {
      auth_info: "auth_info",
      role: "role",
      has_permission: "has_permission",
    }),

    layout() {
      return layout_store();
    },
    /** Basic sells one product and edits its landing page as a whole. */
    isBasic() {
      return this.auth_info?.package?.key === "basic";
    },
    isPro() {
      return this.auth_info?.package?.key === "pro";
    },
    brandName() {
      if (is_platform) return "Platform";
      return this.get_setting_value("site_name") || "Admin Panel";
    },
    brandInitial() {
      return (this.brandName.trim()[0] || "A").toUpperCase();
    },
    logo() {
      return this.get_setting_value("image") || "";
    },
    showLogo() {
      return Boolean(this.logo) && !this.logoFailed;
    },
    roleName() {
      return this.role?.name || this.auth_info?.role?.name || this.auth_info?.role_name || "Administrator";
    },
  },

  watch: {
    $route() {
      this.clearSearch(false);
      this.layout.close_mobile_sidebar();
      // Let the collapsed rail fold back after a click (focus would keep it open).
      if (this.layout.sidebar_collapsed && this.$el?.contains(document.activeElement)) {
        document.activeElement.blur();
      }
    },
    logo() {
      this.logoFailed = false;
    },
    "layout.search_request"() {
      this.focusSearch();
    },
  },

  mounted() {
    document.addEventListener("keydown", this.onShortcut);
  },

  beforeUnmount() {
    document.removeEventListener("keydown", this.onShortcut);
  },

  methods: {
    ...mapActions(site_settings_store, { get_setting_value: "get_setting_value" }),
    ...mapActions(auth_store, { sign_out: "sign_out" }),

    clearSearch(blur) {
      this.sidebar.state.query = "";
      if (blur) this.$refs.search?.blur();
    },

    focusSearch() {
      if (this.layout.is_mobile) this.layout.open_mobile_sidebar();
      this.$nextTick(() => {
        this.$refs.search?.focus();
        this.$refs.search?.select();
      });
    },

    onShortcut(event) {
      const key = event.key?.toLowerCase();
      const typing = /^(input|textarea|select)$/i.test(event.target?.tagName || "") || event.target?.isContentEditable;
      if ((event.metaKey || event.ctrlKey) && key === "k") {
        event.preventDefault();
        this.focusSearch();
      } else if (key === "/" && !typing) {
        event.preventDefault();
        this.focusSearch();
      }
    },
  },
};
</script>
