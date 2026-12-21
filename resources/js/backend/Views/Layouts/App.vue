<template>
  <div
    v-if="is_auth"
    id="wrapper"
    class="app-shell"
    :class="{
      'is-collapsed': layout.sidebar_collapsed,
      'is-mobile-open': layout.sidebar_mobile_open,
    }"
  >
    <router-view></router-view>
  </div>

  <div v-else class="app-boot" role="status" aria-live="polite">
    <div class="app-boot-inner">
      <span class="app-boot-spinner" aria-hidden="true"></span>
      <span>Loading your workspace…</span>
    </div>
  </div>
</template>

<script>
import { mapActions, mapState } from "pinia";
import { auth_store } from "../../GlobalStore/auth_store";
import { site_settings_store } from "../../GlobalStore/site_settings_store";
import { layout_store } from "../../GlobalStore/layout_store";
import { is_platform } from "../../utils/context.js";

export default {
  data: () => ({
    isInitialized: false,
  }),

  computed: {
    ...mapState(auth_store, {
      auth_info: "auth_info",
      is_auth: "is_auth",
    }),
    layout() {
      return layout_store();
    },
  },

  created: async function () {
    // Prevent multiple initialization calls
    if (this.isInitialized) {
      return;
    }
    this.isInitialized = true;

    try {
      await this.check_is_auth();
      if (!is_platform) await this.get_all_website_settings();

      if (this.is_auth) {
        let prev_url = window.sessionStorage.getItem("prevurl");
        window.location.hash = prev_url || "#/dashboard";
      } else {
        window.location.href = "/login";
      }
    } catch (error) {
      console.error("Initialization error:", error);
      this.isInitialized = false; // Reset flag on error
    }
  },

  mounted() {
    this.layout.watch_viewport();
  },

  methods: {
    ...mapActions(auth_store, {
      check_is_auth: "check_is_auth",
    }),
    ...mapActions(site_settings_store, {
      get_all_website_settings: "get_all_website_settings",
    }),
  },
};
</script>
