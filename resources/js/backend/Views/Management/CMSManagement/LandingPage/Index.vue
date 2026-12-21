<template>
  <div class="bc-page">
    <page-header title="Website content" subtitle="Every section of the landing page. Use the switch to show or hide a section." />
    <div class="card">
      <div class="card-body">
        <HeroCard />
        <VideoBottomTextCard />
        <ProductGalleryCard />
        <AtAGlanceCard />
        <ProductDetailsCard />
        <WhyChooseUsCard />
        <TrustStripCard />
        <ComboPriceCard />
        <PriceHighlightCard />
        <ProductUseBenefitsCard />
        <WhyFromUsCard />
        <HowToGetCard />
        <ReviewsCard />
        <OrderFormCard />
        <OrderGuideCard />
        <FaqCard />
      </div>
    </div>
  </div>
</template>

<script>
import "./components/wcm-card.css";

import HeroCard from "./components/HeroCard.vue";
import VideoBottomTextCard from "./components/VideoBottomTextCard.vue";
import ProductGalleryCard from "./components/ProductGalleryCard.vue";
import AtAGlanceCard from "./components/AtAGlanceCard.vue";
import ProductDetailsCard from "./components/ProductDetailsCard.vue";
import WhyChooseUsCard from "./components/WhyChooseUsCard.vue";
import TrustStripCard from "./components/TrustStripCard.vue";
import ComboPriceCard from "./components/ComboPriceCard.vue";
import PriceHighlightCard from "./components/PriceHighlightCard.vue";
import ProductUseBenefitsCard from "./components/ProductUseBenefitsCard.vue";
import WhyFromUsCard from "./components/WhyFromUsCard.vue";
import HowToGetCard from "./components/HowToGetCard.vue";
import ReviewsCard from "./components/ReviewsCard.vue";
import OrderFormCard from "./components/OrderFormCard.vue";
import OrderGuideCard from "./components/OrderGuideCard.vue";
import FaqCard from "./components/FaqCard.vue";

export default {
  components: {
    HeroCard,
    VideoBottomTextCard,
    ProductGalleryCard,
    AtAGlanceCard,
    ProductDetailsCard,
    WhyChooseUsCard,
    TrustStripCard,
    ComboPriceCard,
    PriceHighlightCard,
    ProductUseBenefitsCard,
    WhyFromUsCard,
    HowToGetCard,
    ReviewsCard,
    OrderFormCard,
    OrderGuideCard,
    FaqCard,
  },
};
</script>

<style scoped>
.bc-page {
  padding-bottom: 30px;
}
</style>
