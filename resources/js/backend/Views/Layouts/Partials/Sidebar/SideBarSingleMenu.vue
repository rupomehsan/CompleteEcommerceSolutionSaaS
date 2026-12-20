<template>
  <li v-show="visible" class="sb-item" :class="{ 'is-active': isActive, active: isActive }">
    <router-link
      v-if="routeExists"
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
import {
  SIDEBAR_KEY,
  humanize,
  isRouteFamilyActive,
  matchesQuery,
  nextMenuId,
} from "./sidebar_context";

/**
 * Single sidebar entry. Props are part of the module generator contract
 * (Modules/Commands/ModelingDirectory.php): keep `menu_title`, `route_name`, `icon`.
 */
export default {
  props: {
    menu_title: { type: String, default: "" },
    route_name: { type: String, default: "" },
    icon: { type: String, default: "fa-regular fa-circle" },
    badge: { type: [String, Number], default: null },
  },
  inject: {
    sidebar: { from: SIDEBAR_KEY, default: null },
  },
  data: () => ({ uid: nextMenuId() }),
  computed: {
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
