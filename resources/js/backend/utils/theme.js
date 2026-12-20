/**
 * Admin appearance manager
 * ---------------------------------------------------------------------------
 * Single source of truth for the panel's look:
 *   mode    'light' | 'dark' | 'system'
 *   accent  one of ACCENTS
 *   sidebar 'light' | 'dark'
 *
 * Everything is written to attributes on <html> (data-theme, data-accent,
 * data-sidebar). The stylesheet maps those to CSS custom properties, so a
 * change is one attribute write: no per-component work, no chart rebuilds.
 * Transitions are suppressed for that single frame (see .theme-switching in
 * resources/css/admin/base.css), which is what makes the switch instant.
 *
 * The inline script in resources/views/backend/app.blade.php applies the
 * saved values before first paint. Keep its defaults in sync with DEFAULTS.
 * The `app-theme` key is shared with the public site (public/js/themeManager.js).
 */
import { computed, reactive, readonly } from "vue";

const KEYS = {
  mode: "app-theme-mode",
  prefs: "admin-ui-prefs",
  legacyTheme: "app-theme",
  legacySystem: "use-system-theme",
};

export const MODES = ["light", "dark", "system"];
export const SIDEBAR_STYLES = ["light", "dark"];
export const ACCENTS = [
  { value: "indigo", label: "Indigo", color: "#4f46e5" },
  { value: "blue", label: "Blue", color: "#2563eb" },
  { value: "violet", label: "Violet", color: "#7c3aed" },
  { value: "emerald", label: "Emerald", color: "#047857" },
  { value: "rose", label: "Rose", color: "#e11d48" },
  { value: "orange", label: "Orange", color: "#c2410c" },
];

export const DEFAULTS = Object.freeze({
  mode: "system",
  accent: "indigo",
  sidebar: "light",
});

const root = document.documentElement;
const darkQuery =
  typeof window.matchMedia === "function"
    ? window.matchMedia("(prefers-color-scheme: dark)")
    : null;

/* ---- storage ------------------------------------------------------------ */
function read(key) {
  try {
    return window.localStorage.getItem(key);
  } catch {
    return null;
  }
}

function write(key, value) {
  try {
    window.localStorage.setItem(key, value);
  } catch {
    /* storage unavailable (private mode): keep the in-memory value */
  }
}

function readMode() {
  const saved = read(KEYS.mode);
  if (MODES.includes(saved)) return saved;
  // Values written by the previous theme manager.
  if (read(KEYS.legacySystem) === "true") return "system";
  if (read(KEYS.legacyTheme) === "dark-theme") return "dark";
  return DEFAULTS.mode;
}

function readPrefs() {
  let saved = {};
  try {
    saved = JSON.parse(read(KEYS.prefs) || "{}") || {};
  } catch {
    saved = {};
  }
  return {
    accent: ACCENTS.some((a) => a.value === saved.accent) ? saved.accent : DEFAULTS.accent,
    sidebar: SIDEBAR_STYLES.includes(saved.sidebar) ? saved.sidebar : DEFAULTS.sidebar,
  };
}

/* ---- state -------------------------------------------------------------- */
const state = reactive({
  mode: readMode(),
  systemDark: Boolean(darkQuery && darkQuery.matches),
  ...readPrefs(),
});

export const theme = readonly(state);
export const resolvedTheme = computed(() =>
  state.mode === "system" ? (state.systemDark ? "dark" : "light") : state.mode
);
export const isDark = computed(() => resolvedTheme.value === "dark");

/* ---- painting ----------------------------------------------------------- */
let releaseFrame = 0;

/** Apply a visual change with transitions disabled for exactly one frame. */
function withoutTransitions(paint) {
  root.classList.add("theme-switching");
  paint();
  cancelAnimationFrame(releaseFrame);
  releaseFrame = requestAnimationFrame(() => {
    releaseFrame = requestAnimationFrame(() => root.classList.remove("theme-switching"));
  });
}

function paintTheme() {
  const value = resolvedTheme.value;
  const dark = value === "dark";
  root.setAttribute("data-theme", value);
  root.classList.toggle("dark-theme", dark);
  root.classList.toggle("light-theme", !dark);
  root.style.colorScheme = value;
  if (document.body) {
    document.body.classList.toggle("dark-theme", dark);
    document.body.classList.toggle("light-theme", !dark);
  }
  const meta = document.querySelector('meta[name="theme-color"]');
  if (meta) meta.setAttribute("content", dark ? "#111722" : "#ffffff");
}

function paintPrefs() {
  root.setAttribute("data-accent", state.accent);
  root.setAttribute("data-sidebar", state.sidebar);
}

function persistMode() {
  write(KEYS.mode, state.mode);
  write(KEYS.legacyTheme, isDark.value ? "dark-theme" : "light-theme");
  write(KEYS.legacySystem, state.mode === "system" ? "true" : "false");
}

function persistPrefs() {
  write(KEYS.prefs, JSON.stringify({ accent: state.accent, sidebar: state.sidebar }));
}

function emit() {
  window.dispatchEvent(
    new CustomEvent("themechange", {
      detail: {
        theme: isDark.value ? "dark-theme" : "light-theme",
        mode: state.mode,
        accent: state.accent,
        sidebar: state.sidebar,
      },
    })
  );
}

/* ---- public API --------------------------------------------------------- */
export function setMode(mode) {
  if (!MODES.includes(mode)) return;
  const before = resolvedTheme.value;
  state.mode = mode;
  persistMode();
  if (resolvedTheme.value !== before) withoutTransitions(paintTheme);
  emit();
}

export function toggleTheme() {
  setMode(isDark.value ? "light" : "dark");
}

export function setAccent(accent) {
  if (!ACCENTS.some((a) => a.value === accent) || state.accent === accent) return;
  state.accent = accent;
  persistPrefs();
  withoutTransitions(paintPrefs);
  emit();
}

export function setSidebarStyle(style) {
  if (!SIDEBAR_STYLES.includes(style) || state.sidebar === style) return;
  state.sidebar = style;
  persistPrefs();
  withoutTransitions(paintPrefs);
  emit();
}

export function resetAppearance() {
  state.mode = DEFAULTS.mode;
  state.accent = DEFAULTS.accent;
  state.sidebar = DEFAULTS.sidebar;
  persistMode();
  persistPrefs();
  withoutTransitions(() => {
    paintTheme();
    paintPrefs();
  });
  emit();
}

/** Composition API helper for components. */
export function useTheme() {
  return {
    theme,
    resolvedTheme,
    isDark,
    setMode,
    toggleTheme,
    setAccent,
    setSidebarStyle,
    resetAppearance,
    ACCENTS,
    MODES,
  };
}

/* ---- environment listeners --------------------------------------------- */
function onSystemChange(event) {
  state.systemDark = event.matches;
  if (state.mode !== "system") return;
  write(KEYS.legacyTheme, event.matches ? "dark-theme" : "light-theme");
  withoutTransitions(paintTheme);
  emit();
}

if (darkQuery) {
  if (typeof darkQuery.addEventListener === "function") {
    darkQuery.addEventListener("change", onSystemChange);
  } else if (typeof darkQuery.addListener === "function") {
    darkQuery.addListener(onSystemChange);
  }
}

// Keep several open admin tabs in step.
window.addEventListener("storage", (event) => {
  if (event.key !== KEYS.mode && event.key !== KEYS.prefs) return;
  state.mode = readMode();
  Object.assign(state, readPrefs());
  withoutTransitions(() => {
    paintTheme();
    paintPrefs();
  });
  emit();
});

// The inline <head> script already painted; repeat once so body classes match.
paintTheme();
paintPrefs();

/* ---- legacy global (older code calls window.themeManager.*) ------------- */
window.themeManager = {
  LIGHT_THEME: "light-theme",
  DARK_THEME: "dark-theme",
  getCurrentTheme: () => (isDark.value ? "dark-theme" : "light-theme"),
  isDarkTheme: () => isDark.value,
  isLightTheme: () => !isDark.value,
  setTheme: (value) => setMode(value === "dark-theme" || value === "dark" ? "dark" : "light"),
  toggleTheme,
  enableSystemPreference: () => setMode("system"),
  disableSystemPreference: () => setMode(resolvedTheme.value),
  onThemeChange(callback) {
    const handler = (event) => callback(event.detail.theme);
    window.addEventListener("themechange", handler);
    return () => window.removeEventListener("themechange", handler);
  },
};
