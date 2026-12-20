<template>
  <button
    v-if="canImport"
    type="button"
    class="btn btn-light btn-sm"
    title="Import records from CSV"
    @click="set_import_csv_modal(true)"
  >
    <i class="fa-solid fa-file-arrow-up" aria-hidden="true"></i>
    Import
  </button>
</template>

<script>
import { inject, computed } from "vue";
import { auth_store } from "@/GlobalStore/auth_store";

export default {
  setup() {
    const dataStoreConstructor = inject("dataStoreConstructor");
    const moduleSetup = inject("moduleSetup");
    const store = dataStoreConstructor();
    const authStore = auth_store();

    const canImport = computed(() => {
      const slug = moduleSetup?.permission_slugs?.import;
      if (!slug) return true;
      return authStore.has_permission(slug);
    });

    return {
      canImport,
      set_import_csv_modal(value) {
        store.set_import_csv_modal(value);
      },
    };
  },
};
</script>
