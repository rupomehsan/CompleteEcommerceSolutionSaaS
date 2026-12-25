<template>
  <Shell :title="$t('প্রোফাইল')">
    <PageBar :trail="[{ label: $t('হোম'), href: '/' }, { label: $t('আমার অ্যাকাউন্ট'), href: '/account' }, { label: $t('প্রোফাইল') }]" />
    <div class="bz-wrap bz-section bz-acc">
      <AccountNav />
      <div class="bz-acc-main">
        <h1>{{ $t("প্রোফাইল") }}</h1>

        <form class="bz-form-sec" @submit.prevent="save">
          <h2>{{ $t("আমার তথ্য") }}</h2>
          <div class="bz-fields">
            <label class="bz-field">{{ $t("নাম") }} <input v-model.trim="info.name" class="bz-input" required maxlength="120" autocomplete="name" /><small v-if="info.errors.name" class="bz-error">{{ info.errors.name }}</small></label>
            <label class="bz-field">{{ $t("মোবাইল নম্বর") }} <input :value="me.phone" class="bz-input" disabled /></label>
            <label class="bz-field full">{{ $t("ইমেইল (না দিলেও চলবে)") }} <input v-model.trim="info.email" class="bz-input" type="email" autocomplete="email" /><small v-if="info.errors.email" class="bz-error">{{ info.errors.email }}</small></label>
          </div>
          <h3 class="bz-sub">{{ $t("সেভ করা ডেলিভারি ঠিকানা") }}</h3>
          <div class="bz-fields bz-geo">
            <label class="bz-field">{{ $t("বিভাগ") }}
              <select v-model="info.division" class="bz-input"><option value="">—</option><option v-for="d in places" :key="d.name" :value="d.name">{{ label(d) }}</option></select>
            </label>
            <label class="bz-field">{{ $t("জেলা") }}
              <select v-model="info.district" class="bz-input" :disabled="!districts.length"><option value="">—</option><option v-for="d in districts" :key="d.name" :value="d.name">{{ label(d) }}</option></select>
            </label>
            <label v-if="stations.length" class="bz-field">{{ $t("স্টেশন / থানা") }}
              <select v-model="info.thana" class="bz-input"><option value="">—</option><option v-for="d in stations" :key="d.name" :value="d.name">{{ label(d) }}</option></select>
            </label>
            <label class="bz-field full">{{ $t("ঠিকানা (বাসা, রোড ও এলাকা)") }} <textarea v-model.trim="info.address" class="bz-input" rows="3"></textarea></label>
          </div>
          <div class="bz-form-foot">
            <button class="bz-btn" :disabled="info.processing">{{ $t("সংরক্ষণ করুন") }}</button>
            <span v-if="savedProfile" class="bz-ok" role="status">{{ $t("সংরক্ষিত হয়েছে") }}</span>
          </div>
        </form>

        <form class="bz-form-sec" style="margin-top: 20px" @submit.prevent="change">
          <h2>{{ $t("পাসওয়ার্ড বদলান") }}</h2>
          <div class="bz-fields">
            <label class="bz-field">{{ $t("বর্তমান পাসওয়ার্ড") }} <input v-model="pw.current_password" class="bz-input" type="password" required autocomplete="current-password" /><small v-if="pw.errors.current_password" class="bz-error">{{ pw.errors.current_password }}</small></label>
            <label class="bz-field">{{ $t("নতুন পাসওয়ার্ড (কমপক্ষে ৬ অক্ষর)") }} <input v-model="pw.password" class="bz-input" type="password" required minlength="6" autocomplete="new-password" /><small v-if="pw.errors.password" class="bz-error">{{ pw.errors.password }}</small></label>
          </div>
          <div class="bz-form-foot">
            <button class="bz-btn dark" :disabled="pw.processing">{{ $t("পাসওয়ার্ড বদলান") }}</button>
            <span v-if="savedPassword" class="bz-ok" role="status">{{ $t("পাসওয়ার্ড বদলানো হয়েছে") }}</span>
          </div>
        </form>
      </div>
    </div>
  </Shell>
</template>

<script setup>
import { computed, ref, watch } from "vue";
import { useForm, usePage } from "@inertiajs/vue3";
import { locale } from "../../../Shared/i18n.js";
import Shell from "./Components/Shell.vue";
import PageBar from "./Components/PageBar.vue";
import AccountNav from "./Components/AccountNav.vue";

const props = defineProps({ shop: Object, places: { type: Array, default: () => [] }, saved: { type: Object, default: () => ({}) } });
const me = computed(() => usePage().props.customer || {});
const place = props.saved || {};
const info = useForm({ name: me.value.name || "", email: me.value.email || "", division: place.division || "", district: place.district || "", thana: place.thana || "", address: place.address || "" });
const pw = useForm({ current_password: "", password: "" });
const savedProfile = ref(false);
const savedPassword = ref(false);

const label = (row) => (locale.value === "bn" ? row.bn : row.name);
const districts = computed(() => props.places.find((d) => d.name === info.division)?.districts ?? []);
const stations = computed(() => districts.value.find((d) => d.name === info.district)?.stations ?? []);
watch(() => info.division, (v, old) => old !== undefined && !districts.value.some((d) => d.name === info.district) && Object.assign(info, { district: "", thana: "" }));
watch(() => info.district, () => !stations.value.some((d) => d.name === info.thana) && (info.thana = ""));

const save = () => info.post("/account/profile", { preserveScroll: true, onSuccess: () => (savedProfile.value = true) });
const change = () => pw.post("/account/password", { preserveScroll: true, onSuccess: () => { savedPassword.value = true; pw.reset(); } });
</script>
