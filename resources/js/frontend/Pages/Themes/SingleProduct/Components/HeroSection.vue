<template>

  <!-- ── VIDEO TYPE ── -->
  <section v-if="isVideo && youtubeId" class="hero hero--video">
    <div class="container">
      <div class="hv-wrap">
        <iframe
          :src="`https://www.youtube.com/embed/${youtubeId}?autoplay=1&mute=1&loop=1&playlist=${youtubeId}&rel=0&modestbranding=1`"
          title="Video"
          frameborder="0"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
          allowfullscreen
          class="hv-iframe"
        ></iframe>
      </div>
    </div>
  </section>

  <!-- ── IMAGE / DEFAULT TYPE ── -->
  <section v-else class="hero" :class="{ 'hero--has-image': hasBgImage }" :style="heroStyle">
    <div class="container">
      <div v-if="hero.heading || hero.subheading || heroDescText || heroBadges.length" class="hero-inner">
        <h1 v-if="hero.heading || hero.subheading">
          <span v-if="hero.heading">{{ hero.heading }}</span>
          <br v-if="hero.heading && hero.subheading" />
          <span v-if="hero.subheading" class="hero-sub">{{ hero.subheading }}</span>
        </h1>
        <p v-if="heroDescText" class="hero-desc-text">{{ heroDescText }}</p>
        <div v-if="heroBadges.length" class="hero-badges">
          <div v-for="(line, i) in heroBadges" :key="i" class="hero-badge">{{ line }}</div>
        </div>
      </div>
    </div>
  </section>

</template>

<script setup>
import { computed } from 'vue';
import { storeToRefs } from 'pinia';
import { useHomePageStore } from '../Store/index';

const { hero, heroStyle, heroDescText, heroBadges } = storeToRefs(useHomePageStore());

const isVideo = computed(() => hero.value.type === 'video' && !!hero.value.video_url);

const hasBgImage = computed(() => !!hero.value.background_image);

const youtubeId = computed(() => {
  const url = hero.value.video_url || '';
  const m   = url.match(/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/);
  return m ? m[1] : '';
});
</script>
