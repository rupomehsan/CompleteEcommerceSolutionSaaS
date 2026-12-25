<template>
  <Shell :description="about" :template="tpl">
    <h1 class="bz-sr">{{ name }}</h1>

    <!-- one column of sections: the template only changes their order and look (templates.css) -->
    <div class="bz-home">
    <div data-sec="hero"><HeroSlider :slides="heroSlides" /></div>

    <!-- why shop with us: right under the first screen (the shop's own list, else what every shop here really offers) -->
    <section v-if="!benefits.length" data-sec="trust" class="bz-wrap bz-section trust" :aria-label="$t('কেন আমাদের থেকে কিনবেন')">
      <div class="bz-features">
        <div v-for="b in basics" :key="b.title" class="bz-feature">
          <span class="ico"><i :class="b.icon" aria-hidden="true"></i></span>
          <div><b>{{ b.title }}</b><small>{{ b.text }}</small></div>
        </div>
      </div>
    </section>
    <section v-else data-sec="trust" class="bz-wrap bz-section trust" :aria-label="$t('কেন আমাদের থেকে কিনবেন')">
      <div class="bz-features">
        <div v-for="b in benefits" :key="b.id" class="bz-feature">
          <span class="ico">
            <img v-if="b.icon_image" :src="url(b.icon_image)" alt="" loading="lazy" />
            <i v-else-if="/^fa[a-z-]*\s/.test(b.icon || '')" :class="b.icon" aria-hidden="true"></i>
            <template v-else>{{ b.icon || "✓" }}</template>
          </span>
          <div>
            <b>{{ b.title }}</b>
            <small v-if="b.description">{{ b.description }}</small>
          </div>
        </div>
      </div>
    </section>

    <!-- shop by category -->
    <section v-if="tiles.length" data-sec="cats" class="bz-wrap bz-section tight" aria-labelledby="home-cats">
      <SectionTitle id="home-cats" :title="$t('ক্যাটাগরি অনুযায়ী কিনুন')" :sub="$t('আপনার পছন্দের ক্যাটাগরি বেছে নিন')" />
      <div class="bz-cats">
        <Link v-for="c in tiles" :key="c.id" :href="`/category/${c.slug}`" class="bz-cat">
          <span class="bz-cat-img"><ProductImage :src="c.category_image" :name="c.category_name" alt="" /></span>
          <b>{{ c.category_name }}</b>
          <small>{{ $t("{n}টি পণ্য", { n: c.count }) }}</small>
        </Link>
      </div>
    </section>

    <!-- new / featured / best selling -->
    <section data-sec="products" class="bz-wrap bz-section" aria-labelledby="home-products">
      <SectionTitle id="home-products" :title="$t('আমাদের কালেকশন')" :sub="$t('সদ্য যোগ হওয়া, সেরা বিক্রি আর ফিচার্ড পণ্য এক জায়গায়')" />
      <div v-if="tabList.length > 1" class="bz-tabs" role="tablist" :aria-label="$t('পণ্যের ধরন')">
        <button v-for="tb in tabList" :key="tb.key" type="button" role="tab" :aria-selected="tab === tb.key" :class="{ on: tab === tb.key }" @click="tab = tb.key">{{ $t(tb.label) }}</button>
      </div>
      <div v-if="shown.length" class="bz-grid" role="tabpanel">
        <ProductCard v-for="p in shown" :key="p.id" :product="p" />
      </div>
      <div v-else class="bz-empty">
        <span class="bz-empty-ico"><i class="fa-solid fa-box-open" aria-hidden="true"></i></span>
        <h2>{{ $t("শীঘ্রই নতুন পণ্য আসছে") }}</h2>
        <p>{{ $t("কিছুক্ষণ পর আবার দেখুন।") }}</p>
      </div>
      <div v-if="shown.length" class="bz-more"><Link href="/shop" class="bz-btn outline lg">{{ $t("আরও পণ্য দেখুন") }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></Link></div>
    </section>

    <!-- promo banners -->
    <section v-if="banners.length" data-sec="banners" class="bz-wrap bz-section tight" :aria-label="$t('অফার')">
      <div class="bz-banners" :class="`n${Math.min(banners.length, 3)}`">
        <div v-for="b in banners" :key="b.id" class="bz-banner" :class="{ plain: !b.banner_image }" :style="bannerStyle(b)">
          <img v-if="b.banner_image" :src="url(b.banner_image)" :alt="b.alt_text || b.title || ''" loading="lazy" />
          <div>
            <h3 v-if="b.title">{{ b.title }}</h3>
            <p v-if="b.description">{{ b.description }}</p>
            <SmartLink v-if="b.button_link || b.button_text" :href="b.button_link" class="bz-link">{{ b.button_text || $t("দেখুন") }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></SmartLink>
          </div>
        </div>
      </div>
    </section>

    <!-- one block per busy category -->
    <section v-for="block in sections" :key="block.category.slug" data-sec="blocks" class="bz-wrap bz-section tight" :aria-label="block.category.name">
      <div class="bz-st-row">
        <SectionTitle :title="block.category.name" :sub="$t('{n}টি পণ্য', { n: block.category.count })" left />
        <Link :href="`/category/${block.category.slug}`" class="bz-link">{{ $t("সব দেখুন") }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></Link>
      </div>
      <div class="bz-grid"><ProductCard v-for="p in block.products.slice(0, 4)" :key="p.id" :product="p" /></div>
    </section>

    <div data-sec="recent"><RecentlyViewed /></div>

    <!-- customer words -->
    <section v-if="testimonials.length" data-sec="voices" class="bz-wrap bz-section" aria-labelledby="home-voices">
      <SectionTitle id="home-voices" :title="$t('ক্রেতারা যা বলছেন')" :sub="$t('আমাদের ক্রেতাদের অভিজ্ঞতা')" />
      <div class="bz-quotes">
        <figure v-for="t in voices" :key="t.id" class="bz-quote">
          <Stars :value="Number(t.rating) || 5" />
          <blockquote>{{ t.testimonial_text }}</blockquote>
          <footer>
            <span class="bz-avatar"><img v-if="realImage([t.customer_image])" :src="url(t.customer_image)" alt="" loading="lazy" /><template v-else>{{ initial(t.customer_name) }}</template></span>
            <div>
              <b>{{ t.customer_name }}</b>
              <small v-if="t.customer_location">{{ t.customer_location }}</small>
            </div>
          </footer>
        </figure>
      </div>
    </section>

    <!-- blog -->
    <section v-if="posts.length" data-sec="blog" class="bz-wrap bz-section tight" aria-labelledby="home-blog">
      <div class="bz-st-row">
        <SectionTitle id="home-blog" :title="$t('আমাদের ব্লগ')" :sub="$t('টিপস, গাইড আর নতুন খবর')" left />
        <Link href="/blog" class="bz-link">{{ $t("সব লেখা") }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></Link>
      </div>
      <div class="bz-posts" :class="`n${Math.min(posts.length, 3)}`"><PostCard v-for="p in posts" :key="p.slug" :post="p" /></div>
    </section>
    </div>
  </Shell>
</template>

<script setup>
import { t } from "../../../Shared/i18n.js";
import { computed, ref } from "vue";
import { usePage } from "@inertiajs/vue3";
import "./templates.css";
import Shell from "./Components/Shell.vue";
import HeroSlider from "./Components/HeroSlider.vue";
import ProductCard from "./Components/ProductCard.vue";
import ProductImage from "./Components/ProductImage.vue";
import PostCard from "./Components/PostCard.vue";
import SectionTitle from "./Components/SectionTitle.vue";
import RecentlyViewed from "./Components/RecentlyViewed.vue";
import SmartLink from "./Components/SmartLink.vue";
import Stars from "./Components/Stars.vue";
import { url } from "./cart.js";
import { inkFor, realImage } from "./helpers.js";

const props = defineProps({
  shop: Object,
  slides: { type: Array, default: () => [] },
  banners: { type: Array, default: () => [] },
  tabs: { type: Object, default: () => ({}) },
  sections: { type: Array, default: () => [] },
  benefits: { type: Array, default: () => [] },
  testimonials: { type: Array, default: () => [] },
  posts: { type: Array, default: () => [] },
});

/** Home page template chosen in Settings → Website Template (t1 = the original look) */
const tpl = computed(() => usePage().props.homeTemplate || "t1");

const name = computed(() => props.shop.settings.site_name || "Shop");
const basics = computed(() =>
  [
    { icon: "fa-solid fa-money-bill-wave", title: t("ক্যাশ অন ডেলিভারি"), text: t("পণ্য হাতে পেয়ে টাকা দিন") },
    { icon: "fa-solid fa-truck-fast", title: t("সারা দেশে ডেলিভারি"), text: t("আপনার এলাকা বেছে নিলেই চার্জ দেখুন") },
    { icon: "fa-solid fa-location-dot", title: t("অর্ডার ট্র্যাক করুন"), text: t("অর্ডার নম্বর দিয়ে যেকোনো সময়") },
    String(props.shop.settings.phone || "").trim() && { icon: "fa-solid fa-headset", title: t("হটলাইন"), text: String(props.shop.settings.phone).split(/[,/;|]/)[0].trim() },
  ].filter(Boolean)
);
const about = computed(() => props.shop.settings.about || "");
const initial = (text) => Array.from((text || "?").trim())[0]?.toUpperCase();

/* a shop that has not made a hero slide yet still gets a proper first screen */
const heroSlides = computed(() =>
  props.slides.length
    ? props.slides
    : [{ id: 0, heading: name.value, subheading: props.shop.settings.about ? "" : t("স্বাগতম"), description: props.shop.settings.about || "", button_text: t("কেনাকাটা শুরু করুন"), button_link: "/shop" }]
);

/* shop by category: top-level first, then sub-categories, only those that have products */
const tiles = computed(() => {
  const withProducts = props.shop.categories.filter((c) => c.count > 0);
  return [...withProducts.filter((c) => !c.parent_category_id), ...withProducts.filter((c) => c.parent_category_id)].slice(0, 10);
});

/* a full row of three on a wide screen */
const voices = computed(() => (props.testimonials.length > 3 ? props.testimonials.slice(0, props.testimonials.length - (props.testimonials.length % 3)) : props.testimonials));

const TABS = [
  { key: "new", label: "নতুন পণ্য" },
  { key: "featured", label: "ফিচার্ড" },
  { key: "best", label: "বেস্ট সেলিং" },
];
const tabList = computed(() => TABS.filter((tb) => (props.tabs[tb.key] || []).length));
const tab = ref(tabList.value[0]?.key || "new");
const shown = computed(() => props.tabs[tab.value] || []);

const bannerStyle = (b) =>
  !b.banner_image && /^#[0-9a-f]{6}$/i.test(b.background_color || "")
    ? { background: `linear-gradient(120deg, ${b.background_color}, color-mix(in srgb, ${b.background_color} 60%, #000))`, color: inkFor(b.background_color) }
    : null;
</script>
