<template>
  <div class="bz-gal" :class="{ multi: shots.length > 1 }">
    <div
      ref="stage"
      class="bz-gal-main"
      :class="{ zoomable: !!current }"
      @click="onStageClick"
      @mouseenter="zoomOn"
      @mousemove="trackZoom"
      @mouseleave="zoomOff"
      @pointerdown="swipeStart"
      @pointerup="swipeEnd"
    >
      <ProductImage :src="current" :name="name" :category="category" :alt="name" eager />
      <span v-if="zoom.on" class="bz-lens" :style="zoom.lens" aria-hidden="true"></span>
      <span class="bz-gal-flags"><slot name="flags" /></span>
      <button v-if="current" type="button" class="bz-gal-zoom" :aria-label="$t('বড় করে দেখুন')" @click.stop="openBox"><i class="fa-solid fa-expand" aria-hidden="true"></i></button>
      <template v-if="shots.length > 1">
        <button type="button" class="bz-gal-nav prev" :aria-label="$t('আগের ছবি')" @click.stop="step(-1)"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
        <button type="button" class="bz-gal-nav next" :aria-label="$t('পরের ছবি')" @click.stop="step(1)"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
      </template>
    </div>

    <!-- the zoomed part, beside the photo (big screens with a mouse; hidden by CSS elsewhere) -->
    <div v-if="zoom.on && current" class="bz-zoompane" :style="zoom.pane" aria-hidden="true">
      <img :src="url(current)" alt="" :style="zoom.img" />
    </div>

    <div v-if="shots.length > 1" class="bz-thumbs">
      <button v-for="(image, n) in shots" :key="image + n" type="button" :class="{ on: n === active }" :aria-label="$t('ছবি {n}', { n: n + 1 })" :aria-current="n === active ? 'true' : null" @click="active = n">
        <ProductImage :src="image" :name="name" alt="" />
      </button>
    </div>

    <!-- the gallery is sticky (its own stacking context): the lightbox must live outside it to cover the header.
         The Teleport only exists while open, because .theme-business is not in the page yet when the gallery first mounts. -->
    <Teleport v-if="box" to=".theme-business">
    <div class="bz-lightbox" role="dialog" aria-modal="true" :aria-label="$t('পণ্যের ছবি')" @click.self="box = false">
      <button ref="closeBtn" type="button" class="x" :aria-label="$t('বন্ধ করুন')" @click="box = false"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
      <template v-if="shots.length > 1">
        <button type="button" class="prev" :aria-label="$t('আগের ছবি')" @click="step(-1)"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></button>
        <button type="button" class="next" :aria-label="$t('পরের ছবি')" @click="step(1)"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></button>
      </template>
      <img :src="url(current)" :alt="name" />
      <p v-if="shots.length > 1" class="n">{{ active + 1 }} / {{ shots.length }}</p>
    </div>
    </Teleport>
  </div>
</template>

<script setup>
import { computed, nextTick, onBeforeUnmount, reactive, ref, watch } from "vue";
import ProductImage from "./ProductImage.vue";
import { url } from "../cart.js";
import { isPlaceholder } from "../helpers.js";

const props = defineProps({
  images: { type: Array, default: () => [] },
  name: { type: String, default: "" },
  category: { type: String, default: "" },
});

const shots = computed(() => props.images.filter((path) => !isPlaceholder(path)));
const active = ref(0);
const current = computed(() => shots.value[active.value] || null);
const box = ref(false);
const stage = ref(null);
const closeBtn = ref(null);

// Another product reuses this component
watch(() => props.images, () => (active.value = 0));
watch(active, () => (zoom.on = false));

const step = (d) => (active.value = (active.value + d + shots.value.length) % shots.value.length);

/* zoom follows the pointer: --zx/--zy drive the in-place zoom (phones, tablets), the lens and pane the desktop one */
const ZOOM = 2.6;
const zoom = reactive({ on: false, lens: {}, pane: {}, img: {} });

function zoomOn() {
  if (!current.value || !window.matchMedia("(min-width: 900px) and (hover: hover) and (pointer: fine)").matches) return;
  const r = stage.value.getBoundingClientRect();
  zoom.pane = { width: r.width + "px", height: r.height + "px" };
  zoom.on = true;
}
function zoomOff() {
  zoom.on = false;
}
function trackZoom(e) {
  const el = stage.value;
  if (!el || !current.value) return;
  const r = el.getBoundingClientRect();
  const x = Math.min(1, Math.max(0, (e.clientX - r.left) / r.width));
  const y = Math.min(1, Math.max(0, (e.clientY - r.top) / r.height));
  el.style.setProperty("--zx", x * 100 + "%");
  el.style.setProperty("--zy", y * 100 + "%");
  if (!zoom.on) return;

  // the lens is 1/ZOOM of the photo and stays inside it
  const lw = r.width / ZOOM;
  const lh = r.height / ZOOM;
  const lx = Math.min(r.width - lw, Math.max(0, e.clientX - r.left - lw / 2));
  const ly = Math.min(r.height - lh, Math.max(0, e.clientY - r.top - lh / 2));
  zoom.lens = { width: lw + "px", height: lh + "px", left: lx + "px", top: ly + "px" };
  zoom.img = { width: r.width * ZOOM + "px", height: r.height * ZOOM + "px", left: -lx * ZOOM + "px", top: -ly * ZOOM + "px" };
}

/* swipe between photos on touch screens */
let startX = null;
let swiped = false;
function swipeStart(e) {
  startX = e.pointerType === "touch" ? e.clientX : null;
  swiped = false;
}
function swipeEnd(e) {
  if (startX === null || shots.value.length < 2) return;
  const dx = e.clientX - startX;
  startX = null;
  if (Math.abs(dx) > 45) {
    swiped = true;
    step(dx < 0 ? 1 : -1);
  }
}
function onStageClick() {
  if (swiped) return (swiped = false);
  openBox();
}

/* lightbox */
function openBox() {
  if (!current.value) return;
  box.value = true;
  nextTick(() => closeBtn.value?.focus());
}
function onKey(e) {
  if (e.key === "Escape") box.value = false;
  else if (e.key === "ArrowLeft" && shots.value.length > 1) step(-1);
  else if (e.key === "ArrowRight" && shots.value.length > 1) step(1);
}
watch(box, (open) => {
  document.documentElement.classList.toggle("bz-lock", open);
  open ? window.addEventListener("keydown", onKey) : window.removeEventListener("keydown", onKey);
});
onBeforeUnmount(() => {
  window.removeEventListener("keydown", onKey);
  if (box.value) document.documentElement.classList.remove("bz-lock");
});
</script>
