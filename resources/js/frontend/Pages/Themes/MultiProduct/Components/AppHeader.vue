<template>

  <!-- Marquee ticker — only shows when text is set -->
  <div v-if="siteData.marqueeText" class="marquee-bar">
    <div class="container marquee-container">
      <div class="marquee-track-wrap">
        <div class="marquee-track">
          <span class="marquee-text">{{ siteData.marqueeText }}</span>
          <span class="marquee-sep">✦</span>
          <span class="marquee-text">{{ siteData.marqueeText }}</span>
          <span class="marquee-sep">✦</span>
          <span class="marquee-text">{{ siteData.marqueeText }}</span>
          <span class="marquee-sep">✦</span>
        </div>
      </div>
    </div>
  </div>

  <header :style="siteData.marqueeText ? { top: '32px' } : {}">
    <div class="container header-inner">
      <div class="logo">
        <img v-if="siteData.logoUrl" :src="siteData.logoUrl" class="logo-img" :alt="siteData.name" />
        <span v-else>🍛</span>
        <span>{{ siteData.name }}<span class="dot">.</span></span>
      </div>
    </div>
  </header>

</template>

<script setup>
import { storeToRefs } from 'pinia';
import { useHomePageStore } from '../Store/index';

const { siteData } = storeToRefs(useHomePageStore());
</script>
