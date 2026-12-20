<template>
  <div ref="root" class="ui-dropdown">
    <div ref="trigger" class="ui-dropdown-trigger" @click="toggle">
      <slot name="trigger" :open="open" />
    </div>

    <Teleport to="body" :disabled="!floating">
      <Transition name="ui-pop">
        <div
          v-if="open"
          ref="menu"
          class="ui-dropdown-menu"
          :class="[floating ? 'is-floating' : `is-${align}`, menuClass]"
          :style="menuStyle"
          role="menu"
          @click="onMenuClick"
        >
          <slot :close="close" />
        </div>
      </Transition>
    </Teleport>
  </div>
</template>

<script>
/**
 * <ui-dropdown> — accessible popover menu.
 *
 *   <ui-dropdown align="end" :width="240">
 *     <template #trigger="{ open }"><button class="btn btn-light">Menu</button></template>
 *     <router-link class="dropdown-item" :to="…">Item</router-link>
 *   </ui-dropdown>
 *
 * - `floating` teleports the menu to <body> with fixed positioning so it can
 *   escape scrolling/overflow containers (used for table row actions).
 * - Clicking an <a>/<button> inside closes the menu; add `data-keep-open`
 *   to an element to keep it open.
 */
export default {
  name: "UiDropdown",
  props: {
    align: { type: String, default: "end" },
    floating: { type: Boolean, default: false },
    width: { type: [String, Number], default: null },
    menuClass: { type: [String, Array, Object], default: "" },
    closeOnSelect: { type: Boolean, default: true },
  },
  emits: ["open", "close"],
  data: () => ({
    open: false,
    coords: { top: 0, left: 0 },
  }),
  computed: {
    menuStyle() {
      const style = {};
      if (this.width) style.width = typeof this.width === "number" ? `${this.width}px` : this.width;
      if (this.floating) {
        style.top = `${this.coords.top}px`;
        style.left = `${this.coords.left}px`;
      }
      return style;
    },
  },
  beforeUnmount() {
    this.unbind();
  },
  methods: {
    toggle() {
      if (this.open) this.close();
      else this.show();
    },

    async show() {
      if (this.open) return;
      this.open = true;
      this.$emit("open");
      document.addEventListener("pointerdown", this.onOutside, true);
      document.addEventListener("keydown", this.onKeydown);
      if (this.floating) {
        window.addEventListener("scroll", this.onViewportChange, true);
        window.addEventListener("resize", this.onViewportChange);
        await this.$nextTick();
        this.position();
      }
    },

    close(restoreFocus = false) {
      if (!this.open) return;
      this.open = false;
      this.$emit("close");
      this.unbind();
      if (restoreFocus) {
        const target = this.$refs.trigger?.querySelector("button, a, [tabindex]");
        target?.focus();
      }
    },

    unbind() {
      document.removeEventListener("pointerdown", this.onOutside, true);
      document.removeEventListener("keydown", this.onKeydown);
      window.removeEventListener("scroll", this.onViewportChange, true);
      window.removeEventListener("resize", this.onViewportChange);
    },

    onOutside(event) {
      const target = event.target;
      if (this.$refs.root?.contains(target) || this.$refs.menu?.contains(target)) return;
      this.close();
    },

    onKeydown(event) {
      if (event.key === "Escape") this.close(true);
    },

    onViewportChange(event) {
      if (event?.type === "scroll" && this.$refs.menu?.contains(event.target)) return;
      this.close();
    },

    onMenuClick(event) {
      if (!this.closeOnSelect) return;
      const item = event.target.closest("a, button");
      if (!item || item.disabled || item.closest("[data-keep-open]")) return;
      this.close();
    },

    position() {
      const trigger = this.$refs.trigger?.getBoundingClientRect();
      const menu = this.$refs.menu;
      if (!trigger || !menu) return;
      const gap = 6;
      const margin = 8;
      const width = menu.offsetWidth;
      const height = menu.offsetHeight;
      let left = this.align === "end" ? trigger.right - width : trigger.left;
      left = Math.min(Math.max(margin, left), window.innerWidth - width - margin);
      let top = trigger.bottom + gap;
      if (top + height > window.innerHeight - margin && trigger.top - gap - height > margin) {
        top = trigger.top - gap - height;
      }
      this.coords = { top, left };
    },
  },
};
</script>
