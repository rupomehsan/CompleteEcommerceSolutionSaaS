<template>
  <header class="bz-st" :class="{ left }">
    <h2>{{ title }}</h2>
    <p v-if="sub">{{ sub }}</p>
  </header>
</template>

<script setup>
defineProps({ title: { type: String, required: true }, sub: { type: String, default: "" }, left: Boolean });
</script>
