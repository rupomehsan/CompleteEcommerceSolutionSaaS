// setup  files
// setup  files
// Appearance first: applies theme/accent before any component renders.
import "../utils/theme.js";
import "./bootstrap.js";
import "../plugins/axios_setup.js";
import "../plugins/sweet_alert.js";
import "../plugins/moment_setup.js";
import "../plugins/number_to_text.js";
import i18n from "../plugins/i18n";
// CSS imports
import '@fortawesome/fontawesome-free/css/all.min.css';

// Root components
// Root components
import { createApp } from "vue";
import { createRouter, createWebHashHistory } from "vue-router";
import { createPinia } from "pinia";
import App from "./Layouts/App.vue";
// common components
// common components
import CommonInput from "../GlobalComponents/FormComponents/CommonInput.vue";
import Pagination from "../GlobalComponents/Pagination.vue";
// UI kit (available in every module template)
import UiDropdown from "../GlobalComponents/UI/Dropdown.vue";
import PageHeader from "../GlobalComponents/UI/PageHeader.vue";
import EmptyState from "../GlobalComponents/UI/EmptyState.vue";
import StatCard from "../GlobalComponents/UI/StatCard.vue";
import UserAvatar from "../GlobalComponents/UI/UserAvatar.vue";
// project rotes
// project rotes
import Routes from "./Routes/routes.js";
import PlatformRoutes from "./Management/Platform/routes.js";
import { is_platform } from "../utils/context.js";
import { auth_store } from "../GlobalStore/auth_store";
// roters
// roters
const router = createRouter({
  history: createWebHashHistory(),
  routes: [
    {
      path: "/",
      component: App,
      children: is_platform ? PlatformRoutes : [Routes],
    },
  ],
});
// previous route store
// previous route store
router.beforeEach(async (to, from, next) => {
  to.href.length > 2 && window.sessionStorage.setItem("prevurl", to.href);

  const requiredPermission = to.meta?.permission;
  if (requiredPermission) {
    const authStore = auth_store();
    if (!authStore.is_auth) {
      await authStore.check_is_auth();
    }
    if (!authStore.has_permission(requiredPermission)) {
      if (authStore.upgrade_for(requiredPermission)) {
        return next({ name: "SaasUpgrade", query: { permission: requiredPermission } });
      }
      return next(false);
    }
  }

  next();
});

// render component
// render component
const pinia = createPinia();
const app = createApp({});

app.component("app", App);
app.component("common-input", CommonInput);
app.component("pagination", Pagination);
app.component("ui-dropdown", UiDropdown);
app.component("page-header", PageHeader);
app.component("empty-state", EmptyState);
app.component("stat-card", StatCard);
app.component("user-avatar", UserAvatar);

app.use(pinia);
app.use(i18n);
app.use(router);
app.mount("#app");
