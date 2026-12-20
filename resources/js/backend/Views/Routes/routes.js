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
//routesimport BlogRoutes from '../Management/BlogManagement/Blog/setup/routes.js';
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
    //management routes        BlogRoutes,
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
