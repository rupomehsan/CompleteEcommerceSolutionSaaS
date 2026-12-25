<template><span class="bz-ostatus" :class="status">{{ label }}</span></template>

<script setup>
import { computed } from "vue";
import { t } from "../../../../Shared/i18n.js";

const props = defineProps({ status: { type: String, default: "pending" } });
const label = computed(() =>
  ({
    pending: t("অপেক্ষমাণ"),
    confirmed: t("নিশ্চিত"),
    processing: t("প্রস্তুত হচ্ছে"),
    shipped: t("পথে আছে"),
    delivered: t("ডেলিভারি হয়েছে"),
    cancelled: t("বাতিল"),
    returned: t("ফেরত"),
  })[props.status] || props.status
);
</script>
