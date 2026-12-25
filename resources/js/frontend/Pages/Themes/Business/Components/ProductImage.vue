<template>
  <span class="bz-img" :class="real ? null : ['ph', 'ph' + tone]">
    <img v-if="real" :src="url(src)" :alt="alt ?? name ?? ''" :loading="eager ? 'eager' : 'lazy'" decoding="async" draggable="false" @error="failed = true" />
    <i v-else :class="glyph" aria-hidden="true"></i>
  </span>
</template>

<script setup>
// Fills its positioned parent. A missing image, or one of the platform's own dummy files, becomes a designed placeholder.
import { computed, ref, watch } from "vue";
import { url } from "../cart.js";
import { iconFor, isPlaceholder, pick } from "../helpers.js";

const props = defineProps({
  src: { type: String, default: null },
  name: { type: String, default: "" },
  category: { type: String, default: "" },
  icon: { type: String, default: "" },
  alt: { type: String, default: undefined },
  eager: Boolean,
});

const failed = ref(false);
watch(() => props.src, () => (failed.value = false));

const real = computed(() => !failed.value && !isPlaceholder(props.src));
const glyph = computed(() => props.icon || iconFor(props.name, props.category));
const tone = computed(() => pick(props.name || props.category));
</script>
