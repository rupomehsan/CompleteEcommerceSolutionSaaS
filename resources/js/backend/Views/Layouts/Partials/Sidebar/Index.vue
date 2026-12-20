<template>
  <aside id="sidebar-wrapper" class="app-sidebar" aria-label="Main navigation">
    <!-- Brand -->
    <div class="sb-brand">
      <router-link :to="{ name: 'adminDashboard' }" class="sb-brand-link" :title="brandName">
        <span class="sb-logo" :class="{ 'has-image': showLogo }">
          <img v-if="showLogo" :src="logo" alt="" @error="logoFailed = true" />
          <span v-else aria-hidden="true">{{ brandInitial }}</span>
        </span>
        <span class="sb-brand-text">
          <span class="sb-brand-name">{{ brandName }}</span>
          <span class="sb-brand-sub">Admin console</span>
        </span>
      </router-link>
      <button type="button" class="sb-close" aria-label="Close menu" @click="layout.close_mobile_sidebar()">
        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
      </button>
    </div>

    <!-- Search -->
    <div class="sb-search">
      <i class="fa-solid fa-magnifying-glass sb-search-icon" aria-hidden="true"></i>
      <input
        ref="search"
        v-model="sidebar.state.query"
        type="search"
        class="sb-search-input"
        placeholder="Search menu…"
        aria-label="Search menu"
        autocomplete="off"
        @keydown.esc.prevent="clearSearch(true)"
      />
      <button v-if="sidebar.searching.value" type="button" class="sb-search-clear" aria-label="Clear search" @click="clearSearch(false)">
        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
      </button>
      <kbd v-else class="sb-kbd">{{ shortcutLabel }}</kbd>
    </div>

    <!-- Navigation -->
    <nav class="sb-nav">
      <ul id="menu" class="sb-menu metismenu">
        <li v-show="!sidebar.searching.value" class="sb-section">Overview</li>

        <side-bar-single-menu
          v-if="has_permission('dashboard-view')"
          :icon="`fa-solid fa-gauge-high`"
          :menu_title="`Dashboard`"
          :route_name="`adminDashboard`"
        />

        <li v-show="!sidebar.searching.value" class="sb-section">Management</li>

        <!--
          Modules generated with the module command are inserted automatically
          before the "Management end" marker. Keep the marker, the component
          names and the multi-line `menus` format so the generator and the
          delete command can find their entries.
        -->
        <!-- Management start -->
        <side-bar-drop-down-menus
          v-if="has_permission('user-view') || has_permission('role-view')"
          :icon="`fa-solid fa-users`"
          :menu_title="`UserManagement`"
          :menus="[
            {
              route_name: `AllUser`,
              title: `Users`,
              icon: `fa-regular fa-user`,
              permission: 'user-view',
            },
            {
              route_name: `AllRole`,
              title: `Roles & Permissions`,
              icon: `fa-solid fa-user-shield`,
              permission: 'role-view',
            },
          ]"
        />

        <side-bar-drop-down-menus
          :icon="`fa-regular fa-newspaper`"
          :menu_title="`BlogManagement`"
          :menus="[
            {
              route_name: `AllBlog`,
              title: `Posts`,
              icon: `fa-regular fa-file-lines`,
              permission: 'blog-view',
            },
            {
              route_name: `AllBlogCategory`,
              title: `Categories`,
              icon: `fa-regular fa-folder`,
              permission: 'blog-category-view',
            },
            {
              route_name: `AllBlogTag`,
              title: `Tags`,
              icon: `fa-solid fa-tags`,
              permission: 'blog-tag-view',
            },
            {
              route_name: `AllBlogWriter`,
              title: `Writers`,
              icon: `fa-solid fa-pen-nib`,
              permission: 'blog-writer-view',
            },
          ]"
        />
        <!-- Management end -->

        <li v-show="!sidebar.searching.value" class="sb-section">System</li>

        <side-bar-single-menu
          :icon="`fa-solid fa-sliders`"
          :menu_title="`Site Settings`"
          :route_name="`AdminSiteSettings`"
        />

        <side-bar-single-menu
          :icon="`fa-regular fa-circle-user`"
          :menu_title="`My Profile`"
          :route_name="`AdminProfileSettings`"
        />

        <li v-if="sidebar.searching.value && !sidebar.hasResults.value" class="sb-empty">
          <i class="fa-regular fa-face-meh" aria-hidden="true"></i>
          No menu items match “{{ sidebar.state.query.trim() }}”.
        </li>
      </ul>
    </nav>

    <!-- Signed-in user -->
    <div class="sb-footer">
      <router-link :to="{ name: 'AdminProfileSettings' }" class="sb-user" :title="auth_info.name">
        <span class="sb-avatar">
          <user-avatar :src="auth_info.image" :name="auth_info.name" :size="34" />
        </span>
        <span class="sb-user-meta">
          <span class="sb-user-name">{{ auth_info.name || "Administrator" }}</span>
          <span class="sb-user-role">{{ roleName }}</span>
        </span>
      </router-link>
      <button type="button" class="sb-logout" title="Sign out" aria-label="Sign out" @click="sign_out()">
        <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>
      </button>
    </div>
  </aside>
</template>

<script>
import { auth_store } from "../../../../GlobalStore/auth_store";
import { site_settings_store } from "../../../../GlobalStore/site_settings_store";
import { layout_store } from "../../../../GlobalStore/layout_store";
import { mapActions, mapState } from "pinia";
import { provide } from "vue";
import SideBarDropDownMenus from "./SideBarDropDownMenus.vue";
import SideBarSingleMenu from "./SideBarSingleMenu.vue";
import { SIDEBAR_KEY, createSidebarContext } from "./sidebar_context";

const isMac = /Mac|iPhone|iPad/i.test(navigator.userAgent || "");

export default {
  components: { SideBarDropDownMenus, SideBarSingleMenu },

  setup() {
    // Plain (non-reactive) holder of refs, shared with every menu item.
    const sidebar = createSidebarContext();
    provide(SIDEBAR_KEY, sidebar);
    return { sidebar };
  },

  data() {
    return {
      logoFailed: false,
      shortcutLabel: isMac ? "⌘K" : "Ctrl K",
    };
  },

  computed: {
    ...mapState(auth_store, {
      auth_info: "auth_info",
      role: "role",
      has_permission: "has_permission",
    }),

    layout() {
      return layout_store();
    },
    brandName() {
      return this.get_setting_value("site_name") || "Admin Panel";
    },
    brandInitial() {
      return (this.brandName.trim()[0] || "A").toUpperCase();
    },
    logo() {
      return this.get_setting_value("image") || "";
    },
    showLogo() {
      return Boolean(this.logo) && !this.logoFailed;
    },
    roleName() {
      return this.role?.name || this.auth_info?.role?.name || this.auth_info?.role_name || "Administrator";
    },
  },

  watch: {
    $route() {
      this.clearSearch(false);
      this.layout.close_mobile_sidebar();
      // Let the collapsed rail fold back after a click (focus would keep it open).
      if (this.layout.sidebar_collapsed && this.$el?.contains(document.activeElement)) {
        document.activeElement.blur();
      }
    },
    logo() {
      this.logoFailed = false;
    },
    "layout.search_request"() {
      this.focusSearch();
    },
  },

  mounted() {
    document.addEventListener("keydown", this.onShortcut);
  },

  beforeUnmount() {
    document.removeEventListener("keydown", this.onShortcut);
  },

  methods: {
    ...mapActions(site_settings_store, { get_setting_value: "get_setting_value" }),
    ...mapActions(auth_store, { sign_out: "sign_out" }),

    clearSearch(blur) {
      this.sidebar.state.query = "";
      if (blur) this.$refs.search?.blur();
    },

    focusSearch() {
      if (this.layout.is_mobile) this.layout.open_mobile_sidebar();
      this.$nextTick(() => {
        this.$refs.search?.focus();
        this.$refs.search?.select();
      });
    },

    onShortcut(event) {
      const key = event.key?.toLowerCase();
      const typing = /^(input|textarea|select)$/i.test(event.target?.tagName || "") || event.target?.isContentEditable;
      if ((event.metaKey || event.ctrlKey) && key === "k") {
        event.preventDefault();
        this.focusSearch();
      } else if (key === "/" && !typing) {
        event.preventDefault();
        this.focusSearch();
      }
    },
  },
};
</script>
