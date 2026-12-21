<template>
  <li v-show="visible" class="sb-item" :class="{ 'is-active': isActive, active: isActive }">
    <router-link
      v-if="upgrade"
      :to="{ name: 'SaasUpgrade', query: { permission, feature: label } }"
      class="sb-link is-locked"
      :title="`${label}: ${upgrade.label} প্যাকেজে আছে`"
    >
      <span class="sb-icon parent-icon"><i :class="icon" aria-hidden="true"></i></span>
      <span class="sb-label menu-title">{{ label }}</span>
      <span class="sb-badge"><i class="fa-solid fa-lock" aria-hidden="true"></i> {{ upgrade.label }}</span>
    </router-link>
    <router-link
      v-else-if="routeExists"
      :to="{ name: route_name }"
      class="sb-link"
      :title="label"
      :aria-current="isActive ? 'page' : undefined"
      @click="onNavigate"
    >
      <span class="sb-icon parent-icon"><i :class="icon" aria-hidden="true"></i></span>
      <span class="sb-label menu-title">{{ label }}</span>
      <span v-if="badge !== null && badge !== ''" class="sb-badge">{{ badge }}</span>
    </router-link>
    <span v-else class="sb-link is-disabled" :title="`Route '${route_name}' is not registered`">
      <span class="sb-icon parent-icon"><i :class="icon" aria-hidden="true"></i></span>
      <span class="sb-label menu-title">{{ label }}</span>
    </span>
  </li>
</template>

<script>
import { mapState } from "pinia";
import { auth_store } from "../../../../GlobalStore/auth_store";
import {
  SIDEBAR_KEY,
  humanize,
  isRouteFamilyActive,
  matchesQuery,
  nextMenuId,
} from "./sidebar_context";

/**
 * Single sidebar entry. With `permission`, an item closed in the shop's package shows a
 * lock that leads to the upgrade page, and one the user may not use is hidden. Props are part of the module generator contract
 * (Modules/Commands/ModelingDirectory.php): keep `menu_title`, `route_name`, `icon`.
 */
export default {
  props: {
    menu_title: { type: String, default: "" },
    route_name: { type: String, default: "" },
    icon: { type: String, default: "fa-regular fa-circle" },
    badge: { type: [String, Number], default: null },
    permission: { type: String, default: "" },
  },
  inject: {
    sidebar: { from: SIDEBAR_KEY, default: null },
  },
  data: () => ({ uid: nextMenuId() }),
  computed: {
    ...mapState(auth_store, ["has_permission", "upgrade_for"]),
    upgrade() {
      return this.permission ? this.upgrade_for(this.permission) : null;
    },
    label() {
      return humanize(this.menu_title);
    },
    routeExists() {
      return Boolean(this.route_name) && this.$router.hasRoute(this.route_name);
    },
    isActive() {
      return isRouteFamilyActive(this.$route.name, this.route_name);
    },
    visible() {
      if (this.permission && !this.upgrade && !this.has_permission(this.permission)) return false;
      if (!this.sidebar) return true;
      return matchesQuery(this.menu_title, this.sidebar.query.value);
    },
  },
  watch: {
    visible: {
      immediate: true,
      handler(value) {
        this.sidebar?.report(this.uid, value);
      },
    },
  },
  beforeUnmount() {
    this.sidebar?.forget(this.uid);
  },
  methods: {
    onNavigate() {
      if (this.sidebar) this.sidebar.state.openGroup = null;
    },
  },
};
</script>
