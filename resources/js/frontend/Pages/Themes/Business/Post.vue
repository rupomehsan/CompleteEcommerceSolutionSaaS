<template>
  <Shell :title="post.meta_title || post.title" :description="post.meta_description || post.excerpt">
    <article class="bz-wrap bz-section bz-article">
      <nav class="bz-crumbs" aria-label="Breadcrumb"><Link href="/">হোম</Link> / <Link href="/blog">ব্লগ</Link></nav>
      <h1>{{ post.title }}</h1>
      <time :datetime="post.date">{{ date(post.date) }}</time>
      <img v-if="post.image" :src="url(post.image)" alt="" />
      <div class="bz-text" v-html="post.content"></div>
    </article>
    <section v-if="others.length" class="bz-wrap bz-section">
      <h2>আরও পড়ুন</h2>
      <div class="bz-posts"><PostCard v-for="p in others" :key="p.slug" :post="p" /></div>
    </section>
  </Shell>
</template>

<script setup>
import Shell from "./Components/Shell.vue";
import PostCard from "./Components/PostCard.vue";
import { date, url } from "./cart.js";

defineProps({ shop: Object, post: Object, others: Array });
</script>
