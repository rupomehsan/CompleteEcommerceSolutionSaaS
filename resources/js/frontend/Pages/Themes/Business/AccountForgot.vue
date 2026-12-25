<template>
  <Shell :title="$t('পাসওয়ার্ড ভুলে গেছেন?')">
    <PageBar :trail="[{ label: $t('হোম'), href: '/' }, { label: $t('লগইন'), href: '/account/login' }, { label: $t('পাসওয়ার্ড ভুলে গেছেন?') }]" />
    <div class="bz-wrap bz-section">
      <div class="bz-authbox">
        <h1>{{ $t("পাসওয়ার্ড ভুলে গেছেন?") }}</h1>
        <template v-if="sent">
          <p class="sub bz-ok" role="status">{{ $t("অ্যাকাউন্টে ইমেইল দেওয়া থাকলে সেখানে একটি রিসেট লিংক পাঠানো হয়েছে। ইনবক্স ও স্প্যাম ফোল্ডার দেখুন।") }}</p>
          <p class="alt"><Link href="/account/login">{{ $t("লগইন পেজে ফিরুন") }}</Link></p>
        </template>
        <template v-else>
          <p class="sub">{{ $t("আপনার মোবাইল নম্বর বা ইমেইল দিন। অ্যাকাউন্টের ইমেইলে পাসওয়ার্ড রিসেটের লিংক যাবে।") }}</p>
          <form @submit.prevent="form.post('/account/forgot')">
            <label class="bz-field">{{ $t("মোবাইল নম্বর বা ইমেইল") }}
              <input v-model.trim="form.login" class="bz-input" name="login" required autocomplete="username" />
            </label>
            <button class="bz-btn lg block" :disabled="form.processing">{{ $t("রিসেট লিংক পাঠান") }}</button>
          </form>
          <p class="alt small">{{ $t("অ্যাকাউন্টে ইমেইল না থাকলে দোকানের সাথে যোগাযোগ করুন।") }}</p>
          <p class="alt"><Link href="/account/login">{{ $t("লগইন পেজে ফিরুন") }}</Link></p>
        </template>
      </div>
    </div>
  </Shell>
</template>

<script setup>
import { useForm } from "@inertiajs/vue3";
import Shell from "./Components/Shell.vue";
import PageBar from "./Components/PageBar.vue";

defineProps({ shop: Object, sent: Boolean });
const form = useForm({ login: "" });
</script>
