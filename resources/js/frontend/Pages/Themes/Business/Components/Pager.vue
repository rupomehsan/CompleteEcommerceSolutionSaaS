<template>
  <nav v-if="data.last_page > 1" class="bz-pager" :aria-label="$t('পেজ')">
    <template v-for="(link, i) in data.links" :key="i">
      <Link v-if="link.url" :href="link.url" :class="{ on: link.active }" :aria-current="link.active ? 'page' : undefined" :aria-label="edge(i) ? $t(i === 0 ? 'আগের পেজ' : 'পরের পেজ') : $t('পেজ {n}', { n: link.label })">
        <i v-if="edge(i)" :class="i === 0 ? 'fa-solid fa-chevron-left' : 'fa-solid fa-chevron-right'" aria-hidden="true"></i>
        <template v-else>{{ link.label }}</template>
      </Link>
      <span v-else>
        <i v-if="edge(i)" :class="i === 0 ? 'fa-solid fa-chevron-left' : 'fa-solid fa-chevron-right'" aria-hidden="true"></i>
        <template v-else>{{ link.label }}</template>
      </span>
    </template>
  </nav>
</template>

<script setup>
const props = defineProps({ data: { type: Object, required: true } });
const edge = (i) => i === 0 || i === props.data.links.length - 1;
</script>
