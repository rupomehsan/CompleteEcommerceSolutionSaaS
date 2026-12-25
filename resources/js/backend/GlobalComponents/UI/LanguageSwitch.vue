<script setup>
import { LOCALES, locale, setLocale } from "@/plugins/i18n";
</script>

<template>
  <div class="lang-switch" role="group" aria-label="Language" translate="no">
    <button
      v-for="l in LOCALES"
      :key="l.code"
      type="button"
      class="lang-switch-btn"
      :class="{ 'is-on': locale === l.code }"
      :aria-pressed="locale === l.code"
      :title="l.name"
      @click="setLocale(l.code)"
    >
      {{ l.label }}
    </button>
  </div>
</template>

<style scoped>
.lang-switch {
  display: inline-flex;
  padding: 2px;
  border: 1px solid var(--border, #e2e8f0);
  border-radius: 999px;
  background: var(--surface, #fff);
}
.lang-switch-btn {
  border: 0;
  background: transparent;
  color: inherit;
  font-size: 12px;
  font-weight: 600;
  line-height: 1;
  padding: 6px 10px;
  border-radius: 999px;
  cursor: pointer;
  opacity: 0.7;
}
.lang-switch-btn:hover {
  opacity: 1;
}
.lang-switch-btn.is-on {
  background: var(--primary, #4f46e5);
  color: #fff;
  opacity: 1;
}
</style>
