//app layout
import Layout from "../Layouts/Layout.vue";
//Dashboard (lazy-loaded: keeps Chart.js out of the initial bundle)
const Dashboard = () => import("../Management/Dashboard/Dashboard.vue");
//SettingsRoutes
import SettingsRoutes from "../Management/Settings/setup/routes.js";
//UserManagementRoutes
import UserRoutes from "../Management/UserManagement/User/setup/routes.js";
import UserRoleRoutes from "../Management/UserManagement/Role/setup/routes.js";
//SaaS (billing, onboarding, domains)
import SaasRoutes from "../Management/Saas/routes.js";
//Shop modules
import ProductRoutes from "../Management/ProductManagement/Product/setup/routes.js";
import ProductCategoryRoutes from "../Management/ProductManagement/ProductCategory/setup/routes.js";
import AttributeRoutes from "../Management/ProductManagement/Attribute/setup/routes.js";
import OrderRoutes from "../Management/OrderManagement/Order/setup/routes.js";
import CustomerRoutes from "../Management/CustomerManagement/Customer/setup/routes.js";
import DeliveryAreaRoutes from "../Management/DeliveryManagement/DeliveryArea/setup/routes.js";
import PromoCodeRoutes from "../Management/PromoCodeManagement/PromoCode/setup/routes.js";
import ReviewRoutes from "../Management/ReviewManagement/Review/setup/routes.js";
import FAQRoutes from "../Management/FAQManagement/FAQ/setup/routes.js";
import HeroSectionRoutes from "../Management/CMSManagement/HeroSection/setup/routes.js";
import BenefitCardRoutes from "../Management/CMSManagement/BenefitCard/setup/routes.js";
import HowItWorksStepRoutes from "../Management/CMSManagement/HowItWorksStep/setup/routes.js";
import BannerRoutes from "../Management/CMSManagement/Banner/setup/routes.js";
import TestimonialRoutes from "../Management/CMSManagement/Testimonial/setup/routes.js";
import LandingPageRoutes from "../Management/CMSManagement/LandingPage/setup/routes.js";
//routes
import OrderExchangeRoutes from '../Management/OrderManagement/OrderExchange/setup/routes.js';
import OrderRefundRoutes from '../Management/OrderManagement/OrderRefund/setup/routes.js';
import OrderReturnRoutes from '../Management/OrderManagement/OrderReturn/setup/routes.js';
import EmailTemplateRoutes from '../Management/MarketingManagement/EmailTemplate/setup/routes.js';
import SmsHistoryRoutes from '../Management/MarketingManagement/SmsHistory/setup/routes.js';
import SmsTemplateRoutes from '../Management/MarketingManagement/SmsTemplate/setup/routes.js';
import PushNotificationRoutes from '../Management/MarketingManagement/PushNotification/setup/routes.js';
import MlmWithdrawalRequestRoutes from '../Management/MlmManagement/MlmWithdrawalRequest/setup/routes.js';
import MlmWalletTransactionRoutes from '../Management/MlmManagement/MlmWalletTransaction/setup/routes.js';
import PassiveIncomeContentRoutes from '../Management/MlmManagement/PassiveIncomeContent/setup/routes.js';
import MlmCommissionRoutes from '../Management/MlmManagement/MlmCommission/setup/routes.js';
import CommissionRateRoutes from '../Management/MlmManagement/CommissionRate/setup/routes.js';
import MlmCommissionSettingRoutes from '../Management/MlmManagement/MlmCommissionSetting/setup/routes.js';
import PurchasePaymentRoutes from '../Management/AccountManagement/PurchasePayment/setup/routes.js';
import SupplierPaymentRoutes from '../Management/AccountManagement/SupplierPayment/setup/routes.js';
import CustomerPaymentRoutes from '../Management/AccountManagement/CustomerPayment/setup/routes.js';
import MoneyTransferRoutes from '../Management/AccountManagement/MoneyTransfer/setup/routes.js';
import MoneyDepositRoutes from '../Management/AccountManagement/MoneyDeposit/setup/routes.js';
import ExpenseRoutes from '../Management/AccountManagement/Expense/setup/routes.js';
import ExpenseCategoryRoutes from '../Management/AccountManagement/ExpenseCategory/setup/routes.js';
import TaxRoutes from '../Management/AccountManagement/Tax/setup/routes.js';
import PaymentTypeRoutes from '../Management/AccountManagement/PaymentType/setup/routes.js';
import PaymentVoucherRoutes from '../Management/AccountManagement/PaymentVoucher/setup/routes.js';
import AccountTransactionRoutes from '../Management/AccountManagement/AccountTransaction/setup/routes.js';
import AccountSubsidiaryLedgerRoutes from '../Management/AccountManagement/AccountSubsidiaryLedger/setup/routes.js';
import AccountGroupRoutes from '../Management/AccountManagement/AccountGroup/setup/routes.js';
import AccountTypeRoutes from '../Management/AccountManagement/AccountType/setup/routes.js';
import AccountsConfigurationRoutes from '../Management/AccountManagement/AccountsConfiguration/setup/routes.js';
import ProductStockRoutes from '../Management/InventoryManagement/ProductStock/setup/routes.js';
import ProductPurchaseOrderRoutes from '../Management/InventoryManagement/ProductPurchaseOrder/setup/routes.js';
import ProductPurchaseQuotationRoutes from '../Management/InventoryManagement/ProductPurchaseQuotation/setup/routes.js';
import ProductPurchaseOtherChargeRoutes from '../Management/InventoryManagement/ProductPurchaseOtherCharge/setup/routes.js';
import ProductSupplierRoutes from '../Management/InventoryManagement/ProductSupplier/setup/routes.js';
import SupplierSourceTypeRoutes from '../Management/InventoryManagement/SupplierSourceType/setup/routes.js';
import ProductWarehouseRoomCartonRoutes from '../Management/InventoryManagement/ProductWarehouseRoomCarton/setup/routes.js';
import ProductWarehouseRoomRoutes from '../Management/InventoryManagement/ProductWarehouseRoom/setup/routes.js';
import ProductWarehouseRoutes from '../Management/InventoryManagement/ProductWarehouse/setup/routes.js';
import ProductQuestionAnswerRoutes from '../Management/ProductManagement/ProductQuestionAnswer/setup/routes.js';
import ProductWarrantyRoutes from '../Management/ProductManagement/ProductWarranty/setup/routes.js';
import UnitRoutes from '../Management/ProductManagement/Unit/setup/routes.js';
import ProductModelRoutes from '../Management/ProductManagement/ProductModel/setup/routes.js';
import FlagRoutes from '../Management/ProductManagement/Flag/setup/routes.js';
import BrandRoutes from '../Management/ProductManagement/Brand/setup/routes.js';
import SocialLoginRoutes from '../Management/SettingManagement/SocialLogin/setup/routes.js';
import GoogleRecaptchaRoutes from '../Management/SettingManagement/GoogleRecaptcha/setup/routes.js';
import AboutPageRoutes from '../Management/WebsiteManagement/AboutPage/setup/routes.js';
import TermsAndPolicyRoutes from '../Management/WebsiteManagement/TermsAndPolicy/setup/routes.js';
import VideoGalleryRoutes from '../Management/WebsiteManagement/VideoGallery/setup/routes.js';
import CustomPageRoutes from '../Management/WebsiteManagement/CustomPage/setup/routes.js';
import SideBannerRoutes from '../Management/WebsiteManagement/SideBanner/setup/routes.js';
import PromotionalBannerRoutes from '../Management/WebsiteManagement/PromotionalBanner/setup/routes.js';
import OutletRoutes from '../Management/WebsiteManagement/Outlet/setup/routes.js';
import SupportTicketRoutes from '../Management/CrmManagement/SupportTicket/setup/routes.js';
import SubscribedUserRoutes from '../Management/CrmManagement/SubscribedUser/setup/routes.js';
import ContactRequestRoutes from '../Management/CrmManagement/ContactRequest/setup/routes.js';
import CustomerNextContactDateRoutes from '../Management/CrmManagement/CustomerNextContactDate/setup/routes.js';
import CustomerContactHistoryRoutes from '../Management/CrmManagement/CustomerContactHistory/setup/routes.js';
import CustomerSourceTypeRoutes from '../Management/CrmManagement/CustomerSourceType/setup/routes.js';
import CustomerCategoryRoutes from '../Management/CrmManagement/CustomerCategory/setup/routes.js';
import ConfigSetupRoutes from '../Management/ConfigurationManagement/ConfigSetup/setup/routes.js';
import PaymentGatewayRoutes from '../Management/ConfigurationManagement/PaymentGateway/setup/routes.js';
import SmsGatewayRoutes from '../Management/ConfigurationManagement/SmsGateway/setup/routes.js';
import EmailConfigureRoutes from '../Management/ConfigurationManagement/EmailConfigure/setup/routes.js';
import UnionRoutes from '../Management/ConfigurationManagement/Union/setup/routes.js';
import UpazilaRoutes from '../Management/ConfigurationManagement/Upazila/setup/routes.js';
import DistrictRoutes from '../Management/ConfigurationManagement/District/setup/routes.js';
import DivisionRoutes from '../Management/ConfigurationManagement/Division/setup/routes.js';
import CountryRoutes from '../Management/ConfigurationManagement/Country/setup/routes.js';
import DeviceConditionRoutes from '../Management/ConfigurationManagement/DeviceCondition/setup/routes.js';
import StorageTypeRoutes from '../Management/ConfigurationManagement/StorageType/setup/routes.js';
import SimRoutes from '../Management/ConfigurationManagement/Sim/setup/routes.js';
import BlogRoutes from '../Management/BlogManagement/Blog/setup/routes.js';
import BlogWriterRoutes from '../Management/BlogManagement/BlogWriter/setup/routes.js';
import BlogTagRoutes from '../Management/BlogManagement/BlogTag/setup/routes.js';
import BlogCategoryRoutes from '../Management/BlogManagement/BlogCategory/setup/routes.js';



const routes = {
  path: "",
  component: Layout,
  children: [
    {
      path: "dashboard",
      component: Dashboard,
      name: "adminDashboard",
    },
    //shop modules
    ProductRoutes,
    ProductCategoryRoutes,
    AttributeRoutes,
    OrderRoutes,
    CustomerRoutes,
    DeliveryAreaRoutes,
    PromoCodeRoutes,
    ReviewRoutes,
    FAQRoutes,
    HeroSectionRoutes,
    BenefitCardRoutes,
    HowItWorksStepRoutes,
    BannerRoutes,
    TestimonialRoutes,
    LandingPageRoutes,
    //management routes
        OrderExchangeRoutes,
        OrderRefundRoutes,
        OrderReturnRoutes,
        EmailTemplateRoutes,
        SmsHistoryRoutes,
        SmsTemplateRoutes,
        PushNotificationRoutes,
        MlmWithdrawalRequestRoutes,
        MlmWalletTransactionRoutes,
        PassiveIncomeContentRoutes,
        MlmCommissionRoutes,
        CommissionRateRoutes,
        MlmCommissionSettingRoutes,
        PurchasePaymentRoutes,
        SupplierPaymentRoutes,
        CustomerPaymentRoutes,
        MoneyTransferRoutes,
        MoneyDepositRoutes,
        ExpenseRoutes,
        ExpenseCategoryRoutes,
        TaxRoutes,
        PaymentTypeRoutes,
        PaymentVoucherRoutes,
        AccountTransactionRoutes,
        AccountSubsidiaryLedgerRoutes,
        AccountGroupRoutes,
        AccountTypeRoutes,
        AccountsConfigurationRoutes,
        ProductStockRoutes,
        ProductPurchaseOrderRoutes,
        ProductPurchaseQuotationRoutes,
        ProductPurchaseOtherChargeRoutes,
        ProductSupplierRoutes,
        SupplierSourceTypeRoutes,
        ProductWarehouseRoomCartonRoutes,
        ProductWarehouseRoomRoutes,
        ProductWarehouseRoutes,
        ProductQuestionAnswerRoutes,
        ProductWarrantyRoutes,
        UnitRoutes,
        ProductModelRoutes,
        FlagRoutes,
        BrandRoutes,
        SocialLoginRoutes,
        GoogleRecaptchaRoutes,
        AboutPageRoutes,
        TermsAndPolicyRoutes,
        VideoGalleryRoutes,
        CustomPageRoutes,
        SideBannerRoutes,
        PromotionalBannerRoutes,
        OutletRoutes,
        SupportTicketRoutes,
        SubscribedUserRoutes,
        ContactRequestRoutes,
        CustomerNextContactDateRoutes,
        CustomerContactHistoryRoutes,
        CustomerSourceTypeRoutes,
        CustomerCategoryRoutes,
        ConfigSetupRoutes,
        PaymentGatewayRoutes,
        SmsGatewayRoutes,
        EmailConfigureRoutes,
        UnionRoutes,
        UpazilaRoutes,
        DistrictRoutes,
        DivisionRoutes,
        CountryRoutes,
        DeviceConditionRoutes,
        StorageTypeRoutes,
        SimRoutes,
        BlogRoutes,
        BlogWriterRoutes,
        BlogTagRoutes,
        BlogCategoryRoutes,


   

    //user routes
    UserRoutes,
    UserRoleRoutes,
    //settings
    SettingsRoutes,
    //SaaS
    ...SaasRoutes,
  ],
};

export default routes;
