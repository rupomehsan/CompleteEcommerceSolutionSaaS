<template>
  <section class="faq-section" v-if="faqs.length">
    <div class="container">

      <!-- Header -->
      <div class="faq-header">
        <div class="faq-header-icon">{{ header.icon }}</div>
        <h2 class="faq-title">{{ header.title }}</h2>
        <p class="faq-subtitle">{{ header.subtitle }}</p>
      </div>

      <!-- Accordion list -->
      <div class="faq-list">
        <div
          v-for="(faq, i) in faqs"
          :key="faq.id ?? i"
          class="faq-item"
          :class="{ open: openIndex === i }"
        >
          <button class="faq-question" @click="toggle(i)" :aria-expanded="openIndex === i">
            <span class="faq-q-text">{{ faq.question }}</span>
            <span class="faq-category" v-if="faq.category">{{ faq.category }}</span>
            <span class="faq-chevron">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 12 15 18 9"/>
              </svg>
            </span>
          </button>

          <transition name="faq-slide">
            <div v-if="openIndex === i" class="faq-answer">
              <p>{{ faq.answer }}</p>
            </div>
          </transition>
        </div>
      </div>

    </div>
  </section>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { storeToRefs } from 'pinia';
import { useHomePageStore } from '../Store/index';

const { faqHeader } = storeToRefs(useHomePageStore());

const HEADER_DEFAULTS = {
  icon: '❓',
  title: 'প্রায়শই জিজ্ঞাসিত প্রশ্ন',
  subtitle: 'আপনার মনের প্রশ্নের উত্তর এখানে খুঁজে নিন',
};

const header = computed(() => ({ ...HEADER_DEFAULTS, ...faqHeader.value }));

const faqs      = ref([]);
const openIndex = ref(null);

function toggle(i) {
  openIndex.value = openIndex.value === i ? null : i;
}

onMounted(async () => {
  try {
    const res  = await fetch('/api/v1/public/faqs?status=active&sort_by_col=display_order&sort_type=asc&get_all=1&limit=20', {
      headers: { Accept: 'application/json' },
    });
    if (!res.ok) return;
    const payload = await res.json();
    const list = Array.isArray(payload.data)
      ? payload.data
      : (Array.isArray(payload.data?.data) ? payload.data.data : []);
    faqs.value = list.filter(f => f.is_active === 'yes' || f.is_active == null);
  } catch (_) {}
});
</script>

<style scoped>
.faq-section {
  max-width: 1200px;
  width: 100%;
  margin: 0 auto;
  padding: 60px 0 48px;
  background: linear-gradient(180deg, #fff8f2 0%, #fff 100%);
}

/* ── Header ── */
.faq-header {
  text-align: center;
  margin-bottom: 36px;
}
.faq-header-icon {
  font-size: 2.2rem;
  margin-bottom: 10px;
}
.faq-title {
  font-family: "Baloo Da 2", cursive;
  font-size: clamp(18px, 4vw, 22px);
  font-weight: 700;
  color: #fff;
  background: var(--dark);
  letter-spacing: 0.2px;
  margin: 0 0 14px;
  padding: 16px 20px;
  border-radius: var(--radius);
}
.faq-subtitle {
  font-size: 14px;
  font-weight: 500;
  color: var(--gray);
  margin: 0;
}

/* ── List ── */
.faq-list {
  max-width: 760px;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

/* ── Item ── */
.faq-item {
  background: #fff;
  border: 1.5px solid #f0e8df;
  border-radius: 14px;
  overflow: hidden;
  transition: border-color 0.2s, box-shadow 0.2s;
}
.faq-item.open {
  border-color: #e07735;
  box-shadow: 0 4px 18px rgba(224, 119, 53, 0.12);
}

/* ── Question button ── */
.faq-question {
  width: 100%;
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 16px 20px;
  background: none;
  border: none;
  cursor: pointer;
  text-align: left;
  transition: background 0.18s;
}
.faq-question:hover {
  background: #fff5ee;
}
.faq-item.open .faq-question {
  background: #fff5ee;
}
.faq-q-text {
  flex: 1;
  font-size: 0.97rem;
  font-weight: 600;
  color: #1a1a2e;
  line-height: 1.5;
}
.faq-category {
  display: inline-block;
  padding: 2px 9px;
  border-radius: 20px;
  background: #fdebd0;
  color: #c0522a;
  font-size: 0.72rem;
  font-weight: 700;
  white-space: nowrap;
  flex-shrink: 0;
}
.faq-chevron {
  flex-shrink: 0;
  color: #aaa;
  display: flex;
  align-items: center;
  transition: transform 0.25s ease;
}
.faq-item.open .faq-chevron {
  transform: rotate(180deg);
  color: #e07735;
}

/* ── Answer ── */
.faq-answer {
  padding: 0 20px 18px 20px;
  border-top: 1px solid #f5ebe2;
}
.faq-answer p {
  margin: 14px 0 0;
  font-size: 0.92rem;
  color: #4a4a6a;
  line-height: 1.75;
}

/* ── Slide transition ── */
.faq-slide-enter-active,
.faq-slide-leave-active {
  transition: all 0.25s ease;
  overflow: hidden;
}
.faq-slide-enter-from,
.faq-slide-leave-to {
  opacity: 0;
  max-height: 0;
}
.faq-slide-enter-to,
.faq-slide-leave-from {
  opacity: 1;
  max-height: 400px;
}

/* ── Mobile ── */
@media (max-width: 600px) {
  .faq-section  { padding: 40px 0 32px; }
  .faq-title    { font-size: 1.3rem; }
  .faq-question { padding: 14px 14px; }
  .faq-answer   { padding: 0 14px 14px; }
  .faq-category { display: none; }
}
</style>
