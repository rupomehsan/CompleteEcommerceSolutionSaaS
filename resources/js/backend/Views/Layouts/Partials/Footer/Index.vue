<template>
  <footer class="app-footer">
    <span translate="no">{{ copyright }}</span>
    <span v-if="!is_platform">
      <a href="/" target="_blank" rel="noopener">Website</a>
      <span aria-hidden="true"> · </span>
      <router-link :to="{ name: 'AdminSiteSettings' }">Settings</router-link>
      <span aria-hidden="true"> · </span>
      <span>Built with Laravel &amp; Vue</span>
    </span>
  </footer>
</template>

<script>
import { mapActions } from "pinia";
import { site_settings_store } from "../../../../GlobalStore/site_settings_store";
import { is_platform } from "../../../../utils/context.js";

export default {
  data: () => ({ is_platform }),
  computed: {
    copyright() {
      if (is_platform) return `© ${new Date().getFullYear()} Platform`;
      const custom = this.get_setting_value("copy_right");
      if (custom) return custom;
      const name = this.get_setting_value("site_name") || "Admin Panel";
      return `© ${new Date().getFullYear()} ${name}. All rights reserved.`;
    },
  },
  methods: {
    ...mapActions(site_settings_store, { get_setting_value: "get_setting_value" }),
  },
};
</script>
