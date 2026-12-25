<template>
  <section v-if="items.length" class="bz-wrap bz-section tight" :aria-label="$t('আপনি সম্প্রতি দেখেছেন')">
    <div class="bz-st-row">
      <SectionTitle :title="$t('আপনি সম্প্রতি দেখেছেন')" left />
      <button type="button" class="bz-linkbtn" @click="recent.state.list = []">{{ $t("মুছে ফেলুন") }}</button>
    </div>
    <div class="bz-grid"><ProductCard v-for="p in items" :key="p.id" :product="p" /></div>
  </section>
</template>

<script setup>
import { computed } from "vue";
import ProductCard from "./ProductCard.vue";
import SectionTitle from "./SectionTitle.vue";
import { recent } from "../recent.js";

const props = defineProps({ exclude: { type: Number, default: 0 }, limit: { type: Number, default: 4 } });
const items = computed(() => recent.state.list.filter((p) => p.id !== props.exclude).slice(0, props.limit));
</script>
