<template>
  <section class="cp-section">
    <div class="container">
      <div class="cp-card">
        <div class="cp-head">
          {{ heading }} <span class="cp-head-hl">{{ highlightText }}</span>
        </div>

        <div class="cp-boxes">
          <div class="cp-box" v-for="(pkg, i) in packages" :key="i">
            <div class="cp-box-size">
              {{ pkg.size }} <span class="cp-box-price">{{ pkg.price }}</span>
            </div>
            <div class="cp-box-note">{{ pkg.note }}</div>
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

const { comboPrice } = storeToRefs(useHomePageStore());

const DEFAULT_HEADING = 'আমাদের কম্বো প্যাকেজের';
const DEFAULT_HIGHLIGHT = 'সাইজ ও দাম';
const DEFAULT_PACKAGES = [
  { size: '৬ ফুট বাই ৭ ফুট', price: '১৬০০ টাকা', note: 'প্রোডাক্ট ও ২টি এক্সট্রা আইটেমসহ' },
  { size: '৭ ফুট বাই ৮ ফুট', price: '১৮০০ টাকা', note: 'প্রোডাক্ট ও ২টি এক্সট্রা আইটেমসহ' },
];

const heading = computed(() => comboPrice.value.heading || DEFAULT_HEADING);
const highlightText = computed(() => comboPrice.value.highlight_text || DEFAULT_HIGHLIGHT);
const packages = computed(() =>
  Array.isArray(comboPrice.value.packages) && comboPrice.value.packages.length
    ? comboPrice.value.packages
    : DEFAULT_PACKAGES,
);
</script>
