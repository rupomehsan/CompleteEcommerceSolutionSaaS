<template>
  <article class="bz-post">
    <Link :href="`/blog/${post.slug}`" tabindex="-1" aria-hidden="true"><img v-if="post.image" :src="url(post.image)" alt="" loading="lazy" /></Link>
    <time :datetime="post.date">{{ date(post.date) }}</time>
    <h3><Link :href="`/blog/${post.slug}`">{{ post.title }}</Link></h3>
    <p>{{ post.excerpt }}</p>
  </article>
</template>

<script setup>
import { date, url } from "../cart.js";

defineProps({ post: { type: Object, required: true } });
</script>
