<template>
  <Shell :title="$t('আমার অর্ডার')">
    <PageBar :trail="[{ label: $t('হোম'), href: '/' }, { label: $t('আমার অ্যাকাউন্ট'), href: '/account' }, { label: $t('আমার অর্ডার') }]" />
    <div class="bz-wrap bz-section bz-acc">
      <AccountNav />
      <div class="bz-acc-main">
        <h1>{{ $t("আমার অর্ডার") }}</h1>
        <div v-if="orders.data.length" class="bz-ordlist"><OrderCard v-for="o in orders.data" :key="o.number" :order="o" /></div>
        <div v-else class="bz-empty tight">
          <span class="bz-empty-ico"><i class="fa-solid fa-box-open" aria-hidden="true"></i></span>
          <p>{{ $t("আপনি এখনো কোনো অর্ডার করেননি।") }}</p>
          <Link href="/shop" class="bz-btn">{{ $t("পণ্য দেখুন") }}</Link>
        </div>
        <Pager :data="orders" />
      </div>
    </div>
  </Shell>
</template>

<script setup>
import Shell from "./Components/Shell.vue";
import PageBar from "./Components/PageBar.vue";
import AccountNav from "./Components/AccountNav.vue";
import OrderCard from "./Components/OrderCard.vue";
import Pager from "./Components/Pager.vue";

defineProps({ shop: Object, orders: Object });
</script>
