<template>
  <div class="crud-page">
    <page-header title="Users" subtitle="Manage accounts, their roles and access.">
      <template #actions>
        <button type="button" class="btn btn-light btn-sm" @click="export_all_csv()">
          <i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i> Export
        </button>
        <button type="button" class="btn btn-light btn-sm" @click="import_csv_modal_show = true">
          <i class="fa-solid fa-file-arrow-up" aria-hidden="true"></i> Import
        </button>
        <router-link :to="{ name: `Create${setup.route_prefix}` }" class="btn btn-primary btn-sm">
          <i class="fa-solid fa-plus" aria-hidden="true"></i> New user
        </router-link>
      </template>
    </page-header>

    <div class="card crud-card">
      <!-- Toolbar -->
      <div class="crud-toolbar">
        <div class="segmented" role="tablist" aria-label="Filter by status">
          <button
            v-for="tab in statusTabs"
            :key="tab.value"
            type="button"
            role="tab"
            class="segmented-item"
            :class="{ 'is-active': isStatus(tab.value) }"
            :aria-selected="isStatus(tab.value) ? 'true' : 'false'"
            @click="change_status(tab.value)"
          >
            <i :class="tab.icon" aria-hidden="true"></i>
            {{ tab.label }}
            <span class="segmented-count">{{ tab.count || 0 }}</span>
          </button>
        </div>

        <div class="crud-toolbar-actions">
          <div class="search-field">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <input
              class="form-control"
              type="text"
              placeholder="Search users…"
              aria-label="Search users"
              autocomplete="off"
              :value="search_key"
              @input="set_search_key"
            />
          </div>
          <button type="button" class="btn btn-light btn-icon" title="Reload" aria-label="Reload" @click="get_all()">
            <i class="fa-solid fa-rotate-right" aria-hidden="true"></i>
          </button>
          <button type="button" class="btn btn-light" @click="set_show_filter_canvas(true)">
            <i class="fa-solid fa-sliders" aria-hidden="true"></i> Filters
          </button>
        </div>
      </div>

      <!-- Bulk actions -->
      <div v-if="selected?.length" class="bulk-bar" role="region" aria-label="Bulk actions">
        <span><span class="bulk-bar-count">{{ selected.length }}</span> selected</span>
        <div class="bulk-bar-actions">
          <button type="button" class="btn btn-light btn-sm" @click="export_selected_csv(selected)">
            <i class="fa-solid fa-file-export" aria-hidden="true"></i> Export selected
          </button>
          <select class="form-select form-select-sm bulk-action-select" aria-label="Bulk action" @change="bulkActions">
            <option value="" disabled selected>Bulk action…</option>
            <option value="active">Mark active</option>
            <option value="inactive">Mark inactive</option>
            <option value="soft_delete">Move to trash</option>
            <option value="restore">Restore</option>
            <option value="destroy">Delete permanently</option>
          </select>
          <button type="button" class="btn btn-ghost btn-sm" @click="clear_selected()">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i> Clear
          </button>
        </div>
      </div>

      <!-- Table -->
      <div class="table-responsive table_responsive card_body_fixed_height">
        <table class="table table-hover crud-table">
          <thead>
            <tr>
              <th class="col-check">
                <input
                  class="form-check-input select_all_checkbox"
                  type="checkbox"
                  aria-label="Select all users on this page"
                  :checked="isAllSelected"
                  @change="($event) => set_all_item_selected($event)"
                />
              </th>
              <th class="col-index">#</th>
              <th>User</th>
              <th>Role</th>
              <th>Status</th>
              <th>Joined</th>
              <th class="col-actions"><span class="sr-only">Actions</span></th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="(item, index) in all?.data"
              :key="item.id"
              :class="[`table_rows table_row_${item.id}`, { 'is-selected': isSelected(item) }]"
            >
              <td class="col-check">
                <input
                  class="form-check-input"
                  type="checkbox"
                  aria-label="Select user"
                  :checked="isSelected(item)"
                  @change="set_item_selected(item, $event)"
                />
              </td>
              <td class="col-index">{{ (all?.from || 1) + index }}</td>
              <td>
                <div class="d-flex align-items-center gap-3">
                  <user-avatar :src="item.image" :name="item.name" :size="34" />
                  <div class="min-w-0">
                    <router-link
                      v-if="item.slug"
                      :to="{ name: `Details${setup.route_prefix}`, params: { id: item.slug } }"
                      class="cell-strong d-block"
                    >{{ item.name || "Unnamed" }}</router-link>
                    <span v-else class="cell-strong d-block">{{ item.name || "Unnamed" }}</span>
                    <span class="cell-muted fs-xs">{{ item.email }}</span>
                  </div>
                </div>
              </td>
              <td class="cell-muted">{{ item.role?.name || "—" }}</td>
              <td>
                <span class="status-badge" :class="item.status === 'active' ? 'is-success' : 'is-warning'">
                  {{ item.status || "unknown" }}
                </span>
              </td>
              <td class="cell-muted">{{ formatDate(item.created_at) }}</td>
              <td class="col-actions">
                <ui-dropdown floating align="end" menu-class="row-actions-menu">
                  <template #trigger="{ open }">
                    <button type="button" class="row-action-btn" :class="{ 'is-open': open }" aria-label="Row actions">
                      <i class="fa-solid fa-ellipsis" aria-hidden="true"></i>
                    </button>
                  </template>
                  <router-link
                    class="dropdown-item"
                    :to="{ name: `Details${setup.route_prefix}`, params: { id: item.slug } }"
                  >
                    <i class="fa-regular fa-eye" aria-hidden="true"></i> View details
                  </router-link>
                  <router-link
                    class="dropdown-item"
                    :to="{ name: `Edit${setup.route_prefix}`, params: { id: item.slug } }"
                  >
                    <i class="fa-regular fa-pen-to-square" aria-hidden="true"></i> Edit
                  </router-link>
                  <button v-if="item.status == 'active'" type="button" class="dropdown-item" @click="updateStatus(item)">
                    <i class="fa-regular fa-circle-pause" aria-hidden="true"></i> Mark inactive
                  </button>
                  <button v-if="item.status == 'inactive'" type="button" class="dropdown-item" @click="updateStatus(item)">
                    <i class="fa-regular fa-circle-check" aria-hidden="true"></i> Mark active
                  </button>
                  <div class="dropdown-divider"></div>
                  <button v-if="!is_trashed_data" type="button" class="dropdown-item" @click="softDelete(item)">
                    <i class="fa-regular fa-trash-can" aria-hidden="true"></i> Move to trash
                  </button>
                  <button v-if="is_trashed_data" type="button" class="dropdown-item" @click="restore_data(item)">
                    <i class="fa-solid fa-rotate-left" aria-hidden="true"></i> Restore
                  </button>
                  <button type="button" class="dropdown-item is-danger" @click="destroy_data(item)">
                    <i class="fa-solid fa-trash" aria-hidden="true"></i> Delete permanently
                  </button>
                </ui-dropdown>
              </td>
            </tr>
          </tbody>
        </table>

        <empty-state
          v-if="!all?.data?.length"
          :icon="search_key ? 'fa-solid fa-magnifying-glass' : 'fa-regular fa-user'"
          :title="search_key ? 'No matching users' : is_trashed_data ? 'Trash is empty' : 'No users here yet'"
          :text="search_key ? 'Try another search or clear the filters.' : 'Users will be listed here once they are created.'"
        />
      </div>

      <div v-if="all?.total" class="card-footer crud-footer">
        <pagination :data="all" :set_page="set_page" :get_data="get_all" :set_paginate="set_paginate" />
      </div>
    </div>

    <export-loader />

    <!-- Filters -->
    <Teleport to="body">
      <Transition name="fade">
        <div v-if="show_filter_canvas" class="ui-drawer-backdrop" @click="set_show_filter_canvas(false)"></div>
      </Transition>
      <Transition name="drawer">
        <aside v-if="show_filter_canvas" class="ui-drawer" role="dialog" aria-modal="true" aria-labelledby="user-filter-title">
          <header class="ui-drawer-header">
            <div>
              <h2 id="user-filter-title" class="ui-drawer-title">Filters</h2>
              <p class="ui-drawer-subtitle">Narrow down and sort the list.</p>
            </div>
            <button type="button" class="btn btn-ghost btn-sm btn-icon" aria-label="Close filters" @click="set_show_filter_canvas(false)">
              <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
          </header>
          <div class="ui-drawer-body">
            <div class="filter-fields">
              <div>
                <span class="ui-drawer-label">Created between</span>
                <div class="filter-grid">
                  <div class="form-group">
                    <label for="user_start_date">From</label>
                    <input id="user_start_date" v-model="start_date" type="date" name="start_date" class="form-control" />
                  </div>
                  <div class="form-group">
                    <label for="user_end_date">To</label>
                    <input id="user_end_date" v-model="end_date" type="date" name="end_date" class="form-control" />
                  </div>
                </div>
              </div>
              <div>
                <span class="ui-drawer-label">Sorting</span>
                <div class="filter-grid">
                  <div class="form-group">
                    <label for="user_sort_col">Sort by</label>
                    <select id="user_sort_col" v-model="sort_by_col" class="form-select">
                      <option v-for="col in sort_by_cols" :key="col" :value="col">{{ col }}</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label for="user_sort_type">Order</label>
                    <select id="user_sort_type" v-model="sort_type" class="form-select">
                      <option value="DESC">Descending</option>
                      <option value="ASC">Ascending</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <footer class="ui-drawer-footer">
            <button type="button" class="btn btn-light" @click="reset_filters">
              <i class="fa-solid fa-rotate-left" aria-hidden="true"></i> Reset
            </button>
            <button type="button" class="btn btn-primary" @click="apply_filters">
              <i class="fa-solid fa-check" aria-hidden="true"></i> Apply filters
            </button>
          </footer>
        </aside>
      </Transition>
    </Teleport>

    <!-- Import -->
    <div v-if="import_csv_modal_show" class="modal-backdrop fade show"></div>
    <div
      class="modal fade"
      :class="`${import_csv_modal_show ? 'show d-block' : 'd-none'}`"
      role="dialog"
      aria-modal="true"
      aria-labelledby="user-import-title"
      @click.self="import_csv_modal_show = false"
    >
      <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" @submit.prevent="FileUploadHandler">
          <div class="modal-header">
            <div class="d-flex align-items-center gap-3">
              <span class="icon-tile tone-primary"><i class="fa-solid fa-file-arrow-up" aria-hidden="true"></i></span>
              <div>
                <h5 id="user-import-title" class="modal-title">Import users</h5>
                <p class="card-subtitle mb-0">Upload a CSV file to add users in bulk.</p>
              </div>
            </div>
            <button type="button" class="close" aria-label="Close" @click="import_csv_modal_show = false">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label for="user_csv_file">CSV file</label>
              <input id="user_csv_file" type="file" name="file" class="form-control" accept=".csv" required />
            </div>
            <div class="alert alert-info mb-0">
              <i class="fa-solid fa-circle-info mt-1" aria-hidden="true"></i>
              <div>
                Columns must match the user fields.
                <button type="button" class="btn btn-link btn-xs p-0 align-baseline" @click="export_demo_csv">
                  Download the sample CSV
                </button>
                to start from a template.
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" @click="import_csv_modal_show = false">Cancel</button>
            <button type="submit" class="btn btn-primary">
              <i class="fa-solid fa-upload" aria-hidden="true"></i> Import
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
/** plugins */
import { mapActions, mapWritableState } from "pinia";
import setup from "../setup";
import { store as data_store } from "../store";
import export_all_csv from "../helpers/export_all_csv";
import export_selected_csv from "../helpers/export_selected_csv";
import export_demo_csv from "../helpers/export_demo_csv";
import debounce from "../helpers/debounce";
import ExportLoader from "@/shared/components/canvas/ExportLoader.vue";

const dateFormat = new Intl.DateTimeFormat(undefined, { dateStyle: "medium" });

export default {
  components: { ExportLoader },

  data: () => ({
    setup,
    is_trashed_data: false,
    import_csv_modal_show: false,
  }),
  created: async function () {
    this.is_trashed_data = ["trashed", "trased"].includes(this.status);
    await this.get_all();
  },
  methods: {
    export_all_csv,
    export_selected_csv,
    export_demo_csv,
    ...mapActions(data_store, [
      "get_all",
      `restore`,
      `soft_delete`,
      `update_status`,
      "destroy",
      "bulk_action",
      "clear_selected",
      "import_data",
      "set_show_filter_canvas",
      `set_only_latest_data`,
      `set_item`,
      "set_filter_criteria",
      "set_page",
      "set_status",
      "set_paginate",
    ]),

    formatDate(value) {
      const date = value ? new Date(value) : null;
      return date && !Number.isNaN(date.getTime()) ? dateFormat.format(date) : "—";
    },

    isStatus(value) {
      if (value === "trashed") return ["trashed", "trased"].includes(this.status);
      return this.status === value;
    },

    updateStatus: async function (item) {
      let action = item.status == "active" ? "deactivate" : "activate";
      let con = await window.s_confirm("Are you sure you want to " + action + " this user?");
      if (con) {
        this.set_item(item);
        this.set_only_latest_data(true);
        let response = await this.update_status();
        if (response.data.status === "success") {
          await this.get_all();
          window.s_alert(response.data?.message);
          this.set_only_latest_data(true);
        } else {
          window.s_warning(response.data?.message);
        }
      }
    },
    softDelete: async function (item) {
      let con = await window.s_confirm("Move this user to the trash?");
      if (con) {
        this.set_item(item);
        this.set_only_latest_data(true);

        let response = await this.soft_delete();
        if (response.data.status === "success") {
          await this.get_all();
          window.s_alert(response.data?.message);
          this.set_only_latest_data(true);
        } else {
          window.s_warning(response.data?.message);
        }
      }
    },
    restore_data: async function (item) {
      let con = await window.s_confirm("Restore this user?");
      if (con) {
        this.set_item(item);
        this.set_only_latest_data(true);
        let response = await this.restore();
        if (response.data.status === "success") {
          await this.get_all();
          window.s_alert(response.data?.message || "Restored successfully.");
          this.set_only_latest_data(true);
        } else {
          window.s_warning(response.data?.message);
        }
      }
    },

    destroy_data: async function (item) {
      let con = await window.s_confirm("Permanently delete this user? This can't be undone.");
      if (con) {
        this.set_item(item);
        this.set_only_latest_data(true);
        let response = await this.destroy();
        if (response.data.status === "success") {
          await this.get_all();
          window.s_alert("Permanently deleted.");
          this.set_only_latest_data(true);
        } else {
          window.s_warning(response.data?.message);
        }
      }
    },
    change_status: function (status = "active") {
      this.is_trashed_data = status == "trashed";
      this.set_only_latest_data(true);
      this.set_status(status);
      this.set_page(1);
      this.clear_selected();
      this.get_all();
      this.set_only_latest_data(true);
    },

    apply_filters: async function () {
      this.set_page(1);
      await this.get_all();
      this.set_show_filter_canvas(false);
    },
    reset_filters: async function () {
      this.start_date = "";
      this.end_date = "";
      this.sort_by_col = "id";
      this.sort_type = "DESC";
      this.set_page(1);
      await this.get_all();
    },

    set_all_item_selected(event) {
      this.selected = event.target.checked ? [...this.all.data] : [];
    },

    set_item_selected(item, event) {
      const isChecked = event.target.checked;
      const selectedItems = this.selected.filter((s) => s.id !== item.id);
      if (isChecked) selectedItems.push(item);
      this.selected = selectedItems;
    },
    isSelected(item) {
      return this.selected.some((selectedItem) => selectedItem.id === item.id);
    },

    bulkActions: async function (event) {
      let action = event.target.value;
      let con = await window.s_confirm(
        "Are you sure you want to apply “" + action.replace("_", " ") + "” to " + this.selected.length + " user(s)?"
      );
      if (con) {
        let selected_data = this.selected;
        selected_data = selected_data.map((item) => item.id);
        this.set_only_latest_data(true);
        let response = await this.bulk_action(action, selected_data);
        if (response.data.status === "success") {
          await this.get_all();
          this.clear_selected();
          this.set_only_latest_data(false);
          window.s_alert("Bulk action applied");
        } else {
          window.s_warning(response.data?.message);
        }
      }
      event.target.value = "";
    },

    FileUploadHandler: async function ($event) {
      let response = await this.import_data($event);
      if (response.data.status === "success") {
        await this.get_all();
        window.s_alert(response.data.message);
        this.set_only_latest_data(true);
        this.import_csv_modal_show = false;
      } else {
        window.s_warning(response.data?.message);
      }
    },

    set_search_key: debounce(async function (event) {
      let value = event.target.value;
      this.search_key = value;
      this.page = 1;

      this.only_latest_data = true;
      await this.get_all();
      this.only_latest_data = false;
    }, 500),
  },
  computed: {
    ...mapWritableState(data_store, [
      "all",
      "show_filter_canvas",
      "active_data_count",
      "inactive_data_count",
      "trashed_data_count",
      "status",
      "selected",
      "paginate",
      "sort_type",
      "sort_by_cols",
      "sort_by_col",
      "start_date",
      "end_date",
      "search_key",
      "page",
      "only_latest_data",
    ]),
    statusTabs() {
      return [
        { value: "active", label: "Active", icon: "fa-regular fa-circle-check", count: this.active_data_count },
        { value: "inactive", label: "Inactive", icon: "fa-regular fa-circle-pause", count: this.inactive_data_count },
        { value: "trashed", label: "Trash", icon: "fa-regular fa-trash-can", count: this.trashed_data_count },
      ];
    },
    isAllSelected() {
      return (
        this.all?.data?.length > 0 &&
        this.all.data?.every((item) =>
          this.selected.some((s) => s.id === item.id)
        )
      );
    },
  },
};
</script>
