import Layout from "../../Layouts/Layout.vue";
import "./platform.css";

/**
 * Pages of the platform owner ({main domain}/admin). They replace the shop
 * routes completely: on the platform no page with shop data exists.
 * Names follow the All / Create / Edit / Details pattern, so the sidebar keeps
 * the right item active. Loaded on demand: shops never download these pages.
 */
const page = (file) => () => PAGES[`./${file}.vue`]();
const PAGES = import.meta.glob("./**/*.vue");

/** Without the platform's sidebar and header: the shop's admin brings its own. */
const shopAdmin = { path: "shop/admin/:id", name: "AdminPlatformShop", component: page("Shop/Admin"), props: true };

const panel = {
  path: "",
  component: Layout,
  children: [
    { path: "dashboard", name: "adminDashboard", component: page("Dashboard") },

    { path: "shop/all", name: "AllPlatformShop", component: page("Shop/All") },
    { path: "shop/create", name: "CreatePlatformShop", component: page("Shop/Form") },
    { path: "shop/details/:id", name: "DetailsPlatformShop", component: page("Shop/Details"), props: true },

    { path: "plan/all", name: "AllPlatformPlan", component: page("Plan/All") },
    { path: "plan/create", name: "CreatePlatformPlan", component: page("Plan/Form") },
    { path: "plan/edit/:id", name: "EditPlatformPlan", component: page("Plan/Form"), props: true },

    { path: "invoice/all", name: "AllPlatformInvoice", component: page("Invoice/All") },
    { path: "audit-log/all", name: "AllPlatformAuditLog", component: page("AuditLog/All") },

    { path: ":pathMatch(.*)*", redirect: "/dashboard" },
  ],
};

export default [shopAdmin, panel];
