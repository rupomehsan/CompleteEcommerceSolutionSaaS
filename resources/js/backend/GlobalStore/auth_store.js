import axios from "axios";
import { defineStore } from "pinia";
import { is_platform } from "../utils/context.js";
import platform_api, { TOKEN_KEY as PLATFORM_TOKEN_KEY } from "../Views/Management/Platform/api.js";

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
    /** Current package from check_user: { key, label, common, modules, except, switcher, preview, all } */
    package_info: (state) => state.auth_info?.package || null,
    has_permission: (state) => (permission_slug) => {
      if (is_platform) return false; // shop permissions mean nothing here
      // Package first: a module outside the current package is hidden for everyone
      if (!package_allows(state.auth_info?.package, permission_slug)) return false;
      // Super admin check, assumption: role serial_no 1 is super admin
      if (state.role && state.role.serial_no == 1) return true;
      if (!state.role || !state.role.permissions) return false;
      return state.role.permissions.some((p) => p.slug === permission_slug);
    },
    /**
     * The package that would open a closed module, e.g. { key: "pro", label: "Professional" },
     * or null when there is nothing to sell: the module is open, no later package has it,
     * or this user can't manage billing. Never while previewing a package: there the
     * panel looks exactly like that package.
     */
    upgrade_for(state) {
      return (permission_slug) => {
        const pkg = state.auth_info?.package;
        if (!pkg || pkg.preview || !permission_slug || package_allows(pkg, permission_slug)) return null;
        if (!this.has_permission("billing-manage")) return null;
        const all = pkg.all || [];
        const later = all.slice(all.findIndex((p) => p.key === pkg.key) + 1);
        return later.find((p) => package_allows({ ...pkg, ...p }, permission_slug)) || null;
      };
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
      if (is_platform) {
        await platform_api.post("logout").catch(() => {}); // the token may already be gone
        localStorage.removeItem(PLATFORM_TOKEN_KEY);
        window.location.href = "/login";
        return;
      }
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
        if (is_platform) {
          if (!localStorage.getItem(PLATFORM_TOKEN_KEY)) return;
          const { data } = await platform_api.get("me");
          this.auth_info = { ...data.data, context: "platform" };
          this.role = { name: "Platform owner" };
          this.is_auth = 1;
          return;
        }

        let response = await axios.get("/check_user");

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
