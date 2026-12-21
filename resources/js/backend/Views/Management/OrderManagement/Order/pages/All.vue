<template>
  <div class="crud-page">
    <page-header :title="pageTitle" :subtitle="`Browse, search and manage ${pluralLower}.`">
      <template #actions>
        <all-page-header-actions />
      </template>
    </page-header>

    <div class="segmented mb-3" role="tablist" aria-label="Filter by order status">
      <router-link
        v-for="tab in order_tabs"
        :key="tab.value"
        class="segmented-item"
        :class="{ 'is-active': tab.value === order_status }"
        role="tab"
        :aria-selected="tab.value === order_status ? 'true' : 'false'"
        :to="{ name: `All${setup.route_prefix}`, query: tab.value ? { order_status: tab.value } : {} }"
      >
        <i :class="tab.icon" aria-hidden="true"></i> {{ tab.label }}
      </router-link>
    </div>

    <div class="card crud-card">
      <all-page-toolbar />
      <bulk-bar />

      <div class="table-responsive table_responsive card_body_fixed_height">
        <table class="table table-hover crud-table">
          <thead>
            <table-head />
          </thead>
          <tbody v-if="all?.data?.length">
            <table-body :data="all.data" />
          </tbody>
          <tbody v-else-if="is_loading">
            <tr v-for="n in 6" :key="n" class="crud-skeleton-row">
              <td :colspan="columnCount"><span class="skeleton"></span></td>
            </tr>
          </tbody>
        </table>

        <empty-state
          v-if="!is_loading && !all?.data?.length"
          :icon="emptyState.icon"
          :title="emptyState.title"
          :text="emptyState.text"
        >
          <router-link
            v-if="emptyState.showCreate"
            :to="{ name: `Create${setup.route_prefix}` }"
            class="btn btn-primary btn-sm"
          >
            <i class="fa-solid fa-plus" aria-hidden="true"></i> New {{ singularLower }}
          </router-link>
        </empty-state>
      </div>

      <div v-if="all?.total" class="card-footer crud-footer">
        <pagination
          :data="all"
          :set_page="set_page"
          :get_data="get_all"
          :set_paginate="set_paginate"
        />
      </div>
    </div>

    <!-- Drawers & modals -->
    <export-loader />
    <quick-view />
    <filter-data />
    <import-modal />
  </div>
</template>

<script>
import { mapActions, mapState } from "pinia";
import setup from "../setup";
import { store as data_store } from "../store";
import { auth_store } from "@/GlobalStore/auth_store";
import { humanize, pluralize } from "@/shared/helpers/humanize";

// Shared list-page building blocks (resources/js/backend/shared/components)
import TableHead from "@/shared/components/all_data_page/TableHead.vue";
import TableBody from "@/shared/components/all_data_page/TableBody.vue";
import AllPageToolbar from "@/shared/components/all_data_page/AllPageToolbar.vue";
import AllPageHeaderActions from "@/shared/components/all_data_page/AllPageHeaderActions.vue";
import BulkBar from "@/shared/components/all_data_page/BulkBar.vue";
import FilterData from "@/shared/components/canvas/FilterData.vue";
import ImportModal from "@/shared/components/canvas/ImportModal.vue";
import QuickView from "@/shared/components/canvas/QuickView.vue";
import ExportLoader from "@/shared/components/canvas/ExportLoader.vue";

export default {
  components: {
    TableHead,
    TableBody,
    AllPageToolbar,
    AllPageHeaderActions,
    BulkBar,
    FilterData,
    ImportModal,
    QuickView,
    ExportLoader,
  },

  // Shared components read the module's setup and store from here.
  provide() {
    return {
      moduleSetup: this.setup,
      dataStoreConstructor: data_store,
    };
  },

  data: () => ({
    setup,
    order_tabs: [
      { value: "", label: "All orders", icon: "fa-solid fa-list" },
      { value: "pending", label: "Pending", icon: "fa-regular fa-clock" },
      { value: "confirmed", label: "Confirmed", icon: "fa-solid fa-check" },
      { value: "processing", label: "Processing", icon: "fa-solid fa-gear" },
      { value: "shipped", label: "Shipped", icon: "fa-solid fa-truck" },
      { value: "delivered", label: "Delivered", icon: "fa-solid fa-circle-check" },
      { value: "cancelled", label: "Cancelled", icon: "fa-solid fa-circle-xmark" },
      { value: "returned", label: "Returned", icon: "fa-solid fa-rotate-left" },
    ],
  }),

  created: async function () {
    await this.filter_by_order_status();
  },

  watch: {
    order_status() {
      if (this.$route.name === `All${this.setup.route_prefix}`) this.filter_by_order_status();
    },
  },

  methods: {
    ...mapActions(data_store, ["get_all", "set_page", "set_paginate", "set_filter_criteria"]),

    // The status lives in the URL (?order_status=pending), so it can be linked to
    async filter_by_order_status() {
      this.set_filter_criteria({ order_status: this.order_status });
      this.set_page(1);
      await this.get_all();
    },
  },

  computed: {
    ...mapState(data_store, ["all", "status", "search_key", "is_loading"]),

    order_status() {
      return this.$route.query.order_status || "";
    },
    singularLower() {
      return humanize(this.setup.prefix).toLowerCase();
    },
    pluralLower() {
      return pluralize(humanize(this.setup.prefix)).toLowerCase();
    },
    pageTitle() {
      return this.setup.list_page_title || pluralize(humanize(this.setup.prefix));
    },
    columnCount() {
      return (this.setup.table_header_data?.length || 0) + 2;
    },
    canCreate() {
      if (!this.$router.hasRoute(`Create${this.setup.route_prefix}`)) return false;
      const slug = this.setup.permission_slugs?.create;
      return !slug || auth_store().has_permission(slug);
    },
    emptyState() {
      if (this.search_key) {
        return {
          icon: "fa-solid fa-magnifying-glass",
          title: "No matching results",
          text: `No ${this.pluralLower} match “${this.search_key}”. Try another search or clear the filters.`,
        };
      }
      if (this.status === "inactive") {
        return {
          icon: "fa-regular fa-circle-pause",
          title: `No inactive ${this.pluralLower}`,
          text: `Deactivated ${this.pluralLower} will be listed here.`,
        };
      }
      if (this.status === "trashed" || this.status === "trased") {
        return {
          icon: "fa-regular fa-trash-can",
          title: "Trash is empty",
          text: `Deleted ${this.pluralLower} show up here and can be restored.`,
        };
      }
      return {
        icon: "fa-regular fa-folder-open",
        title: `No ${this.pluralLower} yet`,
        text: `Create your first ${this.singularLower} to get started.`,
        showCreate: this.canCreate,
      };
    },
  },
};
</script>
