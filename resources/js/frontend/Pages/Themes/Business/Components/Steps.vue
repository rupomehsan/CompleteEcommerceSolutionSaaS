<template>
  <ol class="bz-steps" :aria-label="$t('অর্ডারের ধাপ')">
    <li v-for="(label, i) in steps" :key="label" :class="{ on: i + 1 === current, done: i + 1 < current }" :aria-current="i + 1 === current ? 'step' : null">
      <b><i v-if="i + 1 < current" class="fa-solid fa-check" aria-hidden="true"></i><template v-else>{{ i + 1 }}</template></b>{{ label }}
    </li>
  </ol>
</template>

<script setup>
import { computed } from "vue";
import { t } from "../../../../Shared/i18n.js";
defineProps({ current: { type: Number, default: 1 } });
const steps = computed(() => [t("কার্ট"), t("চেকআউট"), t("অর্ডার সম্পন্ন")]);
</script>
