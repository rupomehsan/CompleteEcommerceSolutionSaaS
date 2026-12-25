<template>
  <span class="bz-stars" role="img" :aria-label="`${Number(value).toFixed(1)} / 5`">
    <i v-for="n in 5" :key="n" :class="icon(n)" aria-hidden="true"></i>
  </span>
</template>

<script setup>
const props = defineProps({ value: { type: Number, default: 0 } });
const icon = (n) => (props.value >= n - 0.25 ? "fa-solid fa-star" : props.value >= n - 0.75 ? "fa-solid fa-star-half-stroke" : "fa-solid fa-star off");
</script>
