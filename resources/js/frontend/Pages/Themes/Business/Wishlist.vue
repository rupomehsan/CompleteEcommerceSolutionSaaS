<template>
  <Shell :title="$t('পছন্দের তালিকা')">
    <PageBar :trail="[{ label: $t('হোম'), href: '/' }, { label: $t('পছন্দের তালিকা') }]" />
    <div class="bz-wrap bz-section">
      <h1 class="bz-page-title">{{ $t("পছন্দের তালিকা") }}</h1>

      <div v-if="loading || !wishlist.state.ready" class="bz-empty"><i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i></div>
      <template v-else-if="shown.length">
        <div class="bz-wl-bar">
          <span>{{ $t("{n}টি পণ্য", { n: shown.length }) }}</span>
          <button type="button" class="bz-btn outline sm" :disabled="!addable.length" @click="addAll"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i> {{ $t("সব কার্টে যোগ করুন") }}</button>
        </div>
        <div class="bz-grid"><ProductCard v-for="p in shown" :key="p.id" :product="p" /></div>
      </template>
      <div v-else class="bz-empty">
        <span class="bz-empty-ico"><i class="fa-regular fa-heart" aria-hidden="true"></i></span>
        <h2>{{ $t("পছন্দের তালিকা খালি") }}</h2>
        <p>{{ $t("পণ্যের হার্ট আইকনে চাপ দিলে এখানে জমা হবে।") }}</p>
        <Link href="/shop" class="bz-btn">{{ $t("পণ্য দেখুন") }}</Link>
      </div>
    </div>
    <RecentlyViewed />
  </Shell>
</template>

<script setup>
import { computed, onMounted, ref, watch } from "vue";
import { t } from "../../../Shared/i18n.js";
import Shell from "./Components/Shell.vue";
import PageBar from "./Components/PageBar.vue";
import ProductCard from "./Components/ProductCard.vue";
import RecentlyViewed from "./Components/RecentlyViewed.vue";
import { cart } from "./cart.js";
import { wishlist } from "./wishlist.js";

defineProps({ shop: Object });
const items = ref([]);
const loading = ref(true);

// the cards are fetched for the ids this browser (or account) holds; un-hearting a card removes it from the page at once
const shown = computed(() => items.value.filter((p) => wishlist.has(p.id)));
const addable = computed(() => shown.value.filter((p) => p.in_stock));

async function load() {
  const ids = wishlist.state.ids.filter((id) => !items.value.some((p) => p.id === id));
  if (!ids.length) return (loading.value = false);
  try {
    const res = await fetch(`/wishlist/items?ids=${ids.join(",")}`, { headers: { Accept: "application/json" } });
    const data = res.ok ? await res.json() : { items: [] };
    items.value = [...items.value, ...data.items];
  } finally {
    loading.value = false;
  }
}
onMounted(load);
watch(() => wishlist.state.ids.length, load);   // the list can be filled in from the server after the page opened

function addAll() {
  addable.value.forEach((p) => cart.add(p, 1, null, { open: false }));
  cart.notify(t("{n}টি পণ্য কার্টে যোগ হয়েছে", { n: addable.value.length }), true);
}
</script>
