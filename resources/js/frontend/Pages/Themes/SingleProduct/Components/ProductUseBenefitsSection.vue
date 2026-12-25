<template>
  <section class="pb-section">
    <div class="container">
      <div class="pb-card">
        <div class="pb-head">
          {{ heading }} <span class="pb-head-hl">{{ highlightText }}</span>
        </div>

        <ul class="pb-list">
          <li v-for="(item, i) in benefits" :key="i">
            <i class="pb-check fa-solid fa-circle-check" aria-hidden="true"></i> {{ item }}
          </li>
        </ul>
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue';
import { storeToRefs } from 'pinia';
import { useHomePageStore } from '../Store/index';

const { productUseBenefits } = storeToRefs(useHomePageStore());

const DEFAULT_HEADING = 'প্রোডাক্ট ব্যবহারের';
const DEFAULT_HIGHLIGHT = 'সুবিধা';
const DEFAULT_BENEFITS = [
  'প্রতিদিনের ব্যবহারে ৯০% পর্যন্ত সময় ও কষ্ট বাঁচাবে!',
  'দীর্ঘদিন ব্যবহার করলেও মান অপরিবর্তিত থাকে।',
  'সহজে পরিষ্কার করা যায়, কোনো ক্ষতি হবে না।',
  '১০০% অরিজিনাল ও প্রিমিয়াম কোয়ালিটির উপকরণ।',
  'পরিবারের সবার জন্য আদর্শ — বাচ্চা থেকে বৃদ্ধ সবাই ব্যবহার করতে পারবে।',
  'প্রতিদিনের ব্যবহারে কোনো ঝামেলা ছাড়াই ফিট করে।',
];

const heading = computed(() => productUseBenefits.value.heading || DEFAULT_HEADING);
const highlightText = computed(() => productUseBenefits.value.highlight_text || DEFAULT_HIGHLIGHT);
const benefits = computed(() =>
  Array.isArray(productUseBenefits.value.items) && productUseBenefits.value.items.length
    ? productUseBenefits.value.items
    : DEFAULT_BENEFITS,
);
</script>
