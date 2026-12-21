<template>
  <label v-if="demos.length" class="tb-package" title="Open a package's admin panel in this tab">
    <i class="fa-solid fa-store" aria-hidden="true"></i>
    <select :value="''" aria-label="Switch to an admin panel" @change="$router.push({ name: 'AdminPlatformShop', params: { id: $event.target.value } })">
      <option value="" disabled>Switch admin panel</option>
      <option v-for="demo in demos" :key="demo.id" :value="demo.id">{{ demo.label }}</option>
    </select>
  </label>
</template>

<script setup>
import { ref } from "vue";
import api from "../../../Management/Platform/api.js";

/** The admin panel of each plan, opened inside the platform panel. */
const demos = ref([]);
api.get("demo-shops").then(({ data }) => (demos.value = data.data));
</script>
