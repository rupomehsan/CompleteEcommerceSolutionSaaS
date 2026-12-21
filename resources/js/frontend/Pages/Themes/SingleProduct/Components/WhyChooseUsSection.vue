<template>
  <section class="wc-section">
    <div class="container">
      <h2 class="wc-title">কেন আমাদের প্রোডাক্ট বেছে নেবেন?</h2>

      <div class="wc-cards">
        <div class="wc-card" v-for="(item, i) in items" :key="i">
          <span class="wc-ic">{{ item.icon }}</span>
          <div class="wc-card-title">{{ item.title }}</div>
          <div class="wc-card-desc">{{ item.desc }}</div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue';
import { storeToRefs } from 'pinia';
import { useHomePageStore } from '../Store/index';

const { benefitCards } = storeToRefs(useHomePageStore());

const DEFAULT_ITEMS = [
  { icon: '🌟', title: 'সেরা মান',           desc: 'সেরা মানের কাঁচামাল থেকে তৈরি। অসাধারণ মান ও নির্ভরযোগ্যতায় ভরপুর।' },
  { icon: '🧪', title: 'ল্যাব টেস্টেড',       desc: 'প্রতিটি ব্যাচ ল্যাবরেটরিতে পরীক্ষিত। ভেজাল ও রাসায়নিকমুক্ত।' },
  { icon: '💪', title: 'স্বাস্থ্যকর উপকার',    desc: 'দৈনন্দিন ব্যবহারে বাড়তি সুবিধা ও উপকার নিশ্চিত করে।' },
  { icon: '📦', title: 'নিরাপদ প্যাকেজিং',     desc: 'নিরাপদ প্যাকেজিং এ প্যাক করা হয়। দীর্ঘদিন মান অক্ষুণ্ণ থাকে।' },
];

const items = computed(() => (benefitCards.value.length ? benefitCards.value : DEFAULT_ITEMS));
</script>
