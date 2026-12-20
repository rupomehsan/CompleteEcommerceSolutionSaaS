<template>
  <tr>
    <th class="col-check">
      <select-all />
    </th>
    <template v-for="(item, index) in moduleSetup.table_header_data" :key="index">
      <th :class="{ 'col-index': item === 'id' }">{{ headerLabel(item) }}</th>
    </template>
    <th class="col-actions"><span class="sr-only">Actions</span></th>
  </tr>
</template>

<script setup>
import { inject } from "vue";
import SelectAll from "./select_data/SelectAll.vue";
import { humanize } from "../../helpers/humanize";

// Provided by the module's All.vue
const moduleSetup = inject("moduleSetup");

const headerLabel = (key) => (key === "id" ? "#" : humanize(key));
</script>
