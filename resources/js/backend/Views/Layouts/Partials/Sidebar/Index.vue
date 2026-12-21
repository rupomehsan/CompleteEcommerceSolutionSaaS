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
        <!-- Platform owner (main domain): never mixed with a shop's menu -->
        <template v-if="is_platform">
          <li v-show="!sidebar.searching.value" class="sb-section">Platform</li>
          <side-bar-single-menu
            :icon="`fa-solid fa-gauge-high`"
            :menu_title="`Dashboard`"
            :route_name="`adminDashboard`"
          />
          <side-bar-single-menu
            :icon="`fa-solid fa-store`"
            :menu_title="`Shops`"
            :route_name="`AllPlatformShop`"
          />
          <side-bar-single-menu
            :icon="`fa-solid fa-file-invoice`"
            :menu_title="`Invoices & payments`"
            :route_name="`AllPlatformInvoice`"
          />
          <side-bar-single-menu
            :icon="`fa-solid fa-box-open`"
            :menu_title="`Plans`"
            :route_name="`AllPlatformPlan`"
          />
          <side-bar-single-menu
            :icon="`fa-solid fa-clipboard-list`"
            :menu_title="`Audit log`"
            :route_name="`AllPlatformAuditLog`"
          />
        </template>

        <template v-else>
        <li v-show="!sidebar.searching.value" class="sb-section">Overview</li>

        <side-bar-single-menu
          permission="dashboard-view"
          :icon="`fa-solid fa-gauge-high`"
          :menu_title="`Dashboard`"
          :route_name="`adminDashboard`"
        />

        <!-- Shop modules. A module closed in the current package is hidden by has_permission(). -->
        <li v-show="!sidebar.searching.value" class="sb-section">Shop</li>

        <side-bar-single-menu
          permission="order-view"
          :icon="`fa-solid fa-receipt`"
          :menu_title="`Orders`"
          :route_name="`AllOrder`"
        />
        <side-bar-single-menu
          v-if="isBasic"
          permission="product-edit"
          :icon="`fa-solid fa-box`"
          :menu_title="`Product`"
          :route_name="`SingleProduct`"
        />
        <side-bar-single-menu
          v-if="isBasic"
          permission="product-category-view"
          :icon="`fa-regular fa-folder`"
          :menu_title="`Categories`"
          :route_name="`AllProductCategory`"
        />
        <side-bar-single-menu
          v-if="isBasic"
          permission="attribute-view"
          :icon="`fa-solid fa-tags`"
          :menu_title="`Attributes`"
          :route_name="`AllAttribute`"
        />
        <side-bar-drop-down-menus
          v-if="!isBasic"
          :icon="`fa-solid fa-boxes-stacked`"
          :menu_title="`Products`"
          :menus="[
            {
              route_name: `AllProduct`,
              title: `Products`,
              icon: `fa-solid fa-box`,
              permission: 'product-view',
            },
            {
              route_name: `AllProductCategory`,
              title: `Categories`,
              icon: `fa-regular fa-folder`,
              permission: 'product-category-view',
            },
            {
              route_name: `AllAttribute`,
              title: `Attributes`,
              icon: `fa-solid fa-tags`,
              permission: 'attribute-view',
            },
          ]"
        />
        <side-bar-single-menu
          permission="customer-view"
          :icon="`fa-solid fa-address-book`"
          :menu_title="`Customers`"
          :route_name="`AllCustomer`"
        />
        <side-bar-single-menu
          permission="review-view"
          :icon="`fa-regular fa-star`"
          :menu_title="`Reviews`"
          :route_name="`AllReview`"
        />
        <side-bar-single-menu
          permission="promo-code-view"
          :icon="`fa-solid fa-ticket`"
          :menu_title="`Promo codes`"
          :route_name="`AllPromoCode`"
        />
        <side-bar-single-menu
          permission="delivery-area-view"
          :icon="`fa-solid fa-truck`"
          :menu_title="`Delivery areas`"
          :route_name="`AllDeliveryArea`"
        />

        <li v-show="!sidebar.searching.value" class="sb-section">Website</li>

        <side-bar-single-menu
          permission="content-management-setting-view"
          :icon="`fa-solid fa-layer-group`"
          :menu_title="`Website content`"
          :route_name="`WebsiteContentManagement`"
        />
        <side-bar-drop-down-menus
          v-if="!isBasic"
          :icon="`fa-solid fa-layer-group`"
          :menu_title="`Home page`"
          :menus="[
            {
              route_name: `AllHeroSection`,
              title: `Hero section`,
              icon: `fa-regular fa-image`,
              permission: 'hero-section-view',
            },
            {
              route_name: `AllBanner`,
              title: `Banners`,
              icon: `fa-solid fa-panorama`,
              permission: 'banner-view',
            },
            {
              route_name: `AllBenefitCard`,
              title: `Benefit cards`,
              icon: `fa-solid fa-award`,
              permission: 'benefit-card-view',
            },
            {
              route_name: `AllHowItWorksStep`,
              title: `How it works`,
              icon: `fa-solid fa-list-ol`,
              permission: 'how-it-works-step-view',
            },
            {
              route_name: `AllTestimonial`,
              title: `Testimonials`,
              icon: `fa-regular fa-comment`,
              permission: 'testimonial-view',
            },
          ]"
        />
        <side-bar-single-menu
          v-if="!isBasic"
          permission="f-a-q-view"
          :icon="`fa-regular fa-circle-question`"
          :menu_title="`FAQ`"
          :route_name="`AllFAQ`"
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

        <!-- SaaS: billing, shop setup, custom domain -->
        <li
          v-if="has_permission('billing-manage') || has_permission('settings-edit')"
          v-show="!sidebar.searching.value"
          class="sb-section"
        >
          My shop
        </li>

        <side-bar-single-menu
          permission="billing-manage"
          :icon="`fa-regular fa-credit-card`"
          :menu_title="`বিলিং ও প্ল্যান`"
          :route_name="`SaasBilling`"
        />
        <side-bar-single-menu
          permission="settings-edit"
          :icon="`fa-regular fa-flag`"
          :menu_title="`শপ সেটআপ`"
          :route_name="`SaasOnboarding`"
        />
        <side-bar-single-menu
          permission="settings-edit"
          :icon="`fa-solid fa-globe`"
          :menu_title="`কাস্টম ডোমেইন`"
          :route_name="`SaasDomains`"
        />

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

        </template>

        <li v-if="sidebar.searching.value && !sidebar.hasResults.value" class="sb-empty">
          <i class="fa-regular fa-face-meh" aria-hidden="true"></i>
          No menu items match “{{ sidebar.state.query.trim() }}”.
        </li>
      </ul>
    </nav>

    <!-- Signed-in user -->
    <div class="sb-footer">
      <router-link :to="{ name: is_platform ? 'adminDashboard' : 'AdminProfileSettings' }" class="sb-user" :title="auth_info.name">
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
import { is_platform } from "../../../../utils/context.js";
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
      is_platform,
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
    /** Basic sells one product and edits its landing page as a whole. */
    isBasic() {
      return this.auth_info?.package?.key === "basic";
    },
    brandName() {
      if (is_platform) return "Platform";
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
