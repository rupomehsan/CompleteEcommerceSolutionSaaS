<template>
  <article class="bz-card">
    <Link :href="`/product/${product.slug}`" class="bz-card-img" tabindex="-1" aria-hidden="true">
      <img v-if="product.image" :src="url(product.image)" alt="" loading="lazy" />
      <span v-if="product.old" class="bz-off">-{{ Math.round(100 - (product.price * 100) / product.old) }}%</span>
    </Link>
    <div class="bz-card-body">
      <span v-if="product.category" class="bz-cat">{{ product.category }}</span>
      <h3><Link :href="`/product/${product.slug}`">{{ product.name }}</Link></h3>
      <div class="bz-card-foot">
        <span class="bz-price">{{ taka(product.price) }} <del v-if="product.old">{{ taka(product.old) }}</del></span>
        <span v-if="!product.in_stock" class="bz-out">স্টক শেষ</span>
      </div>
    </div>
  </article>
</template>

<script setup>
import { taka, url } from "../cart.js";

defineProps({ product: { type: Object, required: true } });
</script>
