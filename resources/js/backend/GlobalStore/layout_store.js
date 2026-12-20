import { defineStore } from "pinia";

/**
 * Shell layout state shared by the sidebar, topbar and customizer.
 * Only the desktop "collapsed rail" preference is persisted.
 */
const COLLAPSED_KEY = "admin-sidebar-collapsed";
const mobileQuery =
  typeof window.matchMedia === "function" ? window.matchMedia("(max-width: 991.98px)") : null;

function readCollapsed() {
  try {
    return window.localStorage.getItem(COLLAPSED_KEY) === "1";
  } catch {
    return false;
  }
}

let viewportWatched = false;

export const layout_store = defineStore("layout_store", {
  state: () => ({
    sidebar_collapsed: readCollapsed(),
    sidebar_mobile_open: false,
    customizer_open: false,
    is_mobile: Boolean(mobileQuery && mobileQuery.matches),
    // Incremented to ask the sidebar to focus its search box (topbar button, shortcuts).
    search_request: 0,
  }),

  actions: {
    /** Topbar burger: collapses the rail on desktop, opens the drawer on mobile. */
    toggle_sidebar() {
      if (this.is_mobile) {
        this.sidebar_mobile_open = !this.sidebar_mobile_open;
      } else {
        this.set_sidebar_collapsed(!this.sidebar_collapsed);
      }
    },

    set_sidebar_collapsed(value) {
      this.sidebar_collapsed = Boolean(value);
      try {
        window.localStorage.setItem(COLLAPSED_KEY, this.sidebar_collapsed ? "1" : "0");
      } catch {
        /* ignore */
      }
    },

    open_mobile_sidebar() {
      this.sidebar_mobile_open = true;
    },

    close_mobile_sidebar() {
      this.sidebar_mobile_open = false;
    },

    open_customizer() {
      this.customizer_open = true;
    },

    close_customizer() {
      this.customizer_open = false;
    },

    request_menu_search() {
      this.search_request += 1;
    },

    /** Call once (App.vue). Closes the mobile drawer when the viewport grows. */
    watch_viewport() {
      if (viewportWatched || !mobileQuery) return;
      viewportWatched = true;
      const sync = (event) => {
        this.is_mobile = event.matches;
        if (!event.matches) this.sidebar_mobile_open = false;
      };
      if (typeof mobileQuery.addEventListener === "function") {
        mobileQuery.addEventListener("change", sync);
      } else if (typeof mobileQuery.addListener === "function") {
        mobileQuery.addListener(sync);
      }
    },
  },
});
