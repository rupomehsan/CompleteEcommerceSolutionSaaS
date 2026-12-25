<template>
  <section class="pg-section">
    <div class="container">
      <div class="pg-tag">{{ tagText }}</div>

      <div class="pg-frame" @touchstart="onTouchStart" @touchend="onTouchEnd">
        <div class="pg-code">{{ productCode }}</div>

        <div class="pg-slide" @click="openLightbox(activeIndex)">
          <img
            v-if="slides[activeIndex].src"
            :src="slides[activeIndex].src"
            :alt="productName"
            class="pg-img"
          />
          <div
            v-else
            class="pg-placeholder"
            :style="{ background: slides[activeIndex].color }"
          >
            {{ slides[activeIndex].label }}
          </div>
          <div class="pg-zoom-hint"><i class="fa-solid fa-magnifying-glass-plus" aria-hidden="true"></i> বড় করে দেখুন</div>
        </div>
      </div>

      <div class="pg-dots" v-if="slides.length > 1">
        <button
          v-for="(s, i) in slides"
          :key="i"
          class="pg-dot"
          :class="{ active: i === activeIndex }"
          @click="goTo(i)"
          :aria-label="`ছবি ${i + 1}`"
        ></button>
      </div>
    </div>
    <button type="button" class="pg-cta lp-btn lp-btn--primary lp-btn--lg" @click="store.goToOrder()"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i> অর্ডার করুন</button>
    <!-- Lightbox popup -->
    <div v-if="lightboxOpen" class="pg-lightbox" @click.self="closeLightbox">
      <button class="pg-lb-close" @click="closeLightbox" aria-label="বন্ধ করুন">
        ✕
      </button>

      <button
        v-if="slides.length > 1"
        class="pg-lb-arrow pg-lb-prev"
        @click="prev"
      >
        ‹
      </button>

      <img
        v-if="slides[activeIndex].src"
        :src="slides[activeIndex].src"
        :alt="productName"
        class="pg-lb-img"
      />
      <div
        v-else
        class="pg-lb-placeholder"
        :style="{ background: slides[activeIndex].color }"
      >
        {{ slides[activeIndex].label }}
      </div>

      <button
        v-if="slides.length > 1"
        class="pg-lb-arrow pg-lb-next"
        @click="next"
      >
        ›
      </button>
    </div>
  </section>
</template>

<script setup>
import { computed, ref } from "vue";
import { storeToRefs } from "pinia";
import { useHomePageStore } from "../Store/index";

const store = useHomePageStore();
const { menu, productGallerySettings, productGalleryItems } = storeToRefs(store);

const product = computed(() => menu.value?.[0] || null);
const productName = computed(() => product.value?.name || "প্রোডাক্ট");

const DUMMY_COLORS = [
  "linear-gradient(135deg, #3a1c6e 0%, #1e2a6e 100%)",
  "linear-gradient(135deg, #7c2d12 0%, #c2410c 100%)",
  "linear-gradient(135deg, #065f46 0%, #059669 100%)",
  "linear-gradient(135deg, #831843 0%, #db2777 100%)",
  "linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%)",
];
const MIN_SLIDES = 5;

const slides = computed(() => {
  // Prefer the admin-managed gallery items — each carries its own image
  // plus a per-slide tag/code overlay.
  if (productGalleryItems.value.length > 0) {
    return productGalleryItems.value.map((it) => ({
      src: it.image,
      color: "",
      label: "",
      tagText: it.tag_text,
      productCode: it.product_code,
    }));
  }

  // Fallback: source slides from the product's own images.
  const real =
    Array.isArray(product.value?.images) && product.value.images.length
      ? product.value.images
      : product.value?.image
        ? [product.value.image]
        : [];

  const list = real.map((src) => ({ src, color: "", label: "", tagText: "", productCode: "" }));

  while (list.length < MIN_SLIDES) {
    const i = list.length;
    list.push({
      src: null,
      color: DUMMY_COLORS[i % DUMMY_COLORS.length],
      label: `প্রোডাক্ট ছবি ${i + 1}`,
      tagText: "",
      productCode: "",
    });
  }
  return list;
});

const activeIndex = ref(0);
const lightboxOpen = ref(false);

const tagText = computed(() => {
  const s = slides.value[activeIndex.value];
  return (s && s.tagText) || productGallerySettings.value.tag_text || "১০০% অরিজিনাল প্রোডাক্ট!";
});
const productCode = computed(() => {
  const s = slides.value[activeIndex.value];
  return (s && s.productCode) || productGallerySettings.value.product_code || "Code 105";
});

function goTo(i) {
  activeIndex.value = i;
}
function next() {
  activeIndex.value = (activeIndex.value + 1) % slides.value.length;
}
function prev() {
  activeIndex.value =
    (activeIndex.value - 1 + slides.value.length) % slides.value.length;
}

function openLightbox(i) {
  activeIndex.value = i;
  lightboxOpen.value = true;
}
function closeLightbox() {
  lightboxOpen.value = false;
}

let touchStartX = 0;
function onTouchStart(e) {
  touchStartX = e.changedTouches[0].clientX;
}
function onTouchEnd(e) {
  const dx = e.changedTouches[0].clientX - touchStartX;
  if (Math.abs(dx) < 40 || slides.value.length < 2) return;
  dx > 0 ? prev() : next();
}
</script>
