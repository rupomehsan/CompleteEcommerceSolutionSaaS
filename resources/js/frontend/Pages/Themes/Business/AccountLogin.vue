<template>
  <Shell :title="$t('লগইন')">
    <PageBar :trail="[{ label: $t('হোম'), href: '/' }, { label: $t('লগইন') }]" />
    <div class="bz-wrap bz-section">
      <div class="bz-authbox">
        <h1>{{ $t("আপনার অ্যাকাউন্টে লগইন করুন") }}</h1>
        <p class="sub">{{ $t("অর্ডার ট্র্যাক করুন, আগের অর্ডার দেখুন, চেকআউট আরও দ্রুত করুন।") }}</p>
        <form @submit.prevent="submit">
          <label class="bz-field">{{ $t("মোবাইল নম্বর বা ইমেইল") }}
            <input v-model.trim="form.login" class="bz-input" name="login" required autocomplete="username" :placeholder="$t('01XXXXXXXXX অথবা আপনার ইমেইল')" />
          </label>
          <label class="bz-field">{{ $t("পাসওয়ার্ড") }}
            <input v-model="form.password" class="bz-input" name="password" type="password" required autocomplete="current-password" />
          </label>
          <div class="bz-row-between">
            <label class="bz-check"><input v-model="form.remember" type="checkbox" /> {{ $t("আমাকে মনে রাখুন") }}</label>
            <Link href="/account/forgot" class="bz-forgot">{{ $t("পাসওয়ার্ড ভুলে গেছেন?") }}</Link>
          </div>
          <p v-if="form.errors.login" class="bz-error" role="alert">{{ form.errors.login }}</p>
          <button class="bz-btn lg block" :disabled="form.processing">{{ form.processing ? $t("অপেক্ষা করুন…") : $t("লগইন") }}</button>
        </form>
        <p class="alt">{{ $t("নতুন কাস্টমার?") }} <Link :href="`/account/register${nextQuery}`">{{ $t("অ্যাকাউন্ট খুলুন") }}</Link></p>
        <p class="alt"><Link href="/track">{{ $t("অ্যাকাউন্ট ছাড়াই অর্ডার ট্র্যাক করুন") }}</Link></p>
      </div>
    </div>
  </Shell>
</template>

<script setup>
import { computed } from "vue";
import { useForm } from "@inertiajs/vue3";
import Shell from "./Components/Shell.vue";
import PageBar from "./Components/PageBar.vue";

const props = defineProps({ shop: Object, next: { type: String, default: "/account" } });
const form = useForm({ login: "", password: "", remember: true, next: props.next });
const nextQuery = computed(() => (props.next && props.next !== "/account" ? `?next=${encodeURIComponent(props.next)}` : ""));
const submit = () => form.post("/account/login", { onFinish: () => form.reset("password") });
</script>
