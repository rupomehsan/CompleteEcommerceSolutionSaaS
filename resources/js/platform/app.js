import { createApp } from "vue";
import { createRouter, createWebHashHistory } from "vue-router";
import App from "./App.vue";
import { TOKEN_KEY } from "./api.js";

import Login from "./pages/Login.vue";
import Dashboard from "./pages/Dashboard.vue";
import Tenants from "./pages/Tenants.vue";
import TenantDetail from "./pages/TenantDetail.vue";
import Plans from "./pages/Plans.vue";
import Invoices from "./pages/Invoices.vue";
import AuditLogs from "./pages/AuditLogs.vue";

const router = createRouter({
  history: createWebHashHistory(),
  routes: [
    { path: "/login", name: "login", component: Login, meta: { public: true } },
    { path: "/", name: "dashboard", component: Dashboard },
    { path: "/tenants", name: "tenants", component: Tenants },
    { path: "/tenants/:id", name: "tenant", component: TenantDetail, props: true },
    { path: "/plans", name: "plans", component: Plans },
    { path: "/invoices", name: "invoices", component: Invoices },
    { path: "/audit", name: "audit", component: AuditLogs },
    { path: "/:pathMatch(.*)*", redirect: "/" },
  ],
});

router.beforeEach((to) => {
  if (!to.meta.public && !localStorage.getItem(TOKEN_KEY)) return { name: "login" };
});

createApp(App).use(router).mount("#platform-app");
