<template>
  <button type="button" class="btn btn-light btn-sm" title="Export all records as CSV" @click="export_all_csv_handler()">
    <i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i>
    Export
  </button>
</template>

<script>
import { inject } from "vue";
import export_all_csv from "../../../helpers/export_all_csv";

export default {
  setup() {
    const moduleSetup = inject("moduleSetup");

    return {
      export_all_csv_handler() {
        return export_all_csv.call({ setup: moduleSetup });
      },
    };
  },
};
</script>
