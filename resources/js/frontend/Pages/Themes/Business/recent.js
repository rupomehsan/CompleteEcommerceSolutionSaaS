import { reactive, watch } from "vue";

const KEY = "business_recent";
const MAX = 12;

function read() {
  try {
    const list = JSON.parse(localStorage.getItem(KEY) || "[]");
    return Array.isArray(list) ? list : [];
  } catch {
    return [];
  }
}

/** The last products this visitor opened (kept in the browser only): { id, slug, name, image, price, old, in_stock, has_options, category } */
const state = reactive({ list: read() });
watch(
  () => state.list,
  (list) => {
    try {
      localStorage.setItem(KEY, JSON.stringify(list));
    } catch {
      /* ignore */
    }
  },
  { deep: true }
);

export const recent = {
  state,
  add(p) {
    const item = { id: p.id, slug: p.slug, name: p.name, image: p.image, image2: p.image2 || null, price: p.price, old: p.old, in_stock: p.in_stock, has_options: p.has_options, category: p.category, colors: p.colors || [] };
    state.list = [item, ...state.list.filter((x) => x.id !== p.id)].slice(0, MAX);
  },
};
