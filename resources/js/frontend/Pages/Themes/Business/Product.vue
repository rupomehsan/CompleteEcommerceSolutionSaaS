<template>
  <Shell :title="product.name" :description="plain">
    <div class="bz-wrap bz-section">
      <nav class="bz-crumbs" aria-label="Breadcrumb"><Link href="/">হোম</Link> / <Link href="/shop">সব পণ্য</Link> / <span>{{ product.name }}</span></nav>

      <div class="bz-product">
        <div>
          <div class="bz-photo"><img v-if="photo" :src="url(photo)" :alt="product.name" /></div>
          <div v-if="product.images.length > 1" class="bz-thumbs">
            <button v-for="(image, i) in product.images" :key="image + i" type="button" :class="{ on: image === photo }" :aria-label="`ছবি ${i + 1}`" @click="photo = image"><img :src="url(image)" alt="" /></button>
          </div>
        </div>

        <div>
          <span v-if="product.category" class="bz-cat">{{ product.category }}</span>
          <h1>{{ product.name }}</h1>
          <p class="bz-price big">{{ taka(product.price) }} <del v-if="product.old">{{ taka(product.old) }}</del></p>

          <fieldset v-for="a in product.attributes" :key="a.name" class="bz-options">
            <legend>{{ a.name }}<b v-if="chosen[a.name]">: {{ chosen[a.name] }}</b></legend>
            <label v-for="o in a.options" :key="o.value" :class="{ on: chosen[a.name] === o.value }">
              <input v-model="chosen[a.name]" type="radio" :name="a.name" :value="o.value" />
              <i v-if="o.color" :style="{ background: o.color }" aria-hidden="true"></i>{{ o.value }}
            </label>
          </fieldset>
          <p v-if="missing" class="bz-error" role="alert">আগে {{ missing }} বেছে নিন।</p>

          <div class="bz-row">
            <Quantity v-model="qty" />
            <button type="button" class="bz-btn" :disabled="!product.in_stock" @click="add(false)">কার্টে যোগ করুন</button>
            <button type="button" class="bz-btn ghost" :disabled="!product.in_stock" @click="add(true)">এখনই কিনুন</button>
          </div>
          <p v-if="!product.in_stock" class="bz-error">এই পণ্যটির স্টক শেষ।</p>
          <p v-if="product.sku" class="bz-muted">SKU: {{ product.sku }}</p>
          <div v-if="product.description" class="bz-text" v-html="product.description"></div>
        </div>
      </div>

      <section v-if="reviews.length" class="bz-section">
        <h2>রিভিউ</h2>
        <div class="bz-quotes">
          <figure v-for="r in reviews" :key="r.id">
            <div class="bz-stars" :aria-label="`${stars(r.rating)} স্টার`">{{ "★".repeat(stars(r.rating)) }}</div>
            <blockquote>{{ r.review_text }}</blockquote>
            <figcaption>{{ r.customer_name }}<small v-if="r.verified_purchase">, যাচাই করা ক্রেতা</small></figcaption>
          </figure>
        </div>
      </section>

      <section v-if="related.length" class="bz-section">
        <h2>একই রকম পণ্য</h2>
        <div class="bz-grid"><ProductCard v-for="p in related" :key="p.id" :product="p" /></div>
      </section>
    </div>
  </Shell>
</template>

<script setup>
import { computed, reactive, ref, watch } from "vue";
import { router } from "@inertiajs/vue3";
import Shell from "./Components/Shell.vue";
import ProductCard from "./Components/ProductCard.vue";
import Quantity from "./Components/Quantity.vue";
import { cart, taka, url } from "./cart.js";

const props = defineProps({ shop: Object, product: Object, reviews: Array, related: Array });
const photo = ref(props.product.images[0] || null);
const qty = ref(1);
const chosen = reactive({});
const missing = ref("");
const stars = (rating) => Math.max(1, Math.min(5, rating || 5));
const plain = computed(() => (props.product.description || "").replace(/<[^>]*>/g, " ").replace(/\s+/g, " ").trim().slice(0, 155));

// Opening a related product reuses this component
watch(
  () => props.product.id,
  () => {
    photo.value = props.product.images[0] || null;
    qty.value = 1;
    missing.value = "";
    Object.keys(chosen).forEach((key) => delete chosen[key]);
  }
);

// The warning goes away as soon as the option is chosen
watch(chosen, () => {
  if (missing.value && chosen[missing.value]) missing.value = "";
});

function add(buy) {
  missing.value = props.product.attributes.find((a) => !chosen[a.name])?.name || "";
  if (missing.value) return;
  cart.add(props.product, qty.value, props.product.attributes.length ? { ...chosen } : null);
  if (buy) router.visit("/checkout");
}
</script>
