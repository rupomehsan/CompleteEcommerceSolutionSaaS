<template>
  <Shell :title="$t('আমার অ্যাকাউন্ট')">
    <PageBar :trail="[{ label: $t('হোম'), href: '/' }, { label: $t('আমার অ্যাকাউন্ট') }]" />
    <div class="bz-wrap bz-section bz-acc">
      <AccountNav />
      <div class="bz-acc-main">
        <h1>{{ $t("স্বাগতম, {name}", { name: $page.props.customer?.name }) }}</h1>
        <div class="bz-stats">
          <div><b>{{ stats.orders }}</b><span>{{ $t("মোট অর্ডার") }}</span></div>
          <div><b>{{ stats.open }}</b><span>{{ $t("চলমান অর্ডার") }}</span></div>
          <div><b>{{ stats.delivered }}</b><span>{{ $t("ডেলিভারি হয়েছে") }}</span></div>
          <div><b>{{ taka(stats.spent) }}</b><span>{{ $t("মোট কেনাকাটা") }}</span></div>
        </div>

        <div class="bz-acc-head"><h2>{{ $t("সাম্প্রতিক অর্ডার") }}</h2><Link v-if="recent.length" href="/account/orders">{{ $t("সব অর্ডার দেখুন") }}</Link></div>
        <div v-if="recent.length" class="bz-ordlist"><OrderCard v-for="o in recent" :key="o.number" :order="o" /></div>
        <div v-else class="bz-empty tight">
          <span class="bz-empty-ico"><i class="fa-solid fa-box-open" aria-hidden="true"></i></span>
          <p>{{ $t("আপনি এখনো কোনো অর্ডার করেননি।") }}</p>
          <Link href="/shop" class="bz-btn">{{ $t("পণ্য দেখুন") }}</Link>
        </div>
      </div>
    </div>
  </Shell>
</template>

<script setup>
import Shell from "./Components/Shell.vue";
import PageBar from "./Components/PageBar.vue";
import AccountNav from "./Components/AccountNav.vue";
import OrderCard from "./Components/OrderCard.vue";
import { taka } from "./cart.js";

defineProps({ shop: Object, stats: Object, recent: Array });
</script>
