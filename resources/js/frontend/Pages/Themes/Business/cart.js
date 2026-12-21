import { computed, reactive, watch } from "vue";

const KEY = "business_cart";

/** One line per product + chosen options: { key, id, slug, name, image, price, qty, options } */
function read() {
  try {
    const lines = JSON.parse(localStorage.getItem(KEY) || "[]");
    return Array.isArray(lines) ? lines : [];
  } catch {
    return [];
  }
}

const state = reactive({ lines: read(), message: "" });
let timer = null;

watch(
  () => state.lines,
  (lines) => {
    try {
      localStorage.setItem(KEY, JSON.stringify(lines));
    } catch {
      /* private mode: the cart lasts until the tab closes */
    }
  },
  { deep: true }
);

function say(message) {
  state.message = message;
  clearTimeout(timer);
  timer = setTimeout(() => (state.message = ""), 2600);
}

export const cart = {
  state,
  count: computed(() => state.lines.reduce((sum, line) => sum + line.qty, 0)),
  subtotal: computed(() => state.lines.reduce((sum, line) => sum + line.qty * line.price, 0)),
  ids: () => [...new Set(state.lines.map((line) => line.id))].join(","),

  add(product, qty = 1, options = null) {
    const key = product.id + "::" + JSON.stringify(options || {});
    const line = state.lines.find((l) => l.key === key);
    if (line) line.qty += qty;
    else state.lines.push({ key, id: product.id, slug: product.slug, name: product.name, image: product.image, price: product.price, qty, options });
    say("কার্টে যোগ হয়েছে");
  },
  setQty(key, qty) {
    const line = state.lines.find((l) => l.key === key);
    if (line) line.qty = Math.max(1, Math.min(1000, Number(qty) || 1));
  },
  remove(key) {
    state.lines = state.lines.filter((l) => l.key !== key);
  },
  clear() {
    state.lines = [];
  },
  /** Bring saved lines up to date with the shop; products no longer sold drop out. */
  sync(products) {
    const now = Object.fromEntries(products.map((p) => [p.id, p]));
    const before = state.lines.length;
    state.lines = state.lines
      .filter((line) => now[line.id])
      .map((line) => ({ ...line, name: now[line.id].name, price: now[line.id].price, image: now[line.id].image, slug: now[line.id].slug }));
    if (state.lines.length < before) say("কিছু পণ্য আর পাওয়া যাচ্ছে না, তাই কার্ট থেকে সরানো হয়েছে");
  },
};

export const taka = (value) => "৳" + Number(value || 0).toLocaleString("en-IN", { maximumFractionDigits: 2 });

export const url = (path) => (!path ? null : /^(https?:)?\/\/|^data:|^\//.test(path) ? path : "/" + path);

export const date = (value) => (value ? new Date(value).toLocaleDateString("bn-BD", { day: "numeric", month: "long", year: "numeric" }) : "");
