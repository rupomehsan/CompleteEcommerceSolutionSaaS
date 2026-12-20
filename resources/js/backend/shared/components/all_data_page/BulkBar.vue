<template>
  <div v-if="count" class="bulk-bar" role="region" aria-label="Bulk actions">
    <span>
      <span class="bulk-bar-count">{{ count }}</span>
      {{ count === 1 ? "item" : "items" }} selected
    </span>
    <div class="bulk-bar-actions">
      <export-selected />
      <bulk-actions />
      <button type="button" class="btn btn-ghost btn-sm" @click="clear">
        <i class="fa-solid fa-xmark" aria-hidden="true"></i> Clear
      </button>
    </div>
  </div>
</template>

<script>
import BulkActions from "./action_buttons/BulkActions.vue";
import ExportSelected from "./action_buttons/ExportSelected.vue";

/** Appears above the table while rows are selected. */
export default {
  components: { BulkActions, ExportSelected },
  inject: ["dataStoreConstructor"],
  computed: {
    store() {
      return this.dataStoreConstructor();
    },
    count() {
      return Array.isArray(this.store.selected) ? this.store.selected.length : 0;
    },
  },
  methods: {
    clear() {
      this.store.clear_selected();
    },
  },
};
</script>
