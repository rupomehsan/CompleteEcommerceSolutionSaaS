<template>
  <Shell :title="post.meta_title || post.title" :description="post.meta_description || post.excerpt" :image="post.image || ''">
    <PageBar :trail="[{ label: $t('হোম'), href: '/' }, { label: $t('ব্লগ'), href: '/blog' }, { label: post.title }]" />

    <article class="bz-wrap bz-section">
      <div class="bz-article">
        <h1>{{ post.title }}</h1>
        <p v-if="post.date" class="meta"><i class="fa-regular fa-calendar" aria-hidden="true"></i><time :datetime="post.date">{{ date(post.date) }}</time></p>
        <img v-if="isReal" :src="url(post.image)" :alt="post.title" />
        <div class="bz-text" v-html="post.content"></div>
      </div>
    </article>

    <section v-if="others.length" class="bz-wrap bz-section tight">
      <SectionTitle :title="$t('আরও পড়ুন')" />
      <div class="bz-posts"><PostCard v-for="p in others" :key="p.slug" :post="p" /></div>
    </section>
  </Shell>
</template>

<script setup>
import { computed } from "vue";
import Shell from "./Components/Shell.vue";
import PageBar from "./Components/PageBar.vue";
import PostCard from "./Components/PostCard.vue";
import SectionTitle from "./Components/SectionTitle.vue";
import { date, url } from "./cart.js";
import { isPlaceholder } from "./helpers.js";

const props = defineProps({ shop: Object, post: Object, others: Array });
const isReal = computed(() => !isPlaceholder(props.post.image));
</script>
