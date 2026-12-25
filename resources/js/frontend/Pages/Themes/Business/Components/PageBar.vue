<template>
  <div class="bz-pagebar">
    <div class="bz-wrap">
      <nav class="bz-crumbs" aria-label="Breadcrumb">
        <ol>
          <li v-for="(crumb, i) in trail" :key="i">
            <Link v-if="crumb.href" :href="crumb.href">{{ crumb.label }}</Link>
            <span v-else aria-current="page">{{ crumb.label }}</span>
          </li>
        </ol>
      </nav>
      <slot />
    </div>
  </div>
</template>

<script setup>
defineProps({ trail: { type: Array, required: true } });
</script>
