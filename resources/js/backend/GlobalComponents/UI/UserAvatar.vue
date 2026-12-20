<template>
  <span class="ui-avatar" :style="sizeStyle" :title="name || undefined">
    <img v-if="showImage" :src="source" :alt="name || 'avatar'" loading="lazy" @error="failed = true" />
    <span v-else aria-hidden="true">{{ initials }}</span>
  </span>
</template>

<script>
/** Avatar with an initials fallback when the image is missing or broken. */
export default {
  name: "UserAvatar",
  props: {
    src: { type: String, default: "" },
    name: { type: String, default: "" },
    size: { type: Number, default: 36 },
  },
  data: () => ({ failed: false }),
  computed: {
    source() {
      const value = String(this.src || "").trim();
      if (!value) return "";
      if (/^(https?:|data:|blob:|\/)/i.test(value)) return value;
      // A bare word ("avatar") can't be a file path; skip the request and show initials.
      if (!/[./]/.test(value)) return "";
      return `/${value}`;
    },
    showImage() {
      return Boolean(this.source) && !this.failed;
    },
    initials() {
      const parts = String(this.name || "").trim().split(/\s+/).filter(Boolean);
      if (!parts.length) return "?";
      const first = parts[0][0] || "";
      const last = parts.length > 1 ? parts[parts.length - 1][0] : "";
      return (first + last).toUpperCase();
    },
    sizeStyle() {
      return {
        width: `${this.size}px`,
        height: `${this.size}px`,
        fontSize: `${Math.round(this.size * 0.38)}px`,
      };
    },
  },
  watch: {
    src() {
      this.failed = false;
    },
  },
};
</script>
