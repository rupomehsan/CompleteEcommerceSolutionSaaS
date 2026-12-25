<template>
  <aside class="bz-acc-nav">
    <div class="who">
      <span class="avatar" aria-hidden="true">{{ initial }}</span>
      <div><b>{{ me?.name }}</b><small>{{ me?.phone }}</small></div>
    </div>
    <nav :aria-label="$t('আমার অ্যাকাউন্ট')">
      <Link href="/account" :class="{ on: path === '/account' }"><i class="fa-solid fa-gauge" aria-hidden="true"></i> {{ $t("ড্যাশবোর্ড") }}</Link>
      <Link href="/account/orders" :class="{ on: path.startsWith('/account/orders') }"><i class="fa-solid fa-box" aria-hidden="true"></i> {{ $t("আমার অর্ডার") }}</Link>
      <Link href="/wishlist" :class="{ on: path === '/wishlist' }"><i class="fa-regular fa-heart" aria-hidden="true"></i> {{ $t("পছন্দের তালিকা") }}</Link>
      <Link href="/account/profile" :class="{ on: path === '/account/profile' }"><i class="fa-solid fa-user" aria-hidden="true"></i> {{ $t("প্রোফাইল") }}</Link>
      <Link href="/track" :class="{ on: path === '/track' }"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> {{ $t("অর্ডার ট্র্যাক করুন") }}</Link>
      <Link href="/account/logout" method="post" as="button" class="out" @click="wishlist.clear()"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> {{ $t("লগআউট") }}</Link>
    </nav>
  </aside>
</template>

<script setup>
import { computed } from "vue";
import { usePage } from "@inertiajs/vue3";
import { wishlist } from "../wishlist.js";

const page = usePage();
const me = computed(() => page.props.customer);
const initial = computed(() => Array.from((me.value?.name || "?").trim())[0]?.toUpperCase());
const path = computed(() => page.url.split("?")[0]);
</script>
