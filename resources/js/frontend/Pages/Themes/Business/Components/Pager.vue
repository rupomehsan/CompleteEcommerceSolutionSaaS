<template>
  <nav v-if="data.last_page > 1" class="bz-pager" aria-label="পেজ">
    <template v-for="(link, i) in data.links" :key="i">
      <Link v-if="link.url" :href="link.url" :class="{ on: link.active }" :aria-current="link.active ? 'page' : undefined">{{ label(link.label, i) }}</Link>
      <span v-else>{{ label(link.label, i) }}</span>
    </template>
  </nav>
</template>

<script setup>
const props = defineProps({ data: { type: Object, required: true } });
const label = (text, i) => (i === 0 ? "আগের" : i === props.data.links.length - 1 ? "পরের" : text);
</script>
