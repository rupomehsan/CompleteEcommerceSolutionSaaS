<template>
  <a v-if="target.external" :href="target.href"><slot /></a>
  <Link v-else :href="target.href"><slot /></Link>
</template>

<script setup>
// Inside the shop: Inertia link. A full address, tel: or mailto: link: plain <a>.
import { computed } from "vue";
import { resolveLink } from "../helpers.js";

const props = defineProps({ href: { type: String, default: "" }, fallback: { type: String, default: "/shop" } });
const target = computed(() => resolveLink(props.href, props.fallback));
</script>
