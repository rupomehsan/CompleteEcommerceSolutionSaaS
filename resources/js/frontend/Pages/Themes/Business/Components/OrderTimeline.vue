<template>
  <ol class="bz-tl" :class="{ bad: steps.some((s) => s.bad) }" :aria-label="$t('অর্ডারের অবস্থা')">
    <li v-for="s in steps" :key="s.key" :class="{ done: s.done, bad: s.bad, now: s.key === current }">
      <span class="dot"><i :class="s.bad ? 'fa-solid fa-xmark' : s.done ? 'fa-solid fa-check' : ''" aria-hidden="true"></i></span>
      <div>
        <b>{{ STATUS[s.key]() }}</b>
        <small v-if="s.at">{{ when(s.at) }}</small>
      </div>
    </li>
  </ol>
</template>

<script setup>
import { t, localeDate } from "../../../../Shared/i18n.js";

defineProps({ steps: { type: Array, required: true }, current: { type: String, default: "" } });

// Shared with the order lists: one place for the wording of each status
const STATUS = {
  pending: () => t("অর্ডার পেয়েছি"),
  confirmed: () => t("নিশ্চিত হয়েছে"),
  processing: () => t("প্রস্তুত করা হচ্ছে"),
  shipped: () => t("কুরিয়ারে দেওয়া হয়েছে"),
  delivered: () => t("পৌঁছে গেছে"),
  cancelled: () => t("বাতিল হয়েছে"),
  returned: () => t("ফেরত এসেছে"),
};
const when = (iso) => localeDate(iso, { day: "numeric", month: "short", year: "numeric", hour: "numeric", minute: "2-digit" });
</script>
