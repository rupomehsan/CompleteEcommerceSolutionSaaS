<template>
  <section class="ts-section">
    <div class="container ts-inner">
      <div class="ts-item" v-for="(item, i) in items" :key="i">
        <span class="ts-ic">{{ item.icon }}</span> {{ item.text }}
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue';
import { storeToRefs } from 'pinia';
import { useHomePageStore } from '../Store/index';

const { trustStripItems } = storeToRefs(useHomePageStore());

const DEFAULT_ITEMS = [
  { icon: '🏆', text: '১০০% খাঁটি প্রোডাক্ট' },
  { icon: '🚚', text: 'ফ্রি ডেলিভারি' },
  { icon: '🔄', text: 'মানি-ব্যাক গ্যারান্টি' },
  { icon: '🧑‍🌾', text: 'সরাসরি বাগান থেকে' },
];

const items = computed(() => (trustStripItems.value.length ? trustStripItems.value : DEFAULT_ITEMS));
</script>
