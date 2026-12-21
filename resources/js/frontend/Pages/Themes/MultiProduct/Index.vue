<template>
  <Head :title="siteData.metaTitle || siteData.name">
    <meta head-key="description" name="description" :content="siteData.metaDescription" />
    <meta name="keywords" :content="siteData.metaKeywords" />
    <meta name="robots" :content="siteData.robots" />
    <meta property="og:type" content="website" />
    <meta property="og:title" :content="siteData.metaTitle || siteData.name" />
    <meta property="og:description" :content="siteData.metaDescription" />
    <meta property="og:site_name" :content="siteData.name" />
    <meta property="og:image" v-if="siteData.ogImage" :content="siteData.ogImage" />
    <meta
      name="twitter:card"
      :content="siteData.ogImage ? 'summary_large_image' : 'summary'"
    />
    <meta name="twitter:title" :content="siteData.metaTitle || siteData.name" />
    <meta name="twitter:description" :content="siteData.metaDescription" />
    <meta name="twitter:image" v-if="siteData.ogImage" :content="siteData.ogImage" />
  </Head>
  <div class="theme-multi">
    <AppHeader />
    <BottomNav />
    <HeroSection />
    <CategoryFilter />
    <MenuSection />
    <ReviewsSlider />
    <OrderFormSection />
    <OrderGuide />
    <FaqSection />
    <AppFooter />
    <CartDrawer />
    <OrderModal />
    <ToastNotification />
  </div>
</template>

<script setup>
import "./Css/Style.css";
import { onMounted, onBeforeUnmount, watch } from "vue";
import { storeToRefs } from "pinia";
import { useHomePageStore } from "./Store/index";

import AppHeader from "./Components/AppHeader.vue";
import BottomNav from "./Components/BottomNav.vue";
import HeroSection from "./Components/HeroSection.vue";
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
const { siteData } = storeToRefs(store);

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
  }
);

onMounted(async () => {
  await store.init();
  if (siteData.value.logoUrl) setFavicon(siteData.value.logoUrl);
});

onBeforeUnmount(() => {
  store.cleanup();
});
</script>
