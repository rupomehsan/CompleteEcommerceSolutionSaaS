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
  <div class="theme-single lp">
    <HomePreloader v-if="pageLoading" />

    <template v-else>
      <AppHeader />
      <HeroSection v-if="store.isSectionVisible('hero')" />
    </template>

    <BottomNav />

    <template v-if="pageLoading">
      <SectionSkeleton v-for="n in 13" :key="n" />
    </template>

    <template v-else>
      <TrustStripSection v-if="store.isSectionVisible('trust_strip')" />
      <AtAGlanceSection v-if="store.isSectionVisible('at_a_glance')" />
      <VideoBottomTextSection v-if="store.isSectionVisible('video_bottom_text')" />
      <ProductImageGallerySection v-if="store.isSectionVisible('product_gallery')" />
      <ProductDetailsSection v-if="store.isSectionVisible('product_details')" />
      <WhyChooseUsSection v-if="store.isSectionVisible('why_choose_us')" />
      <ProductUseBenefitsSection v-if="store.isSectionVisible('product_use_benefits')" />
      <ReviewsSlider v-if="store.isSectionVisible('reviews')" />
      <ComboPriceSection v-if="store.isSectionVisible('combo_price')" />
      <PriceHighlightSection v-if="store.isSectionVisible('price_highlight')" />
      <WhyFromUsSection v-if="store.isSectionVisible('why_from_us')" />
      <HowToGetSection v-if="store.isSectionVisible('how_to_get')" />

      <OrderFormSection v-if="store.isSectionVisible('order_form')" />
      <OrderGuide v-if="store.isSectionVisible('order_guide')" />
      <FaqSection v-if="store.isSectionVisible('faq')" />
    </template>

    <AppFooter />
    <CartDrawer />
    <OrderModal />
    <ToastNotification />
  </div>
</template>

<script setup>
import "./Css/Style.css";
import "./Css/Landing.css";
import { onMounted, onBeforeUnmount, watch } from "vue";
import { storeToRefs } from "pinia";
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
