<template>
  <select
    v-if="(canEdit || canDelete) && selected.length > 0"
    v-model="action"
    class="form-select form-select-sm bulk-action-select"
    aria-label="Bulk action"
    @change="run"
  >
    <option value="" disabled>Bulk action…</option>
    <template v-if="canEdit">
      <option value="active">Mark active</option>
      <option value="inactive">Mark inactive</option>
    </template>
    <template v-if="canDelete">
      <option value="soft_delete">Move to trash</option>
      <option value="restore">Restore</option>
      <option value="destroy">Delete permanently</option>
    </template>
  </select>
</template>

<script>
import { auth_store } from "@/GlobalStore/auth_store";

const LABELS = {
  active: "mark as active",
  inactive: "mark as inactive",
  soft_delete: "move to trash",
  restore: "restore",
  destroy: "permanently delete",
};

export default {
  inject: ["dataStoreConstructor", "moduleSetup"],
  data: () => ({ action: "" }),
  computed: {
    store() {
      return this.dataStoreConstructor();
    },
    selected() {
      return Array.isArray(this.store.selected) ? this.store.selected : [];
    },
    canEdit() {
      const slug = this.moduleSetup?.permission_slugs?.edit;
      if (!slug) return true;
      return auth_store().has_permission(slug);
    },
    canDelete() {
      const slug = this.moduleSetup?.permission_slugs?.delete;
      if (!slug) return true;
      return auth_store().has_permission(slug);
    },
  },
  methods: {
    async run() {
      const action = this.action;
      if (!action) return;
      const count = this.selected.length;
      const confirmed = await window.s_confirm(
        `Are you sure you want to ${LABELS[action] || action} ${count} ${count === 1 ? "item" : "items"}?`
      );
      if (!confirmed) {
        this.action = "";
        return;
      }

      const store = this.store;
      const ids = this.selected.map((item) => item.id || item.slug);
      store.set_only_latest_data(true);
      try {
        const response = await store.bulk_action(action, ids);
        if (response?.data?.status === "success") {
          await store.get_all();
          store.clear_selected();
          window.s_alert(`${count} ${count === 1 ? "item" : "items"} updated`);
        } else {
          window.s_warning(response?.data?.message || "Action failed");
        }
      } finally {
        store.set_only_latest_data(false);
        this.action = "";
      }
    },
  },
};
</script>
