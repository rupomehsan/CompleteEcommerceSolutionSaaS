<template>
  <section class="vb-section">
    <div class="container vb-inner">
      <h2 class="vb-title">
        {{ heading }}
        <br v-if="heading && subheading" />
        {{ subheading }}
      </h2>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue';
import { storeToRefs } from 'pinia';
import { useHomePageStore } from '../Store/index';

const { videoBottomText } = storeToRefs(useHomePageStore());

const heading    = computed(() => videoBottomText.value.heading || '');
const subheading = computed(() => videoBottomText.value.subheading || '');
</script>
