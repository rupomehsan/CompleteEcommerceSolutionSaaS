<template>
  <Shell :title="product.meta_title || product.name" :description="seoText" :image="shareImage" bar :wa-text="waText">
    <PageBar :trail="trail">
      <div v-if="prev || next" class="bz-pn">
        <Link v-if="prev" :href="`/product/${prev.slug}`" :data-tip="prev.name" :aria-label="$t('আগের পণ্য')"><i class="fa-solid fa-chevron-left" aria-hidden="true"></i></Link>
        <span v-else aria-hidden="true"><i class="fa-solid fa-chevron-left"></i></span>
        <Link v-if="next" :href="`/product/${next.slug}`" :data-tip="next.name" :aria-label="$t('পরের পণ্য')"><i class="fa-solid fa-chevron-right" aria-hidden="true"></i></Link>
        <span v-else aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></span>
      </div>
    </PageBar>

    <div class="bz-wrap bz-pdp">
      <ProductGallery :images="product.images" :name="product.name" :category="product.category">
        <template #flags>
          <span v-if="off" class="bz-badge">-{{ off }}%</span>
          <span v-if="!product.in_stock" class="bz-badge out">{{ $t("স্টক শেষ") }}</span>
        </template>
      </ProductGallery>

      <div class="bz-buy">
        <h1>{{ product.name }}</h1>

        <div class="bz-rate">
          <template v-if="summary.total">
            <Stars :value="summary.average" />
            <a href="#reviews" @click.prevent="goReviews()">{{ summary.average }} · {{ $t("{n}টি রিভিউ", { n: summary.total }) }}</a>
          </template>
          <a v-else href="#write-review" @click.prevent="goReviews(true)">{{ $t("প্রথম রিভিউ দিন") }}</a>
        </div>

        <div class="bz-pricebox">
          <span class="now">{{ taka(product.price) }}</span>
          <del v-if="product.old">{{ taka(product.old) }}</del>
          <span v-if="off" class="save">{{ $t("{amount} সাশ্রয়", { amount: taka(product.old - product.price) }) }} · -{{ off }}%</span>
        </div>

        <p v-if="product.short" class="bz-short">{{ product.short }}</p>

        <fieldset v-for="(a, idx) in product.attributes" :key="a.name" :id="`opt-${idx}`" class="bz-opt" :class="{ bad: missing === a.name }">
          <legend class="bz-opt-title">{{ a.name }}<template v-if="chosen[a.name]">: <b>{{ chosen[a.name] }}</b></template></legend>
          <div class="bz-opt-list">
            <label v-for="o in a.options" :key="o.value">
              <input v-model="chosen[a.name]" type="radio" :name="`opt-${idx}`" :value="o.value" />
              <span><i v-if="o.color" class="bz-sw" :style="{ background: o.color }" aria-hidden="true"></i>{{ o.value }}</span>
            </label>
          </div>
        </fieldset>
        <p v-if="missing" class="bz-error" role="alert">{{ $t("আগে {name} বেছে নিন।", { name: missing }) }}</p>

        <div ref="actions" class="bz-actions">
          <div class="row">
            <Quantity v-model="qty" />
            <button type="button" class="bz-btn dark pill" :disabled="!product.in_stock" @click="addToCart"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i> {{ $t("কার্টে যোগ করুন") }}</button>
            <button type="button" class="bz-heart big" :class="{ on: liked }" :aria-pressed="liked" :aria-label="liked ? $t('পছন্দের তালিকা থেকে সরান') : $t('পছন্দের তালিকায় যোগ করুন')" :title="liked ? $t('পছন্দের তালিকা থেকে সরান') : $t('পছন্দের তালিকায় যোগ করুন')" @click="wishlist.toggle(product)"><i :class="liked ? 'fa-solid fa-heart' : 'fa-regular fa-heart'" aria-hidden="true"></i></button>
          </div>
          <button type="button" class="bz-btn lg block" :disabled="!product.in_stock" @click="orderNow">{{ $t("অর্ডার করুন") }}</button>
          <a v-if="s.whatsapp" class="bz-btn wa lg block" :href="waLink" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> {{ $t("WhatsApp এ চ্যাট করুন") }}</a>
        </div>

        <div class="bz-stock">
          <div class="line" :class="stock.state">
            <i :class="stock.state === 'out' ? 'fa-solid fa-circle-xmark' : 'fa-solid fa-circle-check'" aria-hidden="true"></i>{{ stock.text }}
          </div>
          <div v-if="stock.pct" class="bar" :class="{ low: stock.state === 'low' }" aria-hidden="true"><i :style="{ width: stock.pct + '%' }"></i></div>
        </div>

        <a v-if="askLink" class="bz-ask" :href="askLink" target="_blank" rel="noopener"><i class="fa-regular fa-circle-question" aria-hidden="true"></i> {{ $t("এই পণ্য সম্পর্কে প্রশ্ন করুন") }}</a>

        <div v-if="best.length" class="bz-topsell">
          <h2>{{ $t("টপ সেলিং পণ্য") }}</h2>
          <ul>
            <li v-for="p in best" :key="p.id">
              <Link :href="`/product/${p.slug}`" :title="`${p.name} — ${taka(p.price)}`">
                <ProductImage :src="p.image" :name="p.name" :category="p.category" alt="" />
                <span class="bz-sr">{{ p.name }}</span>
              </Link>
            </li>
          </ul>
        </div>

        <dl class="bz-meta">
          <div v-if="product.sku"><dt>SKU:</dt><dd>{{ product.sku }}</dd></div>
          <div v-if="product.category"><dt>{{ $t("ক্যাটাগরি:") }}</dt><dd><Link :href="`/category/${product.category_slug}`">{{ product.category }}</Link></dd></div>
          <div v-if="product.tags.length">
            <dt>{{ $t("ট্যাগ:") }}</dt>
            <dd><Link v-for="t in product.tags" :key="t" :href="`/shop?q=${encodeURIComponent(t)}`" class="bz-chip">{{ t }}</Link></dd>
          </div>
          <div>
            <dt>{{ $t("শেয়ার:") }}</dt>
            <dd class="bz-share">
              <a :href="`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(pageUrl)}`" target="_blank" rel="noopener" :aria-label="$t('Facebook এ শেয়ার করুন')"><i class="fa-brands fa-facebook-f" aria-hidden="true"></i></a>
              <a :href="`https://wa.me/?text=${encodeURIComponent(product.name + ' ' + pageUrl)}`" target="_blank" rel="noopener" :aria-label="$t('WhatsApp এ শেয়ার করুন')"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></a>
              <button type="button" :aria-label="$t('লিংক কপি করুন')" @click="copyLink"><i class="fa-regular fa-copy" aria-hidden="true"></i></button>
            </dd>
          </div>
        </dl>
      </div>
    </div>

    <!-- details -->
    <section class="bz-wrap bz-section tight" :aria-label="$t('পণ্যের বিস্তারিত')">
      <div class="bz-vt">
        <div class="bz-vt-list" role="tablist" aria-orientation="horizontal" :aria-label="$t('পণ্যের বিস্তারিত')" @keydown="tabKey">
          <button v-for="p in panels" :id="`tab-${p.key}`" :key="p.key" type="button" role="tab" :class="{ on: tab === p.key }" :aria-selected="tab === p.key" :aria-controls="panelId(p.key)" :tabindex="tab === p.key ? 0 : -1" @click="tab = p.key">
            {{ p.title }}
          </button>
        </div>
        <div class="bz-vt-panels">
          <div v-for="p in panels" v-show="tab === p.key" :id="panelId(p.key)" :key="p.key" class="bz-vt-panel" role="tabpanel" :aria-labelledby="`tab-${p.key}`">
            <div>
              <div class="bz-acc-body">
                <template v-if="p.key === 'desc'">
                  <div class="bz-text" v-html="product.description"></div>
                  <div v-if="videoId" class="bz-video">
                    <iframe :src="`https://www.youtube-nocookie.com/embed/${videoId}`" :title="$t('পণ্যের ভিডিও')" loading="lazy" allowfullscreen></iframe>
                  </div>
                </template>

                <template v-else-if="p.key === 'info'">
                  <table v-if="infoRows.length" class="bz-table">
                    <tbody><tr v-for="row in infoRows" :key="row[0]"><th scope="row">{{ row[0] }}</th><td>{{ row[1] }}</td></tr></tbody>
                  </table>
                  <div v-if="product.specification" class="bz-text" :style="infoRows.length ? 'margin-top: 20px' : null" v-html="product.specification"></div>
                </template>

                <template v-else-if="p.key === 'size'">
                  <img v-if="sizeIsImage" class="bz-sizechart" :src="url(product.size_chart)" :alt="$t('{name} সাইজ চার্ট', { name: product.name })" loading="lazy" />
                  <div v-else class="bz-text" v-html="product.size_chart"></div>
                </template>

                <div v-else-if="p.key === 'warranty'" class="bz-text" v-html="product.warranty"></div>

                <template v-else-if="p.key === 'reviews'">
                  <div v-if="summary.total" class="bz-rv-summary">
                    <div class="bz-rv-score">
                      <b>{{ summary.average }}</b>
                      <Stars :value="summary.average" />
                      <small>{{ $t("{n}টি রিভিউ", { n: summary.total }) }}</small>
                    </div>
                    <ul class="bz-bars">
                      <li v-for="star in [5, 4, 3, 2, 1]" :key="star">
                        <span>{{ star }} <i class="fa-solid fa-star" style="color: var(--star); font-size: 11px" aria-hidden="true"></i></span>
                        <span class="track"><i :style="{ width: share(star) + '%' }"></i></span>
                        <span>{{ summary.distribution[star] }}</span>
                      </li>
                    </ul>
                  </div>
                  <p v-else class="bz-muted" style="padding: 8px 0 4px">{{ $t("এখনো কোনো রিভিউ নেই। আপনিই প্রথম রিভিউ দিন।") }}</p>

                  <article v-for="r in reviews" :key="r.id" class="bz-rv">
                    <span class="bz-avatar">{{ initial(r.customer_name) }}</span>
                    <div>
                      <header>
                        <b>{{ r.customer_name || $t("ক্রেতা") }}</b>
                        <span v-if="r.verified_purchase" class="ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> {{ $t("যাচাইকৃত ক্রেতা") }}</span>
                        <time v-if="r.created_at" :datetime="r.created_at">{{ date(r.created_at) }}</time>
                      </header>
                      <Stars :value="Number(r.rating) || 5" />
                      <h4 v-if="r.title">{{ r.title }}</h4>
                      <p v-if="r.review_text">{{ r.review_text }}</p>
                      <div v-if="r.admin_response" class="bz-rv-reply"><b>{{ $t("দোকানের উত্তর") }}</b>{{ r.admin_response }}</div>
                    </div>
                  </article>

                  <form id="write-review" class="bz-rvform" novalidate @submit.prevent="submitReview">
                    <h3>{{ $t("রিভিউ লিখুন") }}</h3>
                    <p v-if="rv.done" class="bz-ok" role="status"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> {{ rv.done }}</p>
                    <template v-else>
                      <fieldset style="border: 0; padding: 0; margin: 0; min-inline-size: 0">
                        <legend class="bz-field" style="margin-bottom: 4px">{{ $t("আপনার রেটিং") }}</legend>
                        <div class="bz-starpick" role="radiogroup" :aria-label="$t('রেটিং')">
                          <template v-for="n in [5, 4, 3, 2, 1]" :key="n">
                            <input :id="`star-${n}`" v-model.number="form.rating" type="radio" name="rating" :value="n" />
                            <label :for="`star-${n}`" :title="$t('{n} স্টার', { n })"><i class="fa-solid fa-star" aria-hidden="true"></i><span class="bz-sr">{{ $t("{n} স্টার", { n }) }}</span></label>
                          </template>
                        </div>
                      </fieldset>
                      <div class="two">
                        <label class="bz-field">{{ $t("আপনার নাম") }} <input v-model.trim="form.name" class="bz-input" maxlength="120" autocomplete="name" required /></label>
                        <label class="bz-field">{{ $t("শিরোনাম (না দিলেও চলবে)") }} <input v-model.trim="form.title" class="bz-input" maxlength="120" /></label>
                      </div>
                      <label class="bz-field">{{ $t("আপনার মতামত") }} <textarea v-model.trim="form.text" class="bz-input" rows="4" maxlength="2000" required></textarea></label>
                      <input v-model="form.website" class="bz-hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" />
                      <p v-if="rv.error" class="bz-error" role="alert">{{ rv.error }}</p>
                      <div><button type="submit" class="bz-btn" :disabled="rv.busy">{{ rv.busy ? $t("পাঠানো হচ্ছে…") : $t("রিভিউ পাঠান") }}</button></div>
                      <small class="bz-muted">{{ $t("রিভিউ যাচাইয়ের পর প্রকাশ করা হবে।") }}</small>
                    </template>
                  </form>
                </template>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section v-if="related.length" class="bz-wrap bz-section">
      <SectionTitle :title="$t('আপনার পছন্দ হতে পারে')" :sub="$t('একই ক্যাটাগরির আরও পণ্য')" />
      <div class="bz-grid"><ProductCard v-for="p in related" :key="p.id" :product="p" /></div>
    </section>

    <RecentlyViewed :exclude="product.id" />

    <div v-if="product.in_stock" class="bz-stickybar" :class="{ on: sticky }" role="region" :aria-label="$t('দ্রুত অর্ডার')" :inert="sticky ? null : ''">
      <div class="p"><b>{{ taka(product.price) }}</b><span>{{ product.name }}</span></div>
      <button type="button" class="bz-btn dark" @click="addToCart">{{ $t("কার্টে যোগ") }}</button>
      <button type="button" class="bz-btn" @click="orderNow">{{ $t("অর্ডার করুন") }}</button>
    </div>
  </Shell>
</template>

<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, reactive, ref, watch } from "vue";
import { router } from "@inertiajs/vue3";
import { t, locale } from "../../../Shared/i18n.js";
import Shell from "./Components/Shell.vue";
import PageBar from "./Components/PageBar.vue";
import ProductGallery from "./Components/ProductGallery.vue";
import ProductCard from "./Components/ProductCard.vue";
import ProductImage from "./Components/ProductImage.vue";
import Quantity from "./Components/Quantity.vue";
import SectionTitle from "./Components/SectionTitle.vue";
import RecentlyViewed from "./Components/RecentlyViewed.vue";
import { wishlist } from "./wishlist.js";
import { recent } from "./recent.js";
import Stars from "./Components/Stars.vue";
import { cart, date, taka, url } from "./cart.js";
import { percentOff, plainText, realImage, youtubeId } from "./helpers.js";

const props = defineProps({
  shop: Object,
  product: Object,
  reviews: { type: Array, default: () => [] },
  summary: { type: Object, default: () => ({ average: 0, total: 0, distribution: {} }) },
  related: { type: Array, default: () => [] },
  top_selling: { type: Array, default: () => [] },
  prev: { type: Object, default: null },
  next: { type: Object, default: null },
});

const s = computed(() => props.shop.settings);
const best = computed(() => props.top_selling.slice(0, 6));
const liked = computed(() => wishlist.has(props.product.id));
const off = computed(() => percentOff(props.product.price, props.product.old));
const pageUrl = computed(() => (typeof window === "undefined" ? "" : `${window.location.origin}/product/${props.product.slug}`));
const seoText = computed(() => plainText(props.product.meta_description || props.product.short || props.product.description, 155));
const shareImage = computed(() => realImage(props.product.images) || "");

const trail = computed(() => [
  { label: t("হোম"), href: "/" },
  ...(props.product.category ? [{ label: props.product.category, href: `/category/${props.product.category_slug}` }] : [{ label: t("সব পণ্য"), href: "/shop" }]),
  { label: props.product.name },
]);

/* chat and questions */
const waText = computed(() => `${t("আসসালামু আলাইকুম, আমি এই পণ্যটি সম্পর্কে জানতে চাই:")} ${props.product.name} ${pageUrl.value}`);
const waLink = computed(() => `https://wa.me/${s.value.whatsapp}?text=${encodeURIComponent(waText.value)}`);
const askLink = computed(() => {
  if (s.value.whatsapp) return `https://wa.me/${s.value.whatsapp}?text=${encodeURIComponent(`${t("আমার একটি প্রশ্ন আছে —")} ${props.product.name} ${pageUrl.value}`)}`;
  if (s.value.messenger) return s.value.messenger;
  if (s.value.email) return `mailto:${s.value.email}?subject=${encodeURIComponent(props.product.name)}`;
  return "";
});
async function copyLink() {
  try {
    await navigator.clipboard.writeText(pageUrl.value);
    cart.notify(t("লিংক কপি হয়েছে"));
  } catch {
    cart.notify(t("লিংক কপি করা যায়নি"));
  }
}

/* stock */
const stock = computed(() => {
  const p = props.product;
  if (!p.in_stock) return { state: "out", text: t("স্টক শেষ"), pct: 0 };
  if (p.quantity === null || p.quantity === undefined) return { state: "in", text: t("স্টকে আছে"), pct: 0 };
  const pct = Math.max(8, Math.min(100, Math.round((p.quantity / 50) * 100)));
  return p.low_stock ? { state: "low", text: t("মাত্র {n}টি বাকি আছে", { n: p.quantity }), pct } : { state: "in", text: t("স্টকে আছে ({n}টি)", { n: p.quantity }), pct };
});

/* options and cart */
const qty = ref(1);
const chosen = reactive({});
const missing = ref("");
const actions = ref(null);

function resetChoices() {
  qty.value = 1;
  missing.value = "";
  Object.keys(chosen).forEach((key) => delete chosen[key]);
  // an attribute with one choice needs no choosing
  props.product.attributes.forEach((a) => a.options.length === 1 && (chosen[a.name] = a.options[0].value));
}
resetChoices();

// The warning goes away as soon as the option is chosen
watch(chosen, () => {
  if (missing.value && chosen[missing.value]) missing.value = "";
});

// Size / colour are optional: the buyer may add to cart without choosing (the shop confirms it by phone); only what was picked is kept
const picked = () => {
  const options = Object.fromEntries(Object.entries(chosen).filter(([, v]) => v));
  return Object.keys(options).length ? options : null;
};

function addToCart() {
  cart.add(props.product, qty.value, picked());
}
function orderNow() {
  cart.add(props.product, qty.value, picked(), { open: false });
  router.visit("/checkout");
}

/* mobile bar: appears once the real buttons have scrolled away */
const sticky = ref(false);
let observer;
onMounted(() => {
  if (!("IntersectionObserver" in window) || !actions.value) return;
  observer = new IntersectionObserver(([entry]) => (sticky.value = !entry.isIntersecting && entry.boundingClientRect.top < 0));
  observer.observe(actions.value);
});
onBeforeUnmount(() => observer?.disconnect());

/* details accordion */
const videoId = computed(() => youtubeId(props.product.video_url));
const sizeIsImage = computed(() => /\.(png|jpe?g|webp|gif|svg|avif)(\?.*)?$/i.test(props.product.size_chart || ""));
const FACT_LABELS = { brand: "ব্র্যান্ড", model: "মডেল", unit: "একক", type: "ধরন", code: "কোড", fabric: "ফ্যাব্রিক", gsm: "ফ্যাব্রিকের GSM/আউন্স", chest: "বুক", length: "লম্বা", sleeve: "হাতা", waist: "কোমর", ratio: "সাইজ রেশিও" };
const infoRows = computed(() => {
  const p = props.product;
  return [
    p.weight && [t("ওজন"), /^\d+(\.\d+)?$/.test(String(p.weight)) ? t("{n} কেজি", { n: p.weight }) : p.weight],
    p.sku && ["SKU", p.sku],
    p.category && [t("ক্যাটাগরি"), p.category],
    ...Object.entries(p.facts || {}).map(([k, v]) => [t(FACT_LABELS[k] || k), v]),
    ...p.attributes.map((a) => [a.name, a.options.map((o) => o.value).join(", ")]),
  ].filter(Boolean);
});
const panels = computed(() =>
  [
    props.product.description && { key: "desc", title: t("বিবরণ") },
    (infoRows.value.length || props.product.specification) && { key: "info", title: t("অতিরিক্ত তথ্য") },
    props.product.size_chart && { key: "size", title: t("সাইজ চার্ট") },
    props.product.warranty && { key: "warranty", title: t("ওয়ারেন্টি ও রিটার্ন পলিসি") },
    { key: "reviews", title: t("রিভিউ ({n})", { n: props.summary.total }) },
  ].filter(Boolean)
);
const tab = ref(panels.value[0].key);
const panelId = (key) => (key === "reviews" ? "reviews" : `pnl-${key}`);
/** Arrow keys move through the tabs, like any tab list */
function tabKey(e) {
  const keys = panels.value.map((p) => p.key);
  const i = keys.indexOf(tab.value);
  const to = { ArrowDown: i + 1, ArrowRight: i + 1, ArrowUp: i - 1, ArrowLeft: i - 1, Home: 0, End: keys.length - 1 }[e.key];
  if (to === undefined) return;
  e.preventDefault();
  tab.value = keys[(to + keys.length) % keys.length];
  nextTick(() => document.getElementById(`tab-${tab.value}`)?.focus());
}

function goReviews(write = false) {
  tab.value = "reviews";
  nextTick(() => document.getElementById(write ? "write-review" : "reviews")?.scrollIntoView({ behavior: "smooth", block: "start" }));
}
onMounted(() => window.location.hash === "#reviews" && goReviews());

// remember what this visitor looked at (shown under "recently viewed")
const remember = () => recent.add({ ...props.product, image: props.product.images?.[0] ?? props.product.image, image2: props.product.images?.[1] ?? null });
onMounted(remember);

// Opening a related product reuses this component
watch(
  () => props.product.id,
  () => {
    remember();
    resetChoices();
    tab.value = panels.value[0].key;
    rv.done = "";
    rv.error = "";
  }
);

/* reviews */
const initial = (text) => Array.from((text || t("ক্রেতা")).trim())[0]?.toUpperCase();
const share = (star) => (props.summary.total ? Math.round(((props.summary.distribution[star] || 0) / props.summary.total) * 100) : 0);
const form = reactive({ name: "", rating: 0, title: "", text: "", website: "" });
const rv = reactive({ busy: false, error: "", done: "" });

async function submitReview() {
  rv.error = "";
  if (!form.rating) return (rv.error = t("স্টার দিয়ে রেটিং বেছে নিন।"));
  if (!form.name) return (rv.error = t("আপনার নাম লিখুন।"));
  if (form.text.length < 5) return (rv.error = t("আপনার মতামত লিখুন।"));

  rv.busy = true;
  try {
    const res = await fetch(`/api/v1/public/products/${encodeURIComponent(props.product.slug)}/reviews`, {
      method: "POST",
      headers: { "Content-Type": "application/json", Accept: "application/json", "X-Lang": locale.value },
      body: JSON.stringify({ customer_name: form.name, rating: form.rating, title: form.title || null, review_text: form.text, website: form.website }),
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok || data.status === "error") {
      const first = Object.values(data.errors || {})[0];
      throw new Error((Array.isArray(first) ? first[0] : null) || data.message || t("কিছু একটা ভুল হয়েছে, আবার চেষ্টা করুন।"));
    }
    rv.done = data.message || t("ধন্যবাদ! আপনার রিভিউ যাচাইয়ের পর প্রকাশ করা হবে।");
    Object.assign(form, { name: "", rating: 0, title: "", text: "", website: "" });
  } catch (e) {
    rv.error = e instanceof TypeError ? t("ইন্টারনেট সংযোগে সমস্যা। আবার চেষ্টা করুন।") : e.message;
  } finally {
    rv.busy = false;
  }
}
</script>
