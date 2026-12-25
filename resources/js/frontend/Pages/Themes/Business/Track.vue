<template>
  <Shell :title="$t('অর্ডার ট্র্যাক করুন')">
    <PageBar :trail="[{ label: $t('হোম'), href: '/' }, { label: $t('অর্ডার ট্র্যাক করুন') }]" />
    <div class="bz-wrap bz-section">
      <div class="bz-authbox wide">
        <h1>{{ $t("অর্ডার ট্র্যাক করুন") }}</h1>
        <p class="sub">{{ $t("অর্ডার নিশ্চিত হওয়ার পর পাওয়া অর্ডার নম্বরটি লিখুন। অ্যাকাউন্ট লাগবে না।") }}</p>
        <form class="bz-trackform one" @submit.prevent="search">
          <label class="bz-field">{{ $t("অর্ডার নম্বর") }} <input v-model.trim="form.order" class="bz-input" name="order" required placeholder="ORD-XXXXXXXX-250101" autocomplete="off" /></label>
          <button class="bz-btn lg" :disabled="busy"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> {{ $t("ট্র্যাক করুন") }}</button>
        </form>
        <p v-if="searched && !order" class="bz-error notfound" role="alert">{{ $t("এই নম্বরে কোনো অর্ডার পাওয়া যায়নি। নম্বরটি আবার দেখে নিন।") }}</p>
        <p v-if="!$page.props.customer" class="alt">{{ $t("অ্যাকাউন্ট আছে?") }} <Link href="/account/login?next=/account/orders">{{ $t("লগইন করুন") }}</Link></p>
      </div>
      <div v-if="order" class="bz-track-result"><OrderView :order="order" /></div>
    </div>
  </Shell>
</template>

<script setup>
import { reactive, ref } from "vue";
import { router } from "@inertiajs/vue3";
import Shell from "./Components/Shell.vue";
import PageBar from "./Components/PageBar.vue";
import OrderView from "./Components/OrderView.vue";

const props = defineProps({ shop: Object, order: Object, searched: Boolean, query: { type: Object, default: () => ({}) } });
const form = reactive({ order: props.query.order || "" });
const busy = ref(false);
const search = () => router.get("/track", { ...form }, { preserveScroll: true, onStart: () => (busy.value = true), onFinish: () => (busy.value = false) });
</script>
