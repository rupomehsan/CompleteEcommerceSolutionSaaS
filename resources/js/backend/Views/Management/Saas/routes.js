import Billing from "./Billing.vue";
import Onboarding from "./Onboarding.vue";
import Domains from "./Domains.vue";

/** SaaS pages inside the shop admin. */
export default [
  { path: "billing", name: "SaasBilling", component: Billing, meta: { permission: "billing-manage" } },
  { path: "onboarding", name: "SaasOnboarding", component: Onboarding, meta: { permission: "settings-edit" } },
  { path: "domains", name: "SaasDomains", component: Domains, meta: { permission: "settings-edit" } },
];
