import axios from "axios";
import { defineStore } from "pinia";

/** localStorage key of the header package select (local development only). */
export const PACKAGE_PREVIEW_KEY = "package_preview";

/**
 * Is the module of this permission slug open in the package?
 * Mirrors App\Support\CurrentPackage::allows() (config/packages.php).
 */
export function package_allows(pkg, permission_slug) {
  if (!pkg || !permission_slug) return true; // package not loaded yet: role check decides
  const aliases = pkg.aliases || {};
  const actions = (pkg.actions || []).join("|");
  const module = aliases[permission_slug] || (actions ? permission_slug.replace(new RegExp(`-(${actions})$`), "") : permission_slug);
  if ((pkg.except || []).includes(module)) return false;
  const open = [...(pkg.common || []), ...(pkg.modules || [])];
  return open.includes("*") || open.includes(module);
}

export const auth_store = defineStore("auth_store", {
  state: () => ({
    is_auth: 0,
    auth_info: {},
    role: {},
    isCheckingAuth: false,
  }),
  getters: {
    get_auth_info: function () {
      return this.auth_info;
    },
    /** Current package from check_user: { key, label, common, modules, except, switcher, all } */
    package_info: (state) => state.auth_info?.package || null,
    has_permission: (state) => (permission_slug) => {
      // Package first: a module outside the current package is hidden for everyone
      if (!package_allows(state.auth_info?.package, permission_slug)) return false;
      // Super admin check, assumption: role serial_no 1 is super admin
      if (state.role && state.role.serial_no == 1) return true;
      if (!state.role || !state.role.permissions) return false;
      return state.role.permissions.some((p) => p.slug === permission_slug);
    },
  },
  actions: {
    set_is_auth: function (status) {
      this.is_auth = status;
    },
    /** Confirm, drop the API token and return to the public site (used by the sidebar and topbar). */
    sign_out: async function () {
      const confirmed = await window.s_confirm("Sign out of the admin panel?", "Sign out");
      if (!confirmed) return;
      localStorage.removeItem("auth_token");
      window.location.href = "/";
    },
    log_out: async function () {
      var data = await window.s_confirm("Are you sure want to logout?");
      if (data) {
        axios.post(window.location.origin + "/logout", {});
        localStorage.removeItem("token");
        return (location.href = "/login");
      }
    },
    check_is_auth: async function () {
      // Prevent multiple simultaneous auth checks
      if (this.isCheckingAuth) {
        // console.log('Auth check already in progress, skipping...');
        return;
      }

      // If user is already authenticated and has auth_info, skip the check
      if (
        this.is_auth &&
        this.auth_info &&
        Object.keys(this.auth_info).length > 0
      ) {
        // console.log('User already authenticated, skipping auth check');
        return;
      }

      this.isCheckingAuth = true;

      try {
        let response = await axios.get("/check_user");
        console.log("data", response);

        if (response.data?.status === "success") {
          this.auth_info = response.data?.data;
          this.is_auth = 1;
          this.role = response.data?.data?.role;
        }
        return response;
      } catch (error) {
        console.error("Error:", error);
        if (error.response) {
          console.log("Error response data:", error.response.data);
        } else if (error.request) {
          console.log("Error request:", error.request);
        } else {
          console.log("Error message:", error.message);
        }
        return error;
      } finally {
        this.isCheckingAuth = false;
      }
    },
    auth_check: async function () {
      let response = await axios.get("/auth_check");
      if (response.data?.status == "success") {
        this.auth_info = response.data?.data;
        this.is_auth = 1;
        this.role = response.data?.data?.role;
      }
    },
  },
});
