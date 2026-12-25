<template>
  <section class="lp-hero" :class="{ 'lp-hero--video': isVideo && youtubeId }">
    <div class="container lp-hero-grid">
      <!-- Visual: video, product photo or hero image -->
      <div ref="mediaEl" class="lp-hero-media">
        <div v-if="isVideo && youtubeId" class="lp-hero-video" :style="boxStyle">
          <!-- Poster: shows while the player loads -->
          <img class="lp-hero-poster" :src="poster" alt="" />
          <iframe
            :key="frameKey"
            :style="frameStyle"
            :src="`https://www.youtube.com/embed/${youtubeId}?autoplay=1&mute=1&loop=1&playlist=${youtubeId}&rel=0&modestbranding=1&playsinline=1`"
            title="Product video"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            allowfullscreen
          ></iframe>
        </div>
        <div v-else-if="visual" class="lp-hero-photo">
          <img :src="visual" :alt="product?.name || hero.heading || siteData.name" fetchpriority="high" />
          <span v-if="discountPct" class="lp-hero-sticker">
            <b>{{ bn(discountPct) }}%</b><small>ছাড়</small>
          </span>
        </div>
      </div>

      <!-- Copy -->
      <div class="lp-hero-copy">
        <span v-if="siteData.shortDescription" class="lp-eyebrow">{{ siteData.shortDescription }}</span>

        <h1 class="lp-hero-title">
          <template v-if="hero.heading">{{ hero.heading }}</template>
          <template v-else>{{ product?.name || siteData.name }}</template>
          <span v-if="hero.subheading" class="lp-hero-accent">{{ hero.subheading }}</span>
        </h1>

        <p v-if="heroDescText" class="lp-hero-desc">{{ heroDescText }}</p>

        <ul v-if="heroBadges.length" class="lp-hero-points">
          <li v-for="(line, i) in heroBadges" :key="i">
            <i class="fa-solid fa-circle-check" aria-hidden="true"></i><span>{{ line }}</span>
          </li>
        </ul>

        <div v-if="rating.avg" class="lp-hero-rating">
          <span class="lp-stars" :aria-label="`${rating.avg} / 5`">
            <i v-for="n in 5" :key="n" :class="n <= Math.round(rating.avg) ? 'fa-solid fa-star' : 'fa-regular fa-star'" aria-hidden="true"></i>
          </span>
          <span><b>{{ bn(rating.avg) }}</b> · {{ bn(rating.count) }}+ ক্রেতার রিভিউ</span>
        </div>

        <div v-if="product" class="lp-price">
          <span class="lp-price-now">৳{{ bn(product.price) }}</span>
          <span v-if="product.oldPrice" class="lp-price-old">৳{{ bn(product.oldPrice) }}</span>
          <span v-if="discountPct" class="lp-price-save">৳{{ bn(product.oldPrice - product.price) }} সাশ্রয়</span>
        </div>

        <div class="lp-hero-ctas">
          <button type="button" class="lp-btn lp-btn--primary lp-btn--lg" @click="store.goToOrder()">
            <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i> এখনই অর্ডার করুন
          </button>
          <button v-if="whatsappNumber" type="button" class="lp-btn lp-btn--ghost lp-btn--lg" @click="store.openWhatsApp()">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp
          </button>
        </div>

        <ul class="lp-hero-assure">
          <li><i class="fa-solid fa-hand-holding-dollar" aria-hidden="true"></i> ক্যাশ অন ডেলিভারি</li>
          <li><i class="fa-solid fa-truck-fast" aria-hidden="true"></i> সারা দেশে ডেলিভারি</li>
          <li><i class="fa-solid fa-box-open" aria-hidden="true"></i> দেখে নিয়ে টাকা দিন</li>
        </ul>
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed, ref, watch, onMounted, onBeforeUnmount } from 'vue';
import { storeToRefs } from 'pinia';
import { useHomePageStore } from '../Store/index';

/*
 * Some browser modes - e.g. the phone preview of Chrome's developer tools with a pixel ratio the
 * screen does not have - draw cross-origin frames, and so the YouTube player, at only 1/N of their box
 * (N is about the pixel ratio) and never wider than about 1.3 x the screen width. The page cannot change
 * that, but it can work with it: a tiny hidden test frame (public/yt-probe.html) reports its own width,
 * which tells us N. If N > 1 we make the video box as large as can be drawn correctly (centered) and give
 * the player a frame N times bigger, so it plays - automatically, inside the page - and fills its box.
 * On real phones and desktops N is 1 and nothing here changes anything.
 */
const mediaEl = ref(null);
const frameScale = ref(1);
const boxWidth = ref(0);
const frameKey = ref(0);
const MAX_DRAWN = 1.28; // frames are never drawn wider than ~1.3 x the screen width (px); keep a margin
const fitted = computed(() => frameScale.value > 1.15);

let started = false;
let resizeTimer = null;
let seen = { dpr: 0 };

function measureFrameScale() {
  return new Promise((resolve) => {
    const SIZE = 400;
    const probe = document.createElement('iframe');
    let width = 0;
    const onMessage = (e) => {
      // the probe reports several times; the last report is the one that counts
      if (e.source === probe.contentWindow && e.data && e.data.k === 'yt-probe' && e.data.w > 0) width = e.data.w;
    };
    probe.setAttribute('sandbox', 'allow-scripts');
    probe.setAttribute('aria-hidden', 'true');
    probe.tabIndex = -1;
    probe.style.cssText = `position:absolute;left:-9999px;top:0;width:${SIZE}px;height:20px;border:0;visibility:hidden`;
    probe.src = '/yt-probe.html';
    window.addEventListener('message', onMessage);
    document.body.appendChild(probe);
    setTimeout(() => {
      window.removeEventListener('message', onMessage);
      probe.remove();
      resolve(width > 0 ? Math.max(1, SIZE / width) : 1); // no answer: assume frames are fine
    }, 1700);
  });
}

function layout() {
  if (!fitted.value) return;
  const room = mediaEl.value?.clientWidth || window.innerWidth - 40;
  const next = Math.max(160, Math.min(room, Math.floor((MAX_DRAWN * window.innerWidth) / frameScale.value)));
  if (Math.abs(next - boxWidth.value) > boxWidth.value * 0.08) frameKey.value++; // size changed a lot: restart the player
  boxWidth.value = next;
}

async function checkFrames() {
  seen = { dpr: window.devicePixelRatio };
  const measured = await measureFrameScale();
  const next = measured > 1.15 ? Math.round(measured * 100) / 100 : 1;
  const wasFitted = fitted.value;
  const changed = Math.abs(next - frameScale.value) > 0.05;
  frameScale.value = next;
  layout();
  if (changed || fitted.value !== wasFitted) frameKey.value++; // draw the player again at its new size
}

function onResize() {
  clearTimeout(resizeTimer);
  resizeTimer = setTimeout(() => {
    if (window.devicePixelRatio !== seen.dpr) checkFrames(); // device or zoom changed: measure again
    else layout();
  }, 400);
}

function start() {
  if (started || typeof window === 'undefined') return;
  started = true;
  window.addEventListener('resize', onResize);
  checkFrames();
}

onMounted(() => { if (youtubeId.value) start(); });
onBeforeUnmount(() => {
  window.removeEventListener('resize', onResize);
  clearTimeout(resizeTimer);
});

const boxStyle = computed(() => (fitted.value ? { width: `${boxWidth.value}px`, maxWidth: '100%', margin: '0 auto' } : null));
const frameStyle = computed(() => {
  if (!fitted.value) return null;
  const w = boxWidth.value * frameScale.value;
  return { width: `${w}px`, height: `${(w * 9) / 16}px` };
});

const poster = computed(() => `https://i.ytimg.com/vi/${youtubeId.value}/hqdefault.jpg`);

const store = useHomePageStore();
const { hero, heroDescText, heroBadges, siteData, product, discountPct, rating, whatsappNumber } = storeToRefs(store);

const isVideo = computed(() => hero.value.type === 'video' && !!hero.value.video_url);

// The product photo sells; the hero background image is the fallback
const visual = computed(() => product.value?.image || (hero.value.background_image ? store.resolveUrl(hero.value.background_image) : null));

const youtubeId = computed(() => {
  const url = hero.value.video_url || '';
  const m = url.match(/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/);
  return m ? m[1] : '';
});

// A video that is set later (the shop data loads after the page appears) starts the frame check too
watch(youtubeId, (id) => { if (id && mediaEl.value) start(); });

const DIGITS = '০১২৩৪৫৬৭৮৯';
const bn = (v) => String(v ?? '').replace(/\d/g, (d) => DIGITS[d]);
</script>
