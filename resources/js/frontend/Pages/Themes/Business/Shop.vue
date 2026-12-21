<template>
  <Shell :title="heading">
    <div class="bz-wrap bz-section">
      <nav class="bz-crumbs" aria-label="Breadcrumb">
        <Link href="/">হোম</Link> / <template v-if="category"><Link href="/shop">সব পণ্য</Link> / </template><span>{{ heading }}</span>
      </nav>
      <h1>{{ heading }}</h1>

      <form class="bz-filters" @submit.prevent="apply">
        <label>সাজান
          <select v-model="form.sort" @change="apply">
            <option value="new">নতুন আগে</option>
            <option value="price-low">কম দাম আগে</option>
            <option value="price-high">বেশি দাম আগে</option>
            <option value="name">নাম অনুযায়ী</option>
          </select>
        </label>
        <label>সর্বনিম্ন ৳ <input v-model="form.min" type="number" min="0" inputmode="numeric" /></label>
        <label>সর্বোচ্চ ৳ <input v-model="form.max" type="number" min="0" inputmode="numeric" /></label>
        <button class="bz-btn small">দেখান</button>
        <span class="bz-total">{{ products.total }}টি পণ্য</span>
      </form>

      <div v-if="products.data.length" class="bz-grid"><ProductCard v-for="p in products.data" :key="p.id" :product="p" /></div>
      <div v-else class="bz-empty">
        <p>এখানে কোনো পণ্য পাওয়া যায়নি।</p>
        <Link href="/shop" class="bz-btn">সব পণ্য দেখুন</Link>
      </div>
      <Pager :data="products" />
    </div>
  </Shell>
</template>

<script setup>
import { computed, reactive } from "vue";
import { router } from "@inertiajs/vue3";
import Shell from "./Components/Shell.vue";
import ProductCard from "./Components/ProductCard.vue";
import Pager from "./Components/Pager.vue";

const props = defineProps({ shop: Object, category: Object, filters: Object, products: Object });
const heading = computed(() => props.category?.category_name || (props.filters.q ? `“${props.filters.q}” এর ফলাফল` : "সব পণ্য"));
const form = reactive({ sort: props.filters.sort || "new", min: props.filters.min ?? "", max: props.filters.max ?? "" });

function apply() {
  const query = { q: props.filters.q, sort: form.sort === "new" ? null : form.sort, min: form.min, max: form.max };
  router.get(window.location.pathname, Object.fromEntries(Object.entries(query).filter(([, v]) => v !== null && v !== undefined && v !== "")), { preserveScroll: true });
}
</script>
