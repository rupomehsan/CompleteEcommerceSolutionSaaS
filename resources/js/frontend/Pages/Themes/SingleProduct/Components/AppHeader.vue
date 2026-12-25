<template>
  <!-- Announcement bar: only when a slogan is set -->
  <div v-if="siteData.marqueeText" class="lp-announce" role="note">
    <div class="lp-announce-track">
      <span v-for="n in 4" :key="n" class="lp-announce-item">
        <i class="fa-solid fa-bolt" aria-hidden="true"></i> {{ siteData.marqueeText }}
      </span>
    </div>
  </div>

  <header class="lp-header">
    <div class="container lp-header-inner">
      <a href="#" class="lp-brand" @click.prevent="toTop">
        <img v-if="siteData.logoUrl" :src="siteData.logoUrl" class="lp-brand-logo" :alt="siteData.name" />
        <span v-else class="lp-brand-mark" aria-hidden="true">{{ (siteData.name || 'S').charAt(0) }}</span>
        <span class="lp-brand-name">{{ siteData.name }}</span>
      </a>

      <div class="lp-header-actions">
        <a v-if="siteData.phone" :href="`tel:${siteData.phone}`" class="lp-header-call" :aria-label="`কল করুন ${siteData.phone}`">
          <i class="fa-solid fa-phone" aria-hidden="true"></i>
          <span class="lp-header-call-text">{{ siteData.phone }}</span>
        </a>
        <button type="button" class="lp-btn lp-btn--primary lp-btn--sm lp-header-cta" @click="store.goToOrder()">
          অর্ডার করুন
        </button>
      </div>
    </div>
  </header>
</template>

<script setup>
import { storeToRefs } from 'pinia';
import { useHomePageStore } from '../Store/index';

const store = useHomePageStore();
const { siteData } = storeToRefs(store);

const toTop = () => window.scrollTo({ top: 0, behavior: 'smooth' });
</script>
