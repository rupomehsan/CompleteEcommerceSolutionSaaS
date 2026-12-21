<template>
  <section class="ph-section">
    <div class="container">
      <div class="ph-card">
        <div class="ph-head">{{ heading }}</div>

        <div class="ph-boxes">
          <div class="ph-box" v-for="(pkg, i) in packages" :key="i">
            {{ pkg.size }} <span class="ph-price">{{ pkg.price }}</span>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue';
import { storeToRefs } from 'pinia';
import { useHomePageStore } from '../Store/index';

const { priceHighlight } = storeToRefs(useHomePageStore());

const DEFAULT_HEADING = 'শুধুমাত্র প্রোডাক্টের দাম';
const DEFAULT_PACKAGES = [
  { size: '৬ ফুট বাই ৭ ফুট', price: '১২৫০ টাকা' },
  { size: '৭ ফুট বাই ৮ ফুট', price: '১৪৫০ টাকা' },
];

const heading = computed(() => priceHighlight.value.heading || DEFAULT_HEADING);
const packages = computed(() => {
  const p1 = priceHighlight.value.package_1;
  const p2 = priceHighlight.value.package_2;
  if (p1 && p2 && (p1.size || p1.price) && (p2.size || p2.price)) return [p1, p2];
  return DEFAULT_PACKAGES;
});
</script>
