<template>
  <div class="crud-toolbar">
    <div class="segmented" role="tablist" aria-label="Filter by status">
      <button
        v-for="tab in tabs"
        :key="tab.value"
        type="button"
        role="tab"
        class="segmented-item"
        :class="{ 'is-active': isCurrent(tab.value) }"
        :aria-selected="isCurrent(tab.value) ? 'true' : 'false'"
        @click="changeStatus(tab.value)"
      >
        <i :class="tab.icon" aria-hidden="true"></i>
        {{ tab.label }}
        <span class="segmented-count">{{ formatCount(tab.count) }}</span>
      </button>
    </div>

    <div class="crud-toolbar-actions">
      <div class="search-field">
        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
        <input
          v-model="search"
          type="text"
          class="form-control"
          :placeholder="`Search ${entity}…`"
          :aria-label="`Search ${entity}`"
          autocomplete="off"
          @input="queueSearch"
          @keydown.esc="clearSearch"
        />
        <button v-if="search" type="button" class="search-clear" aria-label="Clear search" @click="clearSearch">
          <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
      </div>

      <button
        type="button"
        class="btn btn-light btn-icon"
        title="Reload"
        aria-label="Reload"
        :disabled="store.is_loading"
        @click="reload"
      >
        <i class="fa-solid fa-rotate-right" :class="{ 'fa-spin': store.is_loading }" aria-hidden="true"></i>
      </button>

      <button type="button" class="btn btn-light" @click="store.set_show_filter_canvas(true)">
        <i class="fa-solid fa-sliders" aria-hidden="true"></i>
        Filters
        <span v-if="activeFilters" class="crud-filter-count">{{ activeFilters }}</span>
      </button>
    </div>
  </div>
</template>

<script>
import { auth_store } from "@/GlobalStore/auth_store";
import { entityLabel } from "../../helpers/humanize";

/**
 * List toolbar for generated CRUD pages: status tabs (with counts), search,
 * reload and the filter drawer. Reads the module store/setup provided by All.vue.
 */
export default {
  inject: ["dataStoreConstructor", "moduleSetup"],

  data: () => ({
    search: "",
    timer: null,
  }),

  computed: {
    store() {
      return this.dataStoreConstructor();
    },
    entity() {
      return entityLabel(this.moduleSetup?.prefix || "records");
    },
    canDelete() {
      const slug = this.moduleSetup?.permission_slugs?.delete;
      return !slug || auth_store().has_permission(slug);
    },
    tabs() {
      const tabs = [
        { value: "active", label: "Active", icon: "fa-regular fa-circle-check", count: this.store.active_data_count },
        { value: "inactive", label: "Inactive", icon: "fa-regular fa-circle-pause", count: this.store.inactive_data_count },
      ];
      if (this.canDelete) {
        tabs.push({
          value: "trashed",
          label: "Trash",
          icon: "fa-regular fa-trash-can",
          count: this.store.trashed_data_count ?? this.store.trased_data_count,
        });
      }
      return tabs;
    },
    activeFilters() {
      let count = 0;
      if (this.store.start_date) count += 1;
      if (this.store.end_date) count += 1;
      if (this.store.sort_by_col && this.store.sort_by_col !== "id") count += 1;
      if (this.store.sort_type && this.store.sort_type !== "DESC") count += 1;
      return count;
    },
  },

  created() {
    this.search = this.store.search_key || "";
  },

  beforeUnmount() {
    clearTimeout(this.timer);
  },

  methods: {
    isCurrent(value) {
      const status = this.store.status === "trased" ? "trashed" : this.store.status;
      return status === value;
    },

    formatCount(count) {
      const n = Number(count);
      return Number.isFinite(n) ? new Intl.NumberFormat().format(n) : "0";
    },

    async fetch() {
      this.store.set_only_latest_data(true);
      try {
        await this.store.get_all();
      } finally {
        this.store.set_only_latest_data(false);
      }
    },

    async changeStatus(value) {
      if (this.isCurrent(value)) return;
      this.store.set_status(value);
      this.store.set_page(1);
      this.store.clear_selected();
      await this.fetch();
    },

    queueSearch() {
      clearTimeout(this.timer);
      this.timer = setTimeout(() => this.runSearch(), 400);
    },

    async runSearch() {
      this.store.search_key = this.search.trim();
      this.store.set_page(1);
      await this.fetch();
    },

    clearSearch() {
      if (!this.search) return;
      this.search = "";
      clearTimeout(this.timer);
      this.runSearch();
    },

    reload() {
      this.fetch();
    },
  },
};
</script>
