<template>
  <Shell :title="heading" :description="category?.description ? plain(category.description) : ''">
    <PageBar :trail="trail" />

    <div class="bz-wrap bz-shop">
      <aside id="shop-filters" class="bz-filters" :class="{ open: filterOpen }" :aria-label="$t('ফিল্টার')" :inert="filterOpen || wide ? null : ''">
        <div class="bz-filters-head">
          <h2>{{ $t("ফিল্টার") }}</h2>
          <button type="button" class="bz-ico" :aria-label="$t('ফিল্টার বন্ধ করুন')" @click="filterOpen = false"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        </div>

        <section class="bz-fsec">
          <h3>{{ $t("ক্যাটাগরি") }}</h3>
          <ul class="bz-cattree">
            <li>
              <Link href="/shop" :class="{ on: !category }">{{ $t("সব পণ্য") }} <em>{{ total }}</em></Link>
            </li>
            <li v-for="c in top" :key="c.id">
              <Link :href="`/category/${c.slug}`" :class="{ on: category?.slug === c.slug }">{{ c.category_name }} <em>{{ c.count }}</em></Link>
              <ul v-if="expanded(c)" class="kids">
                <li v-for="k in kids(c.id)" :key="k.id">
                  <Link :href="`/category/${k.slug}`" :class="{ on: category?.slug === k.slug }">{{ k.category_name }} <em>{{ k.count }}</em></Link>
                </li>
              </ul>
            </li>
          </ul>
        </section>

        <form class="bz-fsec" @submit.prevent="apply()">
          <h3>{{ $t("দাম (৳)") }}</h3>
          <div class="bz-prices">
            <input v-model.number="form.min" class="bz-input" type="number" min="0" inputmode="numeric" :placeholder="String(bounds.min)" :aria-label="$t('সর্বনিম্ন দাম')" />
            <span aria-hidden="true">–</span>
            <input v-model.number="form.max" class="bz-input" type="number" min="0" inputmode="numeric" :placeholder="String(bounds.max)" :aria-label="$t('সর্বোচ্চ দাম')" />
          </div>
          <small>{{ $t("এই দোকানে দাম {min} থেকে {max}।", { min: taka(bounds.min), max: taka(bounds.max) }) }}</small>
          <label class="bz-check"><input v-model="form.stock" type="checkbox" /> {{ $t("শুধু স্টকে আছে এমন পণ্য") }}</label>
          <button type="submit" class="bz-btn block">{{ $t("ফিল্টার করুন") }}</button>
          <Link v-if="hasFilters" :href="basePath" class="bz-link" style="justify-content: center">{{ $t("সব ফিল্টার মুছুন") }}</Link>
        </form>
      </aside>
      <div class="bz-scrim" :class="{ on: filterOpen }" @click="filterOpen = false"></div>

      <div class="bz-results">
        <div v-if="category?.description" class="bz-cathead">
          <h1>{{ category.category_name }}</h1>
          <p>{{ plain(category.description, 260) }}</p>
        </div>

        <div class="bz-toolbar">
          <div v-if="!category?.description">
            <h1>{{ heading }}</h1>
            <p class="count">{{ $t("{n}টি পণ্য পাওয়া গেছে", { n: products.total }) }}</p>
          </div>
          <p v-else class="count">{{ $t("{n}টি পণ্য পাওয়া গেছে", { n: products.total }) }}</p>
          <div class="ctrl">
            <button type="button" class="bz-btn outline sm bz-only-mobile" aria-controls="shop-filters" @click="filterOpen = true"><i class="fa-solid fa-sliders" aria-hidden="true"></i> {{ $t("ফিল্টার") }}</button>
            <label class="bz-sr" for="shop-sort">{{ $t("সাজান") }}</label>
            <select id="shop-sort" v-model="form.sort" class="bz-input" @change="apply()">
              <option value="new">{{ $t("নতুন আগে") }}</option>
              <option value="price-low">{{ $t("দাম: কম থেকে বেশি") }}</option>
              <option value="price-high">{{ $t("দাম: বেশি থেকে কম") }}</option>
              <option value="name">{{ $t("নাম অনুযায়ী") }}</option>
            </select>
          </div>
        </div>

        <div v-if="subcats.length" class="bz-subcats">
          <Link v-for="k in subcats" :key="k.id" :href="`/category/${k.slug}`" class="bz-chip">{{ k.category_name }} <small>({{ k.count }})</small></Link>
        </div>

        <div v-if="activeChips.length" class="bz-active">
          <span class="bz-chip" v-for="chip in activeChips" :key="chip.key">
            {{ chip.label }}
            <button type="button" :aria-label="$t('{name} বাদ দিন', { name: chip.label })" @click="drop(chip.key)"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
          </span>
        </div>

        <div v-if="products.data.length" class="bz-grid cols-3">
          <ProductCard v-for="p in products.data" :key="p.id" :product="p" />
        </div>
        <div v-else class="bz-empty">
          <span class="bz-empty-ico"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></span>
          <h2>{{ $t("কোনো পণ্য পাওয়া যায়নি") }}</h2>
          <p>{{ $t("অন্য শব্দে খুঁজুন অথবা ফিল্টার বদলে দেখুন।") }}</p>
          <Link :href="basePath" class="bz-btn outline">{{ $t("ফিল্টার মুছুন") }}</Link>
        </div>

        <Pager :data="products" />
      </div>
    </div>
  </Shell>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, reactive, ref, watch } from "vue";
import { router } from "@inertiajs/vue3";
import { t } from "../../../Shared/i18n.js";
import Shell from "./Components/Shell.vue";
import PageBar from "./Components/PageBar.vue";
import ProductCard from "./Components/ProductCard.vue";
import Pager from "./Components/Pager.vue";
import { taka } from "./cart.js";
import { plainText as plain } from "./helpers.js";

const props = defineProps({
  shop: Object,
  category: { type: Object, default: null },
  filters: { type: Object, default: () => ({}) },
  products: Object,
  bounds: { type: Object, default: () => ({ min: 0, max: 0 }) },
});

// PHP sends "no filters" as [], and [].sort is a function: always work on a plain object
const flt = computed(() => (props.filters && !Array.isArray(props.filters) ? props.filters : {}));

const basePath = computed(() => (props.category ? `/category/${props.category.slug}` : "/shop"));
const heading = computed(() => props.category?.category_name || (flt.value.q ? t("“{q}” এর ফলাফল", { q: flt.value.q }) : t("সব পণ্য")));

const trail = computed(() => [
  { label: t("হোম"), href: "/" },
  { label: t("সব পণ্য"), href: props.category || flt.value.q ? "/shop" : null },
  ...(props.category?.parent ? [{ label: props.category.parent.category_name, href: `/category/${props.category.parent.slug}` }] : []),
  ...(props.category ? [{ label: props.category.category_name }] : flt.value.q ? [{ label: `“${flt.value.q}”` }] : []),
]);

/* categories */
const cats = computed(() => props.shop.categories.filter((c) => c.count > 0));
const top = computed(() => cats.value.filter((c) => !c.parent_category_id));
const kids = (id) => cats.value.filter((c) => c.parent_category_id === id);
const total = computed(() => top.value.reduce((sum, c) => sum + c.count, 0));
/** The branch of the open category shows its sub-categories. */
const expanded = (c) => kids(c.id).length && (props.category?.slug === c.slug || props.category?.parent?.slug === c.slug);
const subcats = computed(() => {
  const open = props.category && cats.value.find((c) => c.slug === props.category.slug);
  return open ? kids(open.id) : [];
});

/* filters live in the address, so a link keeps them */
const form = reactive({ min: flt.value.min ?? "", max: flt.value.max ?? "", sort: flt.value.sort || "new", stock: !!flt.value.stock });
watch(
  flt,
  (f) => Object.assign(form, { min: f.min ?? "", max: f.max ?? "", sort: f.sort || "new", stock: !!f.stock })
);

const params = () => {
  const query = {};
  if (flt.value.q) query.q = flt.value.q;
  if (form.min !== "" && form.min !== null) query.min = form.min;
  if (form.max !== "" && form.max !== null) query.max = form.max;
  if (form.sort && form.sort !== "new") query.sort = form.sort;
  if (form.stock) query.stock = 1;
  return query;
};
const filterOpen = ref(false);
const apply = (extra = null) => {
  filterOpen.value = false;
  router.get(basePath.value, extra ?? params(), { preserveState: false });
};

const has = (v) => v !== undefined && v !== null && v !== "";
const hasFilters = computed(() => ["q", "min", "max", "stock"].some((k) => has(flt.value[k])) || (has(flt.value.sort) && flt.value.sort !== "new"));
const activeChips = computed(() =>
  [
    has(flt.value.q) && { key: "q", label: t("খোঁজ: {q}", { q: flt.value.q }) },
    has(flt.value.min) && { key: "min", label: t("সর্বনিম্ন {v}", { v: taka(flt.value.min) }) },
    has(flt.value.max) && { key: "max", label: t("সর্বোচ্চ {v}", { v: taka(flt.value.max) }) },
    has(flt.value.stock) && { key: "stock", label: t("স্টকে আছে") },
  ].filter(Boolean)
);
function drop(key) {
  const query = params();
  delete query[key];
  if (key === "min") form.min = "";
  if (key === "max") form.max = "";
  apply(query);
}

/* on a phone the filters are a drawer; on a wide screen they stay in the page */
const wide = ref(true);
let media;
const sync = () => (wide.value = media.matches);
onMounted(() => {
  media = window.matchMedia("(min-width: 1000px)");
  sync();
  media.addEventListener("change", sync);
});
onBeforeUnmount(() => media?.removeEventListener("change", sync));
watch(filterOpen, (open) => document.documentElement.classList.toggle("bz-lock", open));
onBeforeUnmount(() => document.documentElement.classList.remove("bz-lock"));
</script>
