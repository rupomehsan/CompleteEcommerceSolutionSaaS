<template>
  <Head :title="pageTitle">
    <meta v-if="metaDesc" head-key="description" name="description" :content="metaDesc" />
    <meta head-key="og:site_name" property="og:site_name" :content="name" />
    <meta head-key="og:title" property="og:title" :content="pageTitle" />
    <meta v-if="metaDesc" head-key="og:description" property="og:description" :content="metaDesc" />
    <meta v-if="ogImage" head-key="og:image" property="og:image" :content="ogImage" />
    <meta head-key="theme-color" name="theme-color" :content="brand" />
  </Head>

  <div class="theme-business" :class="[{ 'has-bar': bar, 'has-tabs': !bar }, template ? `tpl-${template}` : '']" :style="vars">
    <a class="bz-skip" href="#main">{{ $t("মূল অংশে যান") }}</a>

    <!-- scrolling announcement bar -->
    <div v-if="notes.length" class="bz-ann" role="region" :aria-label="$t('ঘোষণা')" :style="{ '--ann-time': annTime }">
      <div class="bz-ann-track">
        <ul v-for="copy in 2" :key="copy" :class="{ dup: copy === 2 }" :aria-hidden="copy === 2 ? 'true' : null">
          <template v-for="round in rep" :key="round">
            <li v-for="(text, k) in notes" :key="round + '-' + k" :class="{ dup: round > 1 }" :aria-hidden="round > 1 ? 'true' : null">{{ text }}</li>
          </template>
        </ul>
      </div>
    </div>

    <header class="bz-header" :class="{ stuck }">
      <div class="bz-wrap bz-bar">
        <button type="button" class="bz-ico bz-burger" :aria-label="$t('মেনু খুলুন')" :aria-expanded="menu" @click="menu = true"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>

        <Link href="/" class="bz-brand" :aria-label="$t('{name} — হোম', { name })">
          <img v-if="logo" :src="logo" :alt="name" @error="logoFailed = true" />
          <template v-else>
            <span class="bz-mark" aria-hidden="true">{{ initial }}</span>
            <span class="bz-wordmark">{{ name }}</span>
          </template>
        </Link>

        <nav class="bz-nav" :aria-label="$t('প্রধান মেনু')">
          <ul>
            <li><Link href="/" :class="{ on: path === '/' }">{{ $t("হোম") }}</Link></li>
            <li><Link href="/shop" :class="{ on: path === '/shop' }">{{ $t("সব পণ্য") }}</Link></li>
            <li v-for="c in navTop" :key="c.id" :class="{ has: kids(c.id).length }">
              <Link :href="`/category/${c.slug}`" :class="{ on: inCat(c) }">{{ c.category_name }}<i v-if="kids(c.id).length" class="fa-solid fa-chevron-down" aria-hidden="true"></i></Link>
              <div v-if="kids(c.id).length" class="bz-drop">
                <Link :href="`/category/${c.slug}`">{{ $t("সব {name}", { name: c.category_name }) }} <em>{{ c.count }}</em></Link>
                <Link v-for="k in kids(c.id)" :key="k.id" :href="`/category/${k.slug}`">{{ k.category_name }} <em>{{ k.count }}</em></Link>
              </div>
            </li>
            <li v-if="navMore.length" class="has">
              <button type="button" aria-haspopup="true">{{ $t("আরও") }} <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></button>
              <div class="bz-drop">
                <Link v-for="c in navMore" :key="c.id" :href="`/category/${c.slug}`">{{ c.category_name }} <em>{{ c.count }}</em></Link>
              </div>
            </li>
            <li v-if="shop.has_blog"><Link href="/blog" :class="{ on: path.startsWith('/blog') }">{{ $t("ব্লগ") }}</Link></li>
          </ul>
        </nav>

        <div class="bz-tools">
          <LangSwitch />
          <a v-if="firstPhone" class="bz-hotline" :href="`tel:${tel}`">
            <i class="fa-solid fa-phone-volume" aria-hidden="true"></i>
            <span><small>{{ $t("হটলাইন") }}</small><b>{{ firstPhone }}</b></span>
          </a>
          <button type="button" class="bz-ico" :aria-label="searching ? $t('সার্চ বন্ধ করুন') : $t('পণ্য খুঁজুন')" :aria-expanded="searching" @click="toggleSearch">
            <i :class="searching ? 'fa-solid fa-xmark' : 'fa-solid fa-magnifying-glass'" aria-hidden="true"></i>
          </button>
          <Link href="/wishlist" class="bz-ico bz-wl-ico" :aria-label="$t('পছন্দের তালিকা, {n}টি পণ্য', { n: wishlist.count.value })" :title="$t('পছন্দের তালিকা')">
            <i :class="wishlist.count.value ? 'fa-solid fa-heart' : 'fa-regular fa-heart'" aria-hidden="true"></i>
            <span v-if="wishlist.count.value" class="bz-count">{{ wishlist.count.value }}</span>
          </Link>
          <Link :href="me ? '/account' : '/account/login'" class="bz-ico bz-acc-ico" :class="{ on: me }" :aria-label="me ? $t('আমার অ্যাকাউন্ট') : $t('লগইন')" :title="me ? me.name : $t('লগইন')">
            <i :class="me ? 'fa-solid fa-circle-user' : 'fa-regular fa-user'" aria-hidden="true"></i>
          </Link>
          <button type="button" class="bz-ico" :aria-label="$t('কার্ট, {n}টি পণ্য', { n: count })" @click="cart.open()">
            <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
            <span v-if="count" class="bz-count">{{ count }}</span>
          </button>
        </div>
      </div>

      <div v-if="searching" class="bz-searchpanel">
        <div class="bz-wrap">
          <form class="bz-searchform" role="search" @submit.prevent="search">
            <input ref="searchInput" v-model="q" class="bz-input" type="search" :placeholder="$t('পণ্যের নাম লিখে খুঁজুন…')" :aria-label="$t('পণ্য খুঁজুন')" />
            <button type="submit" class="bz-btn"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> {{ $t("খুঁজুন") }}</button>
          </form>
          <div v-if="top.length" class="bz-quick">
            <span>{{ $t("জনপ্রিয় ক্যাটাগরি:") }}</span>
            <Link v-for="c in top.slice(0, 6)" :key="c.id" :href="`/category/${c.slug}`" class="bz-chip">{{ c.category_name }}</Link>
          </div>
        </div>
      </div>
    </header>

    <main id="main" class="bz-main"><slot /></main>

    <footer class="bz-footer">
      <div class="bz-wrap bz-foot-grid">
        <div class="brand">
          <Link href="/" class="bz-brand" :aria-label="$t('{name} — হোম', { name })">
            <span v-if="footLogo" class="bz-logo"><img :src="footLogo" :alt="name" @error="footLogoFailed = true" /></span>
            <template v-else>
              <span class="bz-mark" aria-hidden="true">{{ initial }}</span>
              <span class="bz-wordmark">{{ name }}</span>
            </template>
          </Link>
          <p v-if="s.about" class="about">{{ s.about }}</p>
          <div v-if="socials.length" class="bz-social">
            <a v-for="link in socials" :key="link.icon" :href="link.url" target="_blank" rel="noopener" :aria-label="link.name"><i :class="link.icon" aria-hidden="true"></i></a>
          </div>
        </div>

        <div>
          <h3>{{ $t("কুইক লিংক") }}</h3>
          <ul>
            <li><Link href="/">{{ $t("হোম") }}</Link></li>
            <li><Link href="/shop">{{ $t("সব পণ্য") }}</Link></li>
            <li v-if="shop.has_blog"><Link href="/blog">{{ $t("ব্লগ") }}</Link></li>
            <li><Link href="/cart">{{ $t("কার্ট") }}</Link></li>
            <li><Link href="/checkout">{{ $t("চেকআউট") }}</Link></li>
            <li><Link href="/wishlist">{{ $t("পছন্দের তালিকা") }}</Link></li>
            <li><Link href="/track">{{ $t("অর্ডার ট্র্যাক করুন") }}</Link></li>
            <li v-if="me"><Link href="/account">{{ $t("আমার অ্যাকাউন্ট") }}</Link></li>
            <li v-else><Link href="/account/login">{{ $t("লগইন / অ্যাকাউন্ট") }}</Link></li>
          </ul>
        </div>

        <div v-if="top.length">
          <h3>{{ $t("ক্যাটাগরি") }}</h3>
          <ul>
            <li v-for="c in top.slice(0, 6)" :key="c.id"><Link :href="`/category/${c.slug}`">{{ c.category_name }}</Link></li>
          </ul>
        </div>

        <div>
          <h3>{{ $t("যোগাযোগ") }}</h3>
          <ul class="bz-contact">
            <li v-if="s.address"><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span>{{ s.address }}</span></li>
            <li v-if="firstPhone"><i class="fa-solid fa-phone" aria-hidden="true"></i><a :href="`tel:${tel}`">{{ firstPhone }}</a></li>
            <li v-if="s.whatsapp"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i><a :href="`https://wa.me/${s.whatsapp}`" target="_blank" rel="noopener">WhatsApp: +{{ s.whatsapp }}</a></li>
            <li v-if="s.email"><i class="fa-regular fa-envelope" aria-hidden="true"></i><a :href="`mailto:${s.email}`">{{ s.email }}</a></li>
            <li v-if="s.hours"><i class="fa-regular fa-clock" aria-hidden="true"></i><span>{{ s.hours }}</span></li>
          </ul>
        </div>

        <div>
          <h3>{{ $t("পেমেন্ট") }}</h3>
          <div class="bz-chips">
            <span><i class="fa-solid fa-money-bill-wave" aria-hidden="true"></i> {{ $t("ক্যাশ অন ডেলিভারি") }}</span>
            <span v-for="p in s.payments" :key="p">{{ p }}</span>
          </div>
          <template v-if="s.courier?.length">
            <h4>{{ $t("কুরিয়ার পার্টনার") }}</h4>
            <div class="bz-chips"><span v-for="c in s.courier" :key="c"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i> {{ c }}</span></div>
          </template>
        </div>
      </div>

      <div class="bz-footbar">
        <div class="bz-wrap">
          <span>{{ s.copyright || `© ${new Date().getFullYear()} ${name}. ${$t('সর্বস্বত্ব সংরক্ষিত।')}` }}</span>
          <a v-if="saas.show_branding" :href="saas.signup_url" target="_blank" rel="noopener">{{ $t("আপনিও নিজের শপ খুলুন") }}</a>
        </div>
      </div>
    </footer>

    <!-- mobile menu -->
    <aside class="bz-drawer left" :class="{ open: menu }" role="dialog" aria-modal="true" :aria-label="$t('মেনু')" :inert="menu ? null : ''">
      <div class="bz-drawer-head">
        <Link href="/" class="bz-brand">
          <img v-if="logo" :src="logo" :alt="name" />
          <template v-else>
            <span class="bz-mark" aria-hidden="true">{{ initial }}</span>
            <span class="bz-wordmark">{{ name }}</span>
          </template>
        </Link>
        <button type="button" class="bz-ico" :aria-label="$t('মেনু বন্ধ করুন')" @click="menu = false"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
      </div>
      <div class="bz-drawer-body">
        <LangSwitch class="bz-menu-lang" />
        <nav class="bz-menu" :aria-label="$t('মোবাইল মেনু')">
          <Link href="/" :class="{ on: path === '/' }">{{ $t("হোম") }}</Link>
          <Link href="/shop" :class="{ on: path === '/shop' }">{{ $t("সব পণ্য") }}</Link>
          <template v-for="c in top" :key="c.id">
            <div v-if="kids(c.id).length">
              <button type="button" :aria-expanded="openKid === c.id" @click="openKid = openKid === c.id ? null : c.id">{{ c.category_name }} <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></button>
              <div class="sub" :class="{ open: openKid === c.id }">
                <Link :href="`/category/${c.slug}`">{{ $t("সব {name}", { name: c.category_name }) }}</Link>
                <Link v-for="k in kids(c.id)" :key="k.id" :href="`/category/${k.slug}`">{{ k.category_name }}</Link>
              </div>
            </div>
            <Link v-else :href="`/category/${c.slug}`" :class="{ on: inCat(c) }">{{ c.category_name }}</Link>
          </template>
          <Link v-if="shop.has_blog" href="/blog">{{ $t("ব্লগ") }}</Link>
          <Link href="/wishlist">{{ $t("পছন্দের তালিকা") }}</Link>
          <Link href="/track">{{ $t("অর্ডার ট্র্যাক করুন") }}</Link>
          <Link v-if="me" href="/account" :class="{ on: path.startsWith('/account') }">{{ $t("আমার অ্যাকাউন্ট") }}</Link>
          <Link v-else href="/account/login">{{ $t("লগইন / অ্যাকাউন্ট") }}</Link>
        </nav>
        <div class="bz-menu-contact">
          <a v-if="firstPhone" :href="`tel:${tel}`"><i class="fa-solid fa-phone" aria-hidden="true"></i> {{ firstPhone }}</a>
          <a v-if="s.whatsapp" :href="`https://wa.me/${s.whatsapp}`" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp</a>
          <a v-if="s.email" :href="`mailto:${s.email}`"><i class="fa-regular fa-envelope" aria-hidden="true"></i> {{ s.email }}</a>
        </div>
      </div>
    </aside>

    <!-- phone: the shop's main places one tap away (the product page has its own order bar instead) -->
    <nav v-if="!bar" class="bz-tabbar" :aria-label="$t('দ্রুত মেনু')">
      <Link href="/" :class="{ on: path === '/' }"><i class="fa-solid fa-house" aria-hidden="true"></i><span>{{ $t("হোম") }}</span></Link>
      <Link href="/shop" :class="{ on: path === '/shop' || path.startsWith('/category') }"><i class="fa-solid fa-store" aria-hidden="true"></i><span>{{ $t("সব পণ্য") }}</span></Link>
      <Link href="/wishlist" :class="{ on: path === '/wishlist' }">
        <i :class="wishlist.count.value ? 'fa-solid fa-heart' : 'fa-regular fa-heart'" aria-hidden="true"></i><em v-if="wishlist.count.value">{{ wishlist.count.value }}</em>
        <span>{{ $t("পছন্দের তালিকা") }}</span>
      </Link>
      <button type="button" @click="cart.open()"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i><em v-if="count">{{ count }}</em><span>{{ $t("কার্ট") }}</span></button>
      <Link :href="me ? '/account' : '/account/login'" :class="{ on: path.startsWith('/account') }"><i :class="me ? 'fa-solid fa-circle-user' : 'fa-regular fa-user'" aria-hidden="true"></i><span>{{ me ? $t("অ্যাকাউন্ট") : $t("লগইন") }}</span></Link>
    </nav>

    <MiniCart />
    <QuickView />
    <div class="bz-scrim" :class="{ on: menu || cart.state.drawer }" @click="closeAll"></div>

    <a v-if="hasWa" class="bz-wa" data-wa-float :href="waLink" target="_blank" rel="noopener" :aria-label="$t('WhatsApp এ মেসেজ করুন')"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></a>
    <button type="button" class="bz-top" :class="{ on: showTop, solo: !hasWa }" :aria-label="$t('উপরে যান')" @click="toTop"><i class="fa-solid fa-chevron-up" aria-hidden="true"></i></button>

    <div class="bz-toast" :class="{ on: cart.state.message, act: cart.state.action }" role="status" aria-live="polite">
      <span>{{ cart.state.message }}</span>
      <button v-if="cart.state.action && cart.state.message" type="button" @click="cart.open()">{{ $t("কার্ট দেখুন") }}</button>
    </div>
  </div>
</template>

<script setup>
import "../theme.css";
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from "vue";
import { router, usePage } from "@inertiajs/vue3";
import MiniCart from "./MiniCart.vue";
import QuickView from "./QuickView.vue";
import LangSwitch from "./LangSwitch.vue";
import { t, useShopDefault } from "../../../../Shared/i18n.js";
import "../lang/en.js";
import { cart, url } from "../cart.js";
import { wishlist } from "../wishlist.js";
import { inkFor } from "../helpers.js";

const props = defineProps({
  title: { type: String, default: "" },
  description: { type: String, default: "" },
  image: { type: String, default: "" },
  /** The page has a sticky bar at the bottom (mobile product page): floating buttons move up. */
  bar: Boolean,
  waText: { type: String, default: "" },
  /** Home page template key (t1..t5, Settings → Website Template): adds the class tpl-tN to the whole shell. Only the home page passes it. */
  template: { type: String, default: "" },
});

const page = usePage();
const shop = computed(() => page.props.shop);
const s = computed(() => shop.value.settings || {});
useShopDefault(s.value.default_language);
const saas = computed(() => page.props.saas || {});
const me = computed(() => page.props.customer || null);
const name = computed(() => s.value.site_name || "Shop");
const initial = computed(() => Array.from(name.value.trim())[0]?.toUpperCase() || "S");
const path = computed(() => page.url.split("?")[0]);
const count = cart.count;

/* head */
const pageTitle = computed(() => (props.title ? `${props.title} | ${name.value}` : s.value.meta_title || name.value));
const metaDesc = computed(() => props.description || s.value.meta_description || "");
const ogImage = computed(() => (props.image && typeof window !== "undefined" ? new URL(url(props.image), window.location.origin).href : ""));

/* brand colour (Site Settings), with a readable text colour on top of it */
const brand = computed(() => (/^#[0-9a-f]{6}$/i.test(shop.value.theme?.brand || "") ? shop.value.theme.brand : "#8a1538"));
const vars = computed(() => ({ "--brand": brand.value, "--brand-ink": inkFor(brand.value) }));

/* logos */
const logoFailed = ref(false);
const footLogoFailed = ref(false);
const logo = computed(() => (logoFailed.value ? null : url(s.value.logo)));
const footLogo = computed(() => (footLogoFailed.value ? null : url(s.value.footer_logo)));

/* contact */
const firstPhone = computed(() => String(s.value.phone || "").split(/[,/;|]/)[0].trim());
const tel = computed(() => firstPhone.value.replace(/[^\d+]/g, ""));
const hasWa = computed(() => !!s.value.whatsapp && s.value.whatsapp_float !== false);
const waLink = computed(() => `https://wa.me/${s.value.whatsapp}?text=${encodeURIComponent(props.waText || t("আসসালামু আলাইকুম, আমি কিছু জানতে চাই।"))}`);

/* announcement bar: the shop's own text, else what we can say truthfully from its settings */
const notes = computed(() => {
  if (s.value.announcements?.length) return s.value.announcements;
  return [
    firstPhone.value && `${t("হটলাইন")}: ${firstPhone.value}`,
    s.value.whatsapp && `WhatsApp: +${s.value.whatsapp}`,
    t("ক্যাশ অন ডেলিভারি — পণ্য হাতে পেয়ে টাকা দিন"),
  ].filter(Boolean);
});
const rep = computed(() => Math.max(1, Math.ceil(7 / notes.value.length)));
const annTime = computed(() => Math.max(26, notes.value.length * rep.value * 7) + "s");

/* categories (only those that have products) */
const cats = computed(() => (shop.value.categories || []).filter((c) => c.count > 0));
const top = computed(() => cats.value.filter((c) => !c.parent_category_id));
const kids = (id) => cats.value.filter((c) => c.parent_category_id === id);
const navTop = computed(() => top.value.slice(0, 4));
const navMore = computed(() => top.value.slice(4));
const inCat = (c) => path.value === `/category/${c.slug}` || kids(c.id).some((k) => path.value === `/category/${k.slug}`);

const socials = computed(() =>
  [
    { name: "Facebook", icon: "fa-brands fa-facebook-f", url: s.value.facebook },
    { name: "Instagram", icon: "fa-brands fa-instagram", url: s.value.instagram },
    { name: "YouTube", icon: "fa-brands fa-youtube", url: s.value.youtube },
    { name: "TikTok", icon: "fa-brands fa-tiktok", url: s.value.tiktok },
    { name: "X (Twitter)", icon: "fa-brands fa-x-twitter", url: s.value.twitter },
    { name: "Messenger", icon: "fa-brands fa-facebook-messenger", url: s.value.messenger },
  ].filter((link) => /^https?:\/\//.test(link.url || ""))
);

/* search, menu, scroll state */
const menu = ref(false);
const openKid = ref(null);
const searching = ref(false);
const q = ref(page.props.filters?.q || "");
const searchInput = ref(null);
const stuck = ref(false);
const showTop = ref(false);

function toggleSearch() {
  searching.value = !searching.value;
  if (searching.value) nextTick(() => searchInput.value?.focus());
}
const search = () => router.get("/shop", q.value.trim() ? { q: q.value.trim() } : {});
const closeAll = () => {
  menu.value = false;
  searching.value = false;
  cart.close();
};
const toTop = () => window.scrollTo({ top: 0, behavior: "smooth" });

function onScroll() {
  stuck.value = window.scrollY > 8;
  showTop.value = window.scrollY > 700;
}
const onKey = (e) => e.key === "Escape" && closeAll();

watch(
  () => menu.value || cart.state.drawer,
  (locked) => document.documentElement.classList.toggle("bz-lock", locked)
);

let stopNavigate = () => {};
// a customer who signs in takes the hearts of this browser with them; one who signs out leaves them behind
watch(me, (now) => wishlist.connect(!!now), { immediate: true });
onMounted(() => {
  onScroll();
  window.addEventListener("scroll", onScroll, { passive: true });
  window.addEventListener("keydown", onKey);
  stopNavigate = router.on("navigate", closeAll);
  cart.close();
  // The marketing module adds its own WhatsApp button; this theme already has one
  if (s.value.whatsapp) document.querySelector('#mk-float [data-mk="whatsapp"]')?.remove();
});
onBeforeUnmount(() => {
  window.removeEventListener("scroll", onScroll);
  window.removeEventListener("keydown", onKey);
  stopNavigate();
  document.documentElement.classList.remove("bz-lock");
});
</script>
