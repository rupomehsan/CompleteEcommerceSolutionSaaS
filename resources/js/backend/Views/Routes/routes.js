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
