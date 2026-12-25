<template>
  <Head :title="siteData.metaTitle || siteData.name">
    <meta head-key="description" name="description" :content="siteData.metaDescription" />
    <meta name="keywords" :content="siteData.metaKeywords" />
    <meta name="robots" :content="siteData.robots" />
    <meta property="og:type" content="website" />
    <meta property="og:title" :content="siteData.metaTitle || siteData.name" />
    <meta property="og:description" :content="siteData.metaDescription" />
    <meta property="og:site_name" :content="siteData.name" />
    <meta
      property="og:image"
      v-if="siteData.ogImage"
      :content="siteData.ogImage"
    />
    <meta
      name="twitter:card"
      :content="siteData.ogImage ? 'summary_large_image' : 'summary'"
    />
    <meta name="twitter:title" :content="siteData.metaTitle || siteData.name" />
    <meta name="twitter:description" :content="siteData.metaDescription" />
    <meta
      name="twitter:image"
      v-if="siteData.ogImage"
      :content="siteData.ogImage"
    />
  </Head>
  <div class="theme-single lp" :class="`tpl-${tpl}`">
    <HomePreloader v-if="pageLoading" />
    <AppHeader v-else />

    <BottomNav />

    <!-- the sections sit in one column; the template (Settings → Website Template) only changes their order and look -->
    <div class="tpl-stack">
      <template v-if="pageLoading">
        <SectionSkeleton v-for="n in 13" :key="n" />
      </template>

      <template v-else>
        <div v-if="store.isSectionVisible('hero')" data-sec="hero"><HeroSection /></div>
        <div v-if="store.isSectionVisible('trust_strip')" data-sec="trust"><TrustStripSection /></div>
        <div v-if="store.isSectionVisible('at_a_glance')" data-sec="glance"><AtAGlanceSection /></div>
        <div v-if="store.isSectionVisible('video_bottom_text')" data-sec="video"><VideoBottomTextSection /></div>
        <div v-if="store.isSectionVisible('product_gallery')" data-sec="gallery"><ProductImageGallerySection /></div>
        <div v-if="store.isSectionVisible('product_details')" data-sec="details"><ProductDetailsSection /></div>
        <div v-if="store.isSectionVisible('why_choose_us')" data-sec="why"><WhyChooseUsSection /></div>
        <div v-if="store.isSectionVisible('product_use_benefits')" data-sec="benefits"><ProductUseBenefitsSection /></div>
        <div v-if="store.isSectionVisible('reviews')" data-sec="reviews"><ReviewsSlider /></div>
        <div v-if="store.isSectionVisible('combo_price')" data-sec="combo"><ComboPriceSection /></div>
        <div v-if="store.isSectionVisible('price_highlight')" data-sec="price"><PriceHighlightSection /></div>
        <div v-if="store.isSectionVisible('why_from_us')" data-sec="whyfrom"><WhyFromUsSection /></div>
        <div v-if="store.isSectionVisible('how_to_get')" data-sec="how"><HowToGetSection /></div>
        <div v-if="store.isSectionVisible('order_form')" data-sec="form"><OrderFormSection /></div>
        <div v-if="store.isSectionVisible('order_guide')" data-sec="guide"><OrderGuide /></div>
        <div v-if="store.isSectionVisible('faq')" data-sec="faq"><FaqSection /></div>
      </template>
    </div>

    <AppFooter />
    <CartDrawer />
    <OrderModal />
    <ToastNotification />
  </div>
</template>

<script setup>
import "./Css/Style.css";
import "./Css/Landing.css";
import "./Css/Templates.css";
import { computed, onMounted, onBeforeUnmount, watch } from "vue";
import { storeToRefs } from "pinia";
import { usePage } from "@inertiajs/vue3";
import { useHomePageStore } from "./Store/index";

import AppHeader from "./Components/AppHeader.vue";
import BottomNav from "./Components/BottomNav.vue";
import HomePreloader from "./Components/HomePreloader.vue";
import SectionSkeleton from "./Components/SectionSkeleton.vue";
import HeroSection from "./Components/HeroSection.vue";
import AtAGlanceSection from "./Components/AtAGlanceSection.vue";
import ComboPriceSection from "./Components/ComboPriceSection.vue";
import ProductImageGallerySection from "./Components/ProductImageGallerySection.vue";
import ProductDetailsSection from "./Components/ProductDetailsSection.vue";
import PriceHighlightSection from "./Components/PriceHighlightSection.vue";
import ProductUseBenefitsSection from "./Components/ProductUseBenefitsSection.vue";
import HowToGetSection from "./Components/HowToGetSection.vue";
import TrustStripSection from "./Components/TrustStripSection.vue";
import WhyChooseUsSection from "./Components/WhyChooseUsSection.vue";
import VideoBottomTextSection from "./Components/VideoBottomTextSection.vue";
import WhyFromUsSection from "./Components/WhyFromUsSection.vue";
import CategoryFilter from "./Components/CategoryFilter.vue";
import MenuSection from "./Components/MenuSection.vue";
import ReviewsSlider from "./Components/ReviewsSlider.vue";
import OrderFormSection from "./Components/OrderFormSection.vue";
import OrderGuide from "./Components/OrderGuide.vue";
import FaqSection from "./Components/FaqSection.vue";
import AppFooter from "./Components/AppFooter.vue";
import CartDrawer from "./Components/CartDrawer.vue";
import OrderModal from "./Components/OrderModal.vue";
import ToastNotification from "./Components/ToastNotification.vue";

/** Home page template chosen in Settings → Website Template (t1 = the original look) */
const tpl = computed(() => usePage().props.homeTemplate || "t1");

const store = useHomePageStore();
const { siteData, pageLoading } = storeToRefs(store);

function setFavicon(url) {
  let link = document.querySelector('link[rel~="icon"]');
  if (!link) {
    link = document.createElement("link");
    link.rel = "icon";
    document.head.appendChild(link);
  }
  link.href = url;
}

watch(
  () => siteData.value.logoUrl,
  (url) => {
    if (url) setFavicon(url);
  },
);

onMounted(async () => {
  await store.init();
  if (siteData.value.logoUrl) setFavicon(siteData.value.logoUrl);
});

onBeforeUnmount(() => {
  store.cleanup();
});
</script>
