import { computed, reactive } from "vue";
import { humanize } from "@/shared/helpers/humanize";

/**
 * Shared state between Sidebar/Index.vue and its menu components.
 * - query:     search text; menu items filter themselves in place
 * - openGroup: id of the expanded dropdown group (accordion behaviour)
 * - matches:   per-item visibility, used for the "no results" message
 *
 * Because items filter themselves, anything the module generator inserts
 * into the sidebar template is searchable automatically.
 */
export const SIDEBAR_KEY = Symbol("admin-sidebar");

let uid = 0;
export const nextMenuId = () => `sb-item-${++uid}`;

export function createSidebarContext() {
  const state = reactive({
    query: "",
    openGroup: null,
    matches: {},
  });

  const query = computed(() => state.query.trim().toLowerCase());

  return {
    state,
    query,
    searching: computed(() => query.value.length > 0),
    hasResults: computed(() => Object.values(state.matches).some(Boolean)),
    report(id, visible) {
      state.matches[id] = Boolean(visible);
    },
    forget(id) {
      delete state.matches[id];
    },
  };
}

export function matchesQuery(text, query) {
  if (!query) return true;
  return humanize(text).toLowerCase().includes(query) || String(text || "").toLowerCase().includes(query);
}

/**
 * Generated CRUD modules name their routes AllX / CreateX / EditX / DetailsX.
 * Treat the whole family as "active" for the list entry in the menu.
 */
export function isRouteFamilyActive(currentName, routeName) {
  if (!currentName || !routeName) return false;
  if (currentName === routeName) return true;
  const match = /^All(.+)$/.exec(routeName);
  if (!match) return false;
  return ["Create", "Edit", "Details"].some((prefix) => currentName === prefix + match[1]);
}

export { humanize };
