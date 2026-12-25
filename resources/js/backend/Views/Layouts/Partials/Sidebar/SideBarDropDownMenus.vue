<template>
  <li
    v-show="visible"
    class="sb-item sb-group"
    :class="{ 'is-open': isOpen, 'has-active': hasActiveChild, 'mm-active': hasActiveChild }"
  >
    <button
      type="button"
      class="sb-link has-arrow"
      :aria-expanded="isOpen ? 'true' : 'false'"
      :aria-controls="`${uid}-menu`"
      :title="label"
      @click="toggle"
    >
      <span class="sb-icon parent-icon">
        <i v-if="icon" :class="icon" aria-hidden="true"></i>
        <img v-else-if="icon_image" :src="icon_image" alt="" />
        <i v-else class="fa-regular fa-folder" aria-hidden="true"></i>
      </span>
      <span class="sb-label menu-title">{{ label }}</span>
      <i class="fa-solid fa-chevron-right sb-chevron" aria-hidden="true"></i>
    </button>

    <div class="sb-collapse" :class="{ 'is-open': isOpen }">
      <ul :id="`${uid}-menu`" class="sb-submenu">
        <li
          v-for="menu in shownChildren"
          :key="menu.route_name || menu.title"
          class="sb-subitem"
          :class="{ 'is-active': isActiveRoute(menu), active: isActiveRoute(menu) }"
        >
          <router-link
            v-if="upgrade_of(menu)"
            :to="{ name: 'SaasUpgrade', query: { permission: menu.permission, feature: childLabel(menu) } }"
            class="sb-sublink is-locked"
            :tabindex="isOpen ? undefined : -1"
            :title="`${upgrade_of(menu).label} প্যাকেজে আছে`"
          >
            <span class="sb-label">{{ childLabel(menu) }}</span>
            <span class="sb-badge"><i class="fa-solid fa-lock" aria-hidden="true"></i> {{ upgrade_of(menu).label }}</span>
          </router-link>
          <router-link
            v-else-if="routeExists(menu)"
            :to="menu.route ? menu.route : { name: menu.route_name }"
            class="sb-sublink"
            :tabindex="isOpen ? undefined : -1"
            :aria-current="isActiveRoute(menu) ? 'page' : undefined"
          >
            <span class="sb-label">{{ childLabel(menu) }}</span>
            <span v-if="menu.badge !== undefined && menu.badge !== null" class="sb-badge">{{ menu.badge }}</span>
          </router-link>
          <span v-else class="sb-sublink is-disabled" :title="`Route '${menu.route_name}' is not registered`">
            <span class="sb-label">{{ childLabel(menu) }}</span>
          </span>
        </li>
      </ul>
    </div>
  </li>
</template>

<script>
import { auth_store } from "../../../../GlobalStore/auth_store";
import { mapState } from "pinia";
import {
  SIDEBAR_KEY,
  humanize,
  isRouteFamilyActive,
  matchesQuery,
  nextMenuId,
} from "./sidebar_context";

/**
 * Collapsible sidebar group. Props are part of the module generator contract
 * (Modules/Commands/ModelingDirectory.php): keep `menu_title`, `menus`, `icon`.
 * menus: [{ route_name, title, icon?, permission?, route?, badge? }]
 */
export default {
  props: {
    menu_title: { type: String, default: "" },
    menus: { type: Array, default: () => [] },
    icon_image: { type: String, default: "" },
    icon: { type: String, default: "" },
  },
  inject: {
    sidebar: { from: SIDEBAR_KEY, default: null },
  },
  data: () => ({
    uid: nextMenuId(),
    localOpen: false,
  }),
  computed: {
    ...mapState(auth_store, { has_permission: "has_permission", upgrade_for: "upgrade_for", auth_info: "auth_info" }),

    label() {
      return humanize(this.menu_title);
    },
    query() {
      return this.sidebar ? this.sidebar.query.value : "";
    },
    permittedChildren() {
      return this.menus.filter((menu) => (!menu.only || menu.only === this.auth_info?.package?.key) && (!menu.permission || this.has_permission(menu.permission) || this.upgrade_of(menu)));
    },
    groupMatches() {
      return matchesQuery(this.menu_title, this.query);
    },
    shownChildren() {
      if (!this.query || this.groupMatches) return this.permittedChildren;
      return this.permittedChildren.filter((menu) => matchesQuery(menu.title, this.query));
    },
    visible() {
      return this.permittedChildren.length > 0 && this.shownChildren.length > 0;
    },
    hasActiveChild() {
      return this.permittedChildren.some((menu) => this.isActiveRoute(menu));
    },
    isOpen() {
      if (this.query) return this.visible;
      if (!this.sidebar) return this.localOpen;
      return this.sidebar.state.openGroup === this.uid;
    },
  },
  watch: {
    visible: {
      immediate: true,
      handler(value) {
        this.sidebar?.report(this.uid, value);
      },
    },
    "$route.name": {
      immediate: true,
      handler() {
        if (this.hasActiveChild) this.setOpen(true);
      },
    },
  },
  beforeUnmount() {
    this.sidebar?.forget(this.uid);
  },
  methods: {
    toggle() {
      this.setOpen(!this.isOpen);
    },
    setOpen(open) {
      if (!this.sidebar) {
        this.localOpen = open;
        return;
      }
      if (open) this.sidebar.state.openGroup = this.uid;
      else if (this.sidebar.state.openGroup === this.uid) this.sidebar.state.openGroup = null;
    },
    /** Package that opens this closed item, shown as a lock (null when the item is open) */
    upgrade_of(menu) {
      return menu.permission ? this.upgrade_for(menu.permission) : null;
    },
    childLabel(menu) {
      return humanize(menu.title);
    },
    routeName(menu) {
      if (menu?.route?.name) return menu.route.name;
      return menu?.route_name || "";
    },
    routeExists(menu) {
      if (menu?.route && !menu.route.name) return true;
      const name = this.routeName(menu);
      return Boolean(name) && this.$router.hasRoute(name);
    },
    isActiveRoute(menu) {
      return isRouteFamilyActive(this.$route.name, this.routeName(menu));
    },
  },
};
</script>
