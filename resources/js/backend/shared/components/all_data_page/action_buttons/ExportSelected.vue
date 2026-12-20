<template>
  <button
    v-if="selected.length"
    type="button"
    class="btn btn-light btn-sm"
    @click="export_selected_csv_handler(selected)"
  >
    <i class="fa-solid fa-file-export" aria-hidden="true"></i>
    Export selected
  </button>
</template>

<script>
import { inject, computed } from "vue";
import export_selected_csv from "../../../helpers/export_selected_csv";

export default {
  setup() {
    const moduleSetup = inject("moduleSetup");
    const dataStoreConstructor = inject("dataStoreConstructor");
    const store = dataStoreConstructor();

    return {
      moduleSetup,
      dataStoreConstructor,
      selected: computed(() => store.selected || []),
      export_selected_csv_handler(selected) {
        return export_selected_csv.call({ setup: moduleSetup }, selected);
      },
    };
  },
};
</script>
