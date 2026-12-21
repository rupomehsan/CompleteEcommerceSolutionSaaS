<template>
  <section class="ag-section">
    <div class="container">
      <div class="ag-grid">
        <div class="ag-item" v-for="(stat, i) in stats" :key="i">
          <div class="ag-num">{{ stat.value }}</div>
          <div class="ag-label">{{ stat.label }}</div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue';
import { storeToRefs } from 'pinia';
import { useHomePageStore } from '../Store/index';

const { atAGlanceStats } = storeToRefs(useHomePageStore());

const DEFAULT_STATS = [
  { value: '২৪৮৯+', label: 'সন্তুষ্ট গ্রাহক' },
  { value: '৫ বছর+', label: 'অভিজ্ঞতা' },
  { value: '৬৪ জেলায়', label: 'ডেলিভারি' },
  { value: '১০০%', label: 'খাঁটি প্রোডাক্ট' },
];

const stats = computed(() => (atAGlanceStats.value.length ? atAGlanceStats.value : DEFAULT_STATS));
</script>
