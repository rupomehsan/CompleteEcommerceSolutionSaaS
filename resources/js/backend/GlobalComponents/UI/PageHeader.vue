<template>
  <div class="page-header">
    <div class="page-header-main">
      <div v-if="icon" class="page-header-icon">
        <i :class="icon" aria-hidden="true"></i>
      </div>
      <div class="min-w-0">
        <h1 class="page-title">
          <slot name="title">{{ title }}</slot>
        </h1>
        <p v-if="subtitle || $slots.subtitle" class="page-subtitle">
          <slot name="subtitle">{{ subtitle }}</slot>
        </p>
      </div>
    </div>
    <div v-if="$slots.actions" class="page-header-actions">
      <slot name="actions" />
    </div>
  </div>
</template>

<script>
/**
 * <page-header title="Users" subtitle="Manage accounts" icon="fa-solid fa-users">
 *   <template #actions>…buttons…</template>
 * </page-header>
 */
export default {
  name: "PageHeader",
  props: {
    title: { type: String, default: "" },
    subtitle: { type: String, default: "" },
    icon: { type: String, default: "" },
  },
};
</script>
