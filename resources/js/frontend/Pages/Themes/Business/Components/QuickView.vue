<template>
  <div v-if="quick.open" class="bz-modal" role="dialog" aria-modal="true" :aria-label="$t('দ্রুত দেখুন')" @keydown.esc="quick.close()">
    <div class="bz-modal-back" @click="quick.close()"></div>
    <div class="bz-modal-box" tabindex="-1" ref="box">
      <button type="button" class="bz-ico bz-modal-x" :aria-label="$t('বন্ধ করুন')" @click="quick.close()"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>

      <div v-if="quick.loading" class="bz-modal-state"><i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i> {{ $t("লোড হচ্ছে…") }}</div>
      <div v-else-if="quick.failed || !p" class="bz-modal-state">{{ $t("পণ্যটি দেখানো যাচ্ছে না। আবার চেষ্টা করুন।") }}</div>

      <div v-else class="bz-qv-grid">
        <div class="bz-qv-media">
          <span class="main"><ProductImage :src="images[pic]" :name="p.name" :alt="p.name" eager /></span>
          <div v-if="images.length > 1" class="thumbs">
            <button v-for="(src, i) in images" :key="i" type="button" :class="{ on: i === pic }" :aria-label="$t('ছবি {n}', { n: i + 1 })" @click="pic = i"><ProductImage :src="src" :name="p.name" alt="" /></button>
          </div>
        </div>

        <div class="bz-qv-info">
          <span v-if="p.category" class="bz-card-cat">{{ p.category }}</span>
          <h2>{{ p.name }}</h2>
          <div v-if="p.rating" class="bz-card-rate"><Stars :value="p.rating" /><small>({{ p.reviews }})</small></div>
          <p class="bz-price lg"><b>{{ taka(p.price) }}</b><del v-if="p.old">{{ taka(p.old) }}</del><span v-if="off" class="bz-badge">-{{ off }}%</span></p>
          <p v-if="p.short" class="short">{{ p.short }}</p>

          <fieldset v-for="(a, idx) in p.attributes" :key="a.name" class="bz-opt">
            <legend class="bz-opt-title">{{ a.name }}<template v-if="chosen[a.name]">: <b>{{ chosen[a.name] }}</b></template></legend>
            <div class="bz-opt-list">
              <label v-for="o in a.options" :key="o.value">
                <input v-model="chosen[a.name]" type="radio" :name="`qv-${idx}`" :value="o.value" />
                <span><i v-if="o.color" class="bz-sw" :style="{ background: o.color }" aria-hidden="true"></i>{{ o.value }}</span>
              </label>
            </div>
          </fieldset>
          <p v-if="missing" class="bz-error" role="alert">{{ $t("আগে {name} বেছে নিন।", { name: missing }) }}</p>

          <div class="bz-qv-buy">
            <Quantity v-model="qty" />
            <button type="button" class="bz-btn lg" :disabled="!p.in_stock" @click="add">{{ p.in_stock ? $t("কার্টে যোগ করুন") : $t("স্টক শেষ") }}</button>
            <button type="button" class="bz-heart big" :class="{ on: liked }" :aria-pressed="liked" :aria-label="$t('পছন্দের তালিকা')" @click="wishlist.toggle(p)"><i :class="liked ? 'fa-solid fa-heart' : 'fa-regular fa-heart'" aria-hidden="true"></i></button>
          </div>
          <Link :href="`/product/${p.slug}`" class="bz-link" @click="quick.close()">{{ $t("পুরো বিবরণ দেখুন") }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></Link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, nextTick, reactive, ref, watch } from "vue";
import ProductImage from "./ProductImage.vue";
import Quantity from "./Quantity.vue";
import Stars from "./Stars.vue";
import { cart, taka } from "../cart.js";
import { wishlist } from "../wishlist.js";
import { quick } from "../quick.js";
import { percentOff } from "../helpers.js";

const p = computed(() => quick.product);
const box = ref(null);
const pic = ref(0);
const qty = ref(1);
const chosen = reactive({});
const missing = ref("");

const images = computed(() => (p.value?.images?.length ? p.value.images : [p.value?.image]));
const off = computed(() => percentOff(p.value?.price, p.value?.old));
const liked = computed(() => p.value && wishlist.has(p.value.id));

watch(p, (product) => {
  pic.value = 0;
  qty.value = 1;
  missing.value = "";
  Object.keys(chosen).forEach((k) => delete chosen[k]);
  product?.attributes?.forEach((a) => a.options.length === 1 && (chosen[a.name] = a.options[0].value));
});
watch(() => quick.open, (open) => {
  document.documentElement.classList.toggle("bz-lock", open);
  if (open) nextTick(() => box.value?.focus());
});

function add() {
  const options = Object.fromEntries(Object.entries(chosen).filter(([, v]) => v));   // choosing is optional
  cart.add(p.value, qty.value, Object.keys(options).length ? options : null);
  quick.close();
}
</script>
