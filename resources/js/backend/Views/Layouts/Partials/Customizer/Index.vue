<template>
  <Teleport to="body">
    <Transition name="fade">
      <div v-if="open" class="ui-drawer-backdrop" @click="close"></div>
    </Transition>
    <Transition name="drawer" @after-enter="focusPanel">
      <aside
        v-if="open"
        ref="panel"
        class="ui-drawer"
        role="dialog"
        aria-modal="true"
        aria-labelledby="customizer-title"
        tabindex="-1"
      >
        <header class="ui-drawer-header">
          <div>
            <h2 id="customizer-title" class="ui-drawer-title">Customize</h2>
            <p class="ui-drawer-subtitle">Personalize the admin panel. Saved on this device.</p>
          </div>
          <button type="button" class="btn btn-ghost btn-sm btn-icon" aria-label="Close" @click="close">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
          </button>
        </header>

        <div class="ui-drawer-body">
          <section class="ui-drawer-section">
            <span class="ui-drawer-label">Appearance</span>
            <div class="option-grid">
              <button
                v-for="mode in modes"
                :key="mode.value"
                type="button"
                class="option-card"
                :class="{ 'is-active': theme.mode === mode.value }"
                :aria-pressed="theme.mode === mode.value ? 'true' : 'false'"
                @click="setMode(mode.value)"
              >
                <span class="option-preview" :style="{ background: mode.page }">
                  <span :style="{ background: mode.side }"></span>
                  <span :style="{ background: mode.card }"></span>
                </span>
                <span class="option-card-label">
                  <i :class="mode.icon" aria-hidden="true"></i>{{ mode.label }}
                </span>
              </button>
            </div>
          </section>

          <section class="ui-drawer-section">
            <span class="ui-drawer-label">Accent color</span>
            <div class="swatch-row">
              <button
                v-for="accent in ACCENTS"
                :key="accent.value"
                type="button"
                class="swatch"
                :class="{ 'is-active': theme.accent === accent.value }"
                :style="{ '--swatch': accent.color }"
                :title="accent.label"
                :aria-label="`${accent.label} accent`"
                :aria-pressed="theme.accent === accent.value ? 'true' : 'false'"
                @click="setAccent(accent.value)"
              >
                <i v-if="theme.accent === accent.value" class="fa-solid fa-check" aria-hidden="true"></i>
              </button>
            </div>
          </section>

          <section class="ui-drawer-section">
            <span class="ui-drawer-label">Sidebar</span>
            <div class="option-grid is-2">
              <button
                v-for="style in sidebarStyles"
                :key="style.value"
                type="button"
                class="option-card"
                :class="{ 'is-active': theme.sidebar === style.value }"
                :aria-pressed="theme.sidebar === style.value ? 'true' : 'false'"
                @click="setSidebarStyle(style.value)"
              >
                <span class="option-preview" :style="{ background: style.page }">
                  <span :style="{ background: style.side }"></span>
                  <span :style="{ background: style.card }"></span>
                </span>
                <span class="option-card-label">{{ style.label }}</span>
              </button>
            </div>
          </section>

          <section class="ui-drawer-section">
            <span class="ui-drawer-label">Layout</span>
            <label class="setting-row">
              <span>
                <span class="setting-row-title d-block">Collapsed sidebar</span>
                <span class="setting-row-text">Show icons only. Hover the rail to expand it.</span>
              </span>
              <span class="ui-switch">
                <input
                  type="checkbox"
                  :checked="layout.sidebar_collapsed"
                  @change="layout.set_sidebar_collapsed($event.target.checked)"
                />
                <span></span>
              </span>
            </label>
          </section>
        </div>

        <footer class="ui-drawer-footer">
          <button type="button" class="btn btn-light" @click="reset">
            <i class="fa-solid fa-rotate-left" aria-hidden="true"></i> Reset
          </button>
          <button type="button" class="btn btn-primary" @click="close">Done</button>
        </footer>
      </aside>
    </Transition>
  </Teleport>
</template>

<script>
import { layout_store } from "../../../../GlobalStore/layout_store";
import {
  ACCENTS,
  resetAppearance,
  setAccent,
  setMode,
  setSidebarStyle,
  theme,
} from "../../../../utils/theme";

const MODES = [
  { value: "light", label: "Light", icon: "fa-regular fa-sun", page: "#f1f3f8", side: "#ffffff", card: "#ffffff" },
  { value: "dark", label: "Dark", icon: "fa-regular fa-moon", page: "#0b0f17", side: "#111722", card: "#1a2230" },
  {
    value: "system",
    label: "System",
    icon: "fa-solid fa-desktop",
    page: "linear-gradient(135deg, #f1f3f8 50%, #0b0f17 50%)",
    side: "linear-gradient(135deg, #ffffff 50%, #111722 50%)",
    card: "linear-gradient(135deg, #ffffff 50%, #1a2230 50%)",
  },
];

const SIDEBAR_STYLES = [
  { value: "light", label: "Light", page: "#f1f3f8", side: "#ffffff", card: "#ffffff" },
  { value: "dark", label: "Dark", page: "#f1f3f8", side: "#0f172a", card: "#ffffff" },
];

export default {
  data: () => ({
    modes: MODES,
    sidebarStyles: SIDEBAR_STYLES,
    ACCENTS,
  }),
  computed: {
    layout() {
      return layout_store();
    },
    open() {
      return this.layout.customizer_open;
    },
    theme() {
      return theme;
    },
  },
  watch: {
    open(value) {
      if (value) document.addEventListener("keydown", this.onKeydown);
      else document.removeEventListener("keydown", this.onKeydown);
    },
  },
  beforeUnmount() {
    document.removeEventListener("keydown", this.onKeydown);
  },
  methods: {
    setMode,
    setAccent,
    setSidebarStyle,
    close() {
      this.layout.close_customizer();
    },
    reset() {
      resetAppearance();
      this.layout.set_sidebar_collapsed(false);
    },
    focusPanel() {
      this.$refs.panel?.focus();
    },
    onKeydown(event) {
      if (event.key === "Escape") this.close();
    },
  },
};
</script>
