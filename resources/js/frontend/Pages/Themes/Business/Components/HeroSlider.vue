<template>
  <section
    class="bz-hero"
    :class="{ dragging }"
    aria-roledescription="carousel"
    :aria-label="$t('অফার ও নতুন কালেকশন')"
    @mouseenter="hover = true"
    @mouseleave="hover = false"
    @focusin="focus = true"
    @focusout="focus = false"
    @pointerdown="down"
    @pointermove="move"
    @pointerup="up"
    @pointercancel="up"
    @click.capture="swallow"
  >
    <div class="bz-hero-track" :style="{ transform: `translate3d(calc(${-index * 100}% + ${shift}px), 0, 0)` }">
      <article
        v-for="(s, n) in list"
        :key="s.id"
        class="bz-slide"
        :class="{ on: n === index, plain: !s.background_image, light: lightSlide(s) }"
        role="group"
        aria-roledescription="slide"
        :aria-label="`${n + 1} / ${list.length}`"
        :aria-hidden="n === index ? null : 'true'"
        :style="slideStyle(s)"
      >
        <img v-if="s.background_image" class="bz-slide-img" :src="url(s.background_image)" :alt="s.image_alt_text || s.heading || ''" :loading="n === 0 ? 'eager' : 'lazy'" draggable="false" />
        <div v-if="s.background_image && hasText(s)" class="bz-slide-shade"></div>

        <div v-if="hasText(s)" class="bz-wrap bz-slide-in" :style="inkStyle(s)">
          <div class="bz-slide-copy">
            <span v-if="s.subheading && isShort(s.subheading)" class="bz-slide-eyebrow">{{ s.subheading }}</span>
            <h2 v-if="s.heading">{{ s.heading }}</h2>
            <p v-if="s.subheading && !isShort(s.subheading)">{{ s.subheading }}</p>
            <p v-if="s.description">{{ s.description }}</p>
            <SmartLink v-if="s.button_text" :href="s.button_link" class="bz-btn lg" :tabindex="n === index ? null : -1">
              {{ s.button_text }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </SmartLink>
          </div>
        </div>
        <SmartLink v-else-if="s.button_link" :href="s.button_link" class="bz-slide-cover" :aria-label="s.image_alt_text || $t('বিস্তারিত দেখুন')" :tabindex="n === index ? null : -1" />
      </article>
    </div>

    <template v-if="list.length > 1">
      <button type="button" class="bz-hero-nav prev" :aria-label="$t('আগের স্লাইড')" @click="step(-1)"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
      <button type="button" class="bz-hero-nav next" :aria-label="$t('পরের স্লাইড')" @click="step(1)"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
      <div class="bz-dots">
        <button v-for="(s, n) in list" :key="s.id" type="button" :class="{ on: n === index }" :aria-label="$t('স্লাইড {n}', { n: n + 1 })" :aria-current="n === index ? 'true' : null" @click="go(n)"></button>
      </div>
    </template>
  </section>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from "vue";
import SmartLink from "./SmartLink.vue";
import { url } from "../cart.js";
import { inkFor } from "../helpers.js";

const props = defineProps({ slides: { type: Array, default: () => [] } });
const list = computed(() => props.slides);

const index = ref(0);
const hover = ref(false);
const focus = ref(false);
const dragging = ref(false);
const shift = ref(0);
let timer = null;
let reduced = false;

/* a short subheading is a label above the heading; a whole sentence reads better as a paragraph under it */
const isShort = (t) => String(t).length <= 40;
const hasText = (s) => !!(s.heading || s.subheading || s.description || s.button_text);
const isColor = (c) => /^#[0-9a-f]{3,8}$/i.test(c || "") || /^(rgb|hsl)a?\(/i.test(c || "");
const lightSlide = (s) => !s.background_image && /^#[0-9a-f]{6}$/i.test(s.background_color || "") && inkFor(s.background_color) !== "#fff";

function slideStyle(s) {
  if (s.background_image || !isColor(s.background_color)) return null;
  const c = s.background_color;
  return { background: `linear-gradient(115deg, color-mix(in srgb, ${c} 74%, #000), ${c} 72%)` };
}
const inkStyle = (s) => (s.text_color ? { color: s.text_color } : lightSlide(s) ? { color: inkFor(s.background_color) } : null);

const go = (n) => {
  index.value = (n + list.value.length) % list.value.length;
  start();
};
const step = (d) => go(index.value + d);

function start() {
  clearInterval(timer);
  if (list.value.length < 2 || reduced) return;
  timer = setInterval(() => {
    if (!hover.value && !focus.value && !dragging.value && !document.hidden) index.value = (index.value + 1) % list.value.length;
  }, 6000);
}

onMounted(() => {
  reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  start();
});
onBeforeUnmount(() => clearInterval(timer));

/* swipe and drag */
let active = false;
let moved = false;
let startX = 0;
let startY = 0;
let width = 1;

function down(e) {
  if (list.value.length < 2 || (e.pointerType === "mouse" && e.button !== 0)) return;
  active = true;
  moved = false;
  startX = e.clientX;
  startY = e.clientY;
  width = e.currentTarget.clientWidth || 1;
}
function move(e) {
  if (!active) return;
  const x = e.clientX - startX;
  if (!dragging.value) {
    if (Math.abs(x) < 8 || Math.abs(x) < Math.abs(e.clientY - startY)) return;
    dragging.value = true;
    e.currentTarget.setPointerCapture?.(e.pointerId);
  }
  moved = true;
  shift.value = x;
}
function up() {
  if (!active) return;
  active = false;
  if (!dragging.value) return;
  dragging.value = false;
  const x = shift.value;
  shift.value = 0;
  if (Math.abs(x) > Math.min(90, width / 5)) step(x < 0 ? 1 : -1);
}
/** A drag that ends on a link must not open it. */
function swallow(e) {
  if (!moved) return;
  moved = false;
  e.preventDefault();
  e.stopPropagation();
}
</script>
