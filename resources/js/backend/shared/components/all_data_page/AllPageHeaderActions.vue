<template>
  <export-all />
  <import-button />
  <create />
</template>

<script>
import Create from "./action_buttons/Create.vue";
import ExportAll from "./action_buttons/ExportAll.vue";
import ImportButton from "./action_buttons/Import.vue";

/** Primary page actions for list pages (rendered inside <page-header #actions>). */
export default {
  components: { Create, ExportAll, ImportButton },
};
</script>
