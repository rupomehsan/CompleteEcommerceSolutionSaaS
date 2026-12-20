<template>
  <div class="empty-state">
    <div class="empty-state-icon">
      <i :class="icon" aria-hidden="true"></i>
    </div>
    <h3 class="empty-state-title">{{ title }}</h3>
    <p v-if="text" class="empty-state-text">{{ text }}</p>
    <div v-if="$slots.default" class="empty-state-actions">
      <slot />
    </div>
  </div>
</template>

<script>
/** <empty-state title="No users yet" text="Create the first one."><button …/></empty-state> */
export default {
  name: "EmptyState",
  props: {
    icon: { type: String, default: "fa-regular fa-folder-open" },
    title: { type: String, default: "Nothing here yet" },
    text: { type: String, default: "" },
  },
};
</script>
