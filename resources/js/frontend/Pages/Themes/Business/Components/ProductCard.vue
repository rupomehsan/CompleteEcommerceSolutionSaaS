<template>
  <article class="bz-card">
    <div class="bz-card-media">
      <Link :href="`/product/${product.slug}`" class="bz-card-link" :aria-label="product.name" tabindex="-1">
        <ProductImage :src="product.image" :name="product.name" :category="product.category" alt="" />
        <ProductImage v-if="product.image2" class="alt" :src="product.image2" :name="product.name" alt="" />
      </Link>
      <span class="bz-card-flags">
        <span v-if="off" class="bz-badge">-{{ off }}%</span>
        <span v-if="!product.in_stock" class="bz-badge out">{{ $t("স্টক শেষ") }}</span>
      </span>
      <div class="bz-card-actions">
        <button type="button" class="bz-heart" :class="{ on: liked }" :aria-pressed="liked" :aria-label="liked ? $t('পছন্দের তালিকা থেকে সরান') : $t('পছন্দের তালিকায় যোগ করুন')" :title="liked ? $t('পছন্দের তালিকা থেকে সরান') : $t('পছন্দের তালিকায় যোগ করুন')" @click="wishlist.toggle(product)">
          <i :class="liked ? 'fa-solid fa-heart' : 'fa-regular fa-heart'" aria-hidden="true"></i>
        </button>
        <button type="button" class="bz-qv" :aria-label="$t('{name} দ্রুত দেখুন', { name: product.name })" :title="$t('দ্রুত দেখুন')" @click="quick.show(product)">
          <i class="fa-regular fa-eye" aria-hidden="true"></i>
        </button>
      </div>
    </div>

    <div class="bz-card-body">
      <span v-if="product.category" class="bz-card-cat">{{ product.category }}</span>
      <h3><Link :href="`/product/${product.slug}`">{{ product.name }}</Link></h3>
      <div v-if="product.rating" class="bz-card-rate"><Stars :value="product.rating" /><small>({{ product.reviews }})</small></div>
      <ul v-if="product.colors?.length" class="bz-swatches" :aria-label="$t('রং')">
        <li v-for="c in product.colors" :key="c.color" :style="{ background: c.color }" :title="c.name"></li>
      </ul>
      <p class="bz-price">
        <b>{{ taka(product.price) }}</b>
        <del v-if="product.old">{{ taka(product.old) }}</del>
      </p>
      <button type="button" class="bz-btn block" :disabled="!product.in_stock" @click="order">{{ label }}</button>
    </div>
  </article>
</template>

<script setup>
import { t } from "../../../../Shared/i18n.js";
import { computed } from "vue";
import ProductImage from "./ProductImage.vue";
import Stars from "./Stars.vue";
import { cart, taka } from "../cart.js";
import { wishlist } from "../wishlist.js";
import { quick } from "../quick.js";
import { percentOff } from "../helpers.js";

const props = defineProps({ product: { type: Object, required: true } });

const off = computed(() => percentOff(props.product.price, props.product.old));
const liked = computed(() => wishlist.has(props.product.id));
const label = computed(() => t(!props.product.in_stock ? "স্টক শেষ" : "কার্টে যোগ করুন"));

/** Adds one to the cart (the cart drawer opens); size / colour can be chosen on the product page but are not required. */
const order = () => cart.add(props.product, 1, null);
</script>
