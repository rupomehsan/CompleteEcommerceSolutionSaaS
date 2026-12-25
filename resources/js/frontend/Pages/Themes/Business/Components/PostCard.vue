<template>
  <article class="bz-post">
    <Link :href="`/blog/${post.slug}`" class="bz-post-img" tabindex="-1" aria-hidden="true">
      <ProductImage :src="post.image" :name="post.title" icon="fa-regular fa-newspaper" />
    </Link>
    <div class="bz-post-body">
      <time v-if="post.date" :datetime="post.date"><i class="fa-regular fa-calendar" aria-hidden="true"></i> {{ date(post.date) }}</time>
      <h3><Link :href="`/blog/${post.slug}`">{{ post.title }}</Link></h3>
      <p v-if="post.excerpt">{{ post.excerpt }}</p>
      <Link :href="`/blog/${post.slug}`" class="bz-link">{{ $t("আরও পড়ুন") }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></Link>
    </div>
  </article>
</template>

<script setup>
import ProductImage from "./ProductImage.vue";
import { date } from "../cart.js";

defineProps({ post: { type: Object, required: true } });
</script>
