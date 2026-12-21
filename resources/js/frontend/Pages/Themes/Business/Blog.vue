<template>
  <Shell title="ব্লগ">
    <div class="bz-wrap bz-section">
      <h1>ব্লগ</h1>
      <div v-if="posts.data.length" class="bz-posts"><PostCard v-for="p in posts.data" :key="p.slug" :post="p" /></div>
      <div v-else class="bz-empty"><p>এখনো কোনো লেখা প্রকাশ হয়নি।</p></div>
      <Pager :data="posts" />
    </div>
  </Shell>
</template>

<script setup>
import Shell from "./Components/Shell.vue";
import PostCard from "./Components/PostCard.vue";
import Pager from "./Components/Pager.vue";

defineProps({ shop: Object, posts: Object });
</script>
