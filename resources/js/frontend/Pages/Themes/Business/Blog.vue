<template>
  <Shell :title="$t('ব্লগ')" :description="$t('আমাদের সর্বশেষ লেখা, টিপস আর খবর')">
    <PageBar :trail="[{ label: $t('হোম'), href: '/' }, { label: $t('ব্লগ') }]" />

    <div class="bz-wrap bz-section">
      <SectionTitle :title="$t('আমাদের ব্লগ')" :sub="$t('টিপস, গাইড আর নতুন খবর')" />
      <div v-if="posts.data.length" class="bz-posts" :class="`n${Math.min(posts.data.length, 3)}`"><PostCard v-for="p in posts.data" :key="p.slug" :post="p" /></div>
      <div v-else class="bz-empty">
        <span class="bz-empty-ico"><i class="fa-regular fa-newspaper" aria-hidden="true"></i></span>
        <h2>{{ $t("এখনো কোনো লেখা প্রকাশ হয়নি") }}</h2>
        <p>{{ $t("শীঘ্রই নতুন লেখা আসছে।") }}</p>
      </div>
      <Pager :data="posts" />
    </div>
  </Shell>
</template>

<script setup>
import Shell from "./Components/Shell.vue";
import PageBar from "./Components/PageBar.vue";
import PostCard from "./Components/PostCard.vue";
import Pager from "./Components/Pager.vue";
import SectionTitle from "./Components/SectionTitle.vue";

defineProps({ shop: Object, posts: Object });
</script>
