<template>
  <section class="hg-section">
    <div class="container">
      <h2 class="hg-title">{{ title }}</h2>

      <div class="hg-steps">
        <template v-for="(step, i) in steps" :key="i">
          <div class="hg-step">
            <div class="hg-circle">{{ step.num }}</div>
            <div class="hg-step-title">{{ step.title }}</div>
            <div class="hg-step-desc">{{ step.desc }}</div>
          </div>
          <div v-if="i < steps.length - 1" class="hg-arrow">→</div>
        </template>
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue';
import { storeToRefs } from 'pinia';
import { useHomePageStore } from '../Store/index';

const { howToGet } = storeToRefs(useHomePageStore());

const DEFAULT_TITLE = 'কিভাবে পাবেন?';
const DEFAULT_STEPS = [
  { num: '১', title: 'অর্ডার করুন',   desc: 'নিচের ফর্মে আপনার নাম, ফোন ও ঠিকানা দিন' },
  { num: '২', title: 'কনফার্ম করুন',  desc: 'আমাদের টিম ফোন করে অর্ডার নিশ্চিত করবে' },
  { num: '৩', title: 'ডেলিভারি পান',  desc: '৩-৫ কার্যদিবসের মধ্যে দরজায় পৌঁছে যাবে' },
  { num: '৪', title: 'পেমেন্ট করুন',  desc: 'পণ্য হাতে পেয়ে ক্যাশ অন ডেলিভারি সুবিধা' },
];

const title = computed(() => howToGet.value.title || DEFAULT_TITLE);
const steps = computed(() =>
  Array.isArray(howToGet.value.steps) && howToGet.value.steps.length
    ? howToGet.value.steps.map((s) => ({ num: s.num, title: s.title, desc: s.description }))
    : DEFAULT_STEPS,
);
</script>
