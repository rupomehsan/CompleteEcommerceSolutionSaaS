<template>
  <div class="bz-lang" role="group" :aria-label="$t('ভাষা')">
    <button v-for="l in LOCALES" :key="l.code" type="button" :class="{ on: locale === l.code }" :aria-pressed="locale === l.code" :lang="l.code" :title="l.name" @click="setLocale(l.code)">{{ l.label }}</button>
  </div>
</template>

<script setup>
import { LOCALES, locale, setLocale } from "../../../../Shared/i18n.js";
</script>
