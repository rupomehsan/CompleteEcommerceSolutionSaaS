<template>
  <section class="wf-section">
    <div class="container">
      <div class="wf-card">
        <h2 class="wf-title">{{ data.title }}</h2>

        <ul class="wf-list">
          <li v-for="(item, i) in data.items" :key="i">
            <span class="wf-check">✅</span> {{ item }}
          </li>
        </ul>

        <div class="wf-pill">{{ data.pill_1_text }}</div>
        <div class="wf-pill">
          {{ data.pill_2_text }} <span class="wf-pill-hl">{{ data.pill_2_highlight }}</span>
        </div>

        <a :href="data.cta_link" class="wf-cta">{{ data.cta_text }}</a>

        <p class="wf-note">{{ data.note_text }}</p>
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue';
import { storeToRefs } from 'pinia';
import { useHomePageStore } from '../Store/index';

const { whyFromUs } = storeToRefs(useHomePageStore());

const DEFAULTS = {
  title: 'কেন আমাদের কাছ থেকে নিবেন?',
  pill_1_text: '৩০ দিনের রিপ্লেসমেন্ট গ্যারান্টি',
  pill_2_text: 'আজকের জন্য ডেলিভারি চার্জ',
  pill_2_highlight: 'সম্পূর্ণ ফ্রী',
  cta_text: '🖐 অর্ডার করুন',
  cta_link: '#orderForm',
  note_text: 'অর্ডার করতে নিচের ফর্মে আপনার নাম, পূর্ণ ঠিকানা এবং মোবাইল নাম্বার লিখুন।',
  items: [
    'প্রিমিয়াম ও এক্সপোর্ট কোয়ালিটি!',
    'সারা দেশে ফাস্ট ডেলিভারি (মাত্র ৩-৫ দিনেই)',
    '১০০% আসল কোয়ালিটি',
    'অগ্রিম পেমেন্ট দিতে হবে না, হাতে পেয়ে তারপর পেমেন্ট করুন',
  ],
};

const data = computed(() => ({
  ...DEFAULTS,
  ...whyFromUs.value,
  items: Array.isArray(whyFromUs.value.items) && whyFromUs.value.items.length ? whyFromUs.value.items : DEFAULTS.items,
}));
</script>
