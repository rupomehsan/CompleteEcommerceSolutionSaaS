<template>
  <div class="crud-page">
    <page-header :title="title" :subtitle="subtitle">
      <template #actions>
        <button type="button" class="btn btn-light btn-sm" title="Export everything in this list as CSV" :disabled="!data.total || exporting" @click="exportAll">
          <i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i> Export
        </button>
        <slot name="actions" />
      </template>
    </page-header>

    <div class="card crud-card">
      <div class="crud-toolbar">
        <div v-if="tabs.length" class="segmented" role="tablist" aria-label="Filter">
          <button
            v-for="tab in tabs"
            :key="tab.value"
            type="button"
            role="tab"
            class="segmented-item"
            :class="{ 'is-active': tab.value === current }"
            :aria-selected="tab.value === current ? 'true' : 'false'"
            @click="setTab(tab.value)"
          >
            <i v-if="tab.icon" :class="tab.icon" aria-hidden="true"></i>
            {{ tab.label }}
            <span class="segmented-count">{{ count(tab.value) }}</span>
          </button>
        </div>
        <span v-else></span>

        <div class="crud-toolbar-actions">
          <div class="search-field">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <input
              v-model="search"
              type="text"
              class="form-control"
              :placeholder="searchPlaceholder"
              :aria-label="searchPlaceholder"
              autocomplete="off"
              @input="queueSearch"
              @keydown.esc="clearSearch"
            />
            <button v-if="search" type="button" class="search-clear" aria-label="Clear search" @click="clearSearch">
              <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
          </div>
          <button type="button" class="btn btn-light btn-icon" title="Reload" aria-label="Reload" :disabled="loading" @click="load()">
            <i class="fa-solid fa-rotate-right" :class="{ 'fa-spin': loading }" aria-hidden="true"></i>
          </button>
        </div>
      </div>

      <div v-if="selected.length" class="bulk-bar" role="region" aria-label="Bulk actions">
        <span><span class="bulk-bar-count">{{ selected.length }}</span> {{ selected.length === 1 ? "item" : "items" }} selected</span>
        <div class="bulk-bar-actions">
          <button type="button" class="btn btn-light btn-sm" @click="exportSelected"><i class="fa-solid fa-file-export" aria-hidden="true"></i> Export selected</button>
          <select v-if="bulk.length" class="form-select form-select-sm bulk-action-select" aria-label="Bulk action" :disabled="working" @change="runBulk($event)">
            <option value="">{{ working ? "Working…" : "Bulk action…" }}</option>
            <option v-for="action in bulk" :key="action.value" :value="action.value">{{ action.label }}</option>
          </select>
          <button type="button" class="btn btn-ghost btn-sm" @click="selected = []"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Clear</button>
        </div>
      </div>

      <div class="table-responsive table_responsive card_body_fixed_height">
        <table class="table table-hover crud-table">
          <thead>
            <tr>
              <th class="col-check">
                <input type="checkbox" class="form-check-input" aria-label="Select all rows on this page" :disabled="!rows.length" :checked="allSelected" :indeterminate.prop="someSelected" @change="selectPage($event.target.checked)" />
              </th>
              <th class="col-index">#</th>
              <th v-for="column in columns" :key="column.key">{{ column.label }}</th>
              <th v-if="$slots.menu" class="col-actions"><span class="sr-only">Actions</span></th>
            </tr>
          </thead>
          <tbody v-if="rows.length">
            <tr v-for="(row, index) in rows" :key="row.id" class="table_rows" :class="{ 'is-selected': isSelected(row) }">
              <td class="col-check"><input type="checkbox" class="form-check-input" aria-label="Select row" :checked="isSelected(row)" @change="toggle(row, $event.target.checked)" /></td>
              <td class="col-index">{{ (data.from || 1) + index }}</td>
              <td v-for="column in columns" :key="column.key" :class="column.class">
                <slot :name="column.key" :row="row">{{ row[column.key] ?? "—" }}</slot>
              </td>
              <td v-if="$slots.menu" class="col-actions">
                <ui-dropdown floating align="end" menu-class="row-actions-menu">
                  <template #trigger="{ open }">
                    <button type="button" class="row-action-btn" :class="{ 'is-open': open }" aria-label="Row actions" title="Actions">
                      <i class="fa-solid fa-ellipsis" aria-hidden="true"></i>
                    </button>
                  </template>
                  <slot name="menu" :row="row" />
                </ui-dropdown>
              </td>
            </tr>
          </tbody>
          <tbody v-else-if="loading">
            <tr v-for="n in 6" :key="n" class="crud-skeleton-row">
              <td :colspan="columns.length + 3"><span class="skeleton"></span></td>
            </tr>
          </tbody>
        </table>

        <empty-state
          v-if="!loading && !rows.length"
          :icon="search ? 'fa-solid fa-magnifying-glass' : 'fa-regular fa-folder-open'"
          :title="search ? 'No matching results' : 'Nothing here yet'"
          :text="search ? `Nothing matches “${search}”.` : emptyText"
        />
      </div>

      <div v-if="data.total" class="card-footer crud-footer">
        <pagination :data="data" :set_page="(p) => (page = p)" :set_paginate="(n) => (limit = n)" :get_data="load" />
      </div>
    </div>

    <export-loader />
  </div>
</template>

<script>
import api, { errorMessage } from "../api.js";
import CsvBuilder from "@/shared/helpers/filify";
import { startExportProgress, stopExportProgress, updateExportProgress } from "@/shared/helpers/export_progress";
import ExportLoader from "@/shared/components/canvas/ExportLoader.vue";

/**
 * List page of the platform owner. Same markup and classes as the shop admin's
 * generated All.vue, but on the platform API (its own token and base URL).
 *
 *   <list-page title="Shops" endpoint="tenants" :columns="[{ key: 'name', label: 'Shop' }]" :tabs="…">
 *     <template #name="{ row }">…</template>      one slot per column key
 *     <template #menu="{ row }">…</template>      items of the ⋯ menu
 *   </list-page>
 *
 * Every table gets row selection and CSV export. A column exports row[key]; give it
 * `csv: (row) => …` when the cell shows something else.
 *
 * Bulk: [{ value, label, question }] adds a "Bulk action" select. The rows' ids go to
 * POST {endpoint}/bulk, which answers { done, skipped }.
 *
 * Tabs: [{ value, label, icon }]; "" means all. The value is sent as `tabParam`
 * (default "status") and its number comes from `counts` in the response.
 */
export default {
  components: { ExportLoader },

  props: {
    title: { type: String, required: true },
    subtitle: { type: String, default: "" },
    endpoint: { type: String, required: true },
    columns: { type: Array, required: true },
    tabs: { type: Array, default: () => [] },
    bulk: { type: Array, default: () => [] },
    tab: { type: String, default: "" },
    params: { type: Function, default: (tab) => ({ status: tab || undefined }) },
    searchPlaceholder: { type: String, default: "Search…" },
    emptyText: { type: String, default: "New records will show up here." },
  },

  data() {
    return { data: {}, loading: true, search: "", page: 1, limit: 10, current: this.tab, timer: null, request: 0, selected: [], working: false, exporting: false };
  },

  computed: {
    rows() {
      return this.data.data || [];
    },
    allSelected() {
      return this.rows.length > 0 && this.rows.every(this.isSelected);
    },
    someSelected() {
      return !this.allSelected && this.rows.some(this.isSelected);
    },
    query() {
      return { search: this.search.trim() || undefined, ...this.params(this.current) };
    },
  },

  created() {
    this.load();
  },

  beforeUnmount() {
    clearTimeout(this.timer);
  },

  methods: {
    count(value) {
      const counts = this.data.counts || {};
      const number = value ? counts[value] : counts.all ?? Object.entries(counts).reduce((sum, [key, n]) => sum + (key === "review" ? 0 : Number(n)), 0);
      return new Intl.NumberFormat().format(Number(number) || 0);
    },

    async load() {
      const mine = ++this.request;
      this.loading = true;
      try {
        const { data } = await api.get(this.endpoint, {
          params: { page: this.page, limit: this.limit, ...this.query },
        });
        if (mine !== this.request) return; // a newer search is on its way
        this.data = data.data;
        // The last row of the last page was removed: step back
        if (!this.rows.length && this.page > 1 && data.data.last_page < this.page) {
          this.page = data.data.last_page;
          return this.load();
        }
      } catch (e) {
        window.s_alert(errorMessage(e), "error");
      } finally {
        if (mine === this.request) this.loading = false;
      }
    },

    setTab(value) {
      if (value === this.current) return;
      this.current = value;
      this.page = 1;
      this.selected = [];
      this.load();
    },

    /* Selection survives paging and searching, like in the shop admin. */
    isSelected(row) {
      return this.selected.some((s) => s.id === row.id);
    },
    toggle(row, on) {
      this.selected = on ? [...this.selected, row] : this.selected.filter((s) => s.id !== row.id);
    },
    selectPage(on) {
      const others = this.selected.filter((s) => !this.rows.some((row) => row.id === s.id));
      this.selected = on ? [...others, ...this.rows] : others;
    },

    async runBulk(event) {
      const action = this.bulk.find((a) => a.value === event.target.value);
      event.target.value = "";
      if (!action) return;
      const n = this.selected.length;
      if (!(await window.s_confirm(`${action.label}: ${n} ${n === 1 ? "item" : "items"}? ${action.question || ""}`))) return;

      this.working = true;
      try {
        const { data } = await api.post(`${this.endpoint}/bulk`, { action: action.value, ids: this.selected.map((row) => row.id) });
        const { done, skipped } = data.data;
        window.s_alert(skipped ? `${done} done, ${skipped} skipped` : `${done} done`, done ? "success" : "info");
        this.selected = [];
        await this.load();
      } catch (e) {
        window.s_alert(errorMessage(e), "error");
      } finally {
        this.working = false;
      }
    },

    save(rows) {
      new CsvBuilder(`${this.endpoint}-${new Date().toISOString().slice(0, 10)}.csv`)
        .setColumns(this.columns.map((column) => column.label))
        .addRows(rows.map((row) => this.columns.map((column) => (column.csv ? column.csv(row) : row[column.key]))))
        .exportFile();
    },
    exportSelected() {
      this.save(this.selected);
      this.selected = [];
    },
    /** The whole list with the current tab and search, not just this page. */
    async exportAll() {
      this.exporting = true;
      startExportProgress();
      try {
        const rows = [];
        for (let page = 1, last = 1; page <= last; page++) {
          const { data } = await api.get(this.endpoint, { params: { page, limit: 100, ...this.query } });
          rows.push(...data.data.data);
          last = data.data.last_page;
          updateExportProgress((100 * page) / last);
        }
        this.save(rows);
      } catch (e) {
        window.s_alert(errorMessage(e), "error");
      } finally {
        this.exporting = false;
        stopExportProgress();
      }
    },

    queueSearch() {
      clearTimeout(this.timer);
      this.timer = setTimeout(() => {
        this.page = 1;
        this.load();
      }, 400);
    },

    clearSearch() {
      if (!this.search) return;
      this.search = "";
      clearTimeout(this.timer);
      this.page = 1;
      this.load();
    },
  },
};
</script>
