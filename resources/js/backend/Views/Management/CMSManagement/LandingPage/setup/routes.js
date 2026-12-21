import Index from "../Index.vue";

/** Basic package: every landing-page section on one page. */
export default {
  path: "website-content-management",
  name: "WebsiteContentManagement",
  component: Index,
  meta: { permission: "content-management-setting-view" },
};
