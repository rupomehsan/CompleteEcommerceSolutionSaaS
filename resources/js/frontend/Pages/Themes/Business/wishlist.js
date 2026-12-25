import { computed, reactive } from "vue";
import { router } from "@inertiajs/vue3";
import { t } from "../../../Shared/i18n.js";
import { cart, csrfHeaders } from "./cart.js";

// The wishlist belongs to a signed-in customer and lives on the server only. A visitor who is not signed in is sent to the
// login page when they try to heart something; nothing is kept in the browser (an old guest list from earlier versions is dropped).
try {
  localStorage.removeItem("business_wishlist");
} catch {
  /* ignore */
}

const state = reactive({ ids: [], customer: false, loaded: false, ready: false });

async function send(path, body) {
  try {
    const res = await fetch(path, { method: "POST", credentials: "same-origin", headers: { "Content-Type": "application/json", Accept: "application/json", ...csrfHeaders() }, body: JSON.stringify(body) });
    return res.ok ? await res.json() : null;
  } catch {
    return null;
  }
}

export const wishlist = {
  state,
  count: computed(() => state.ids.length),
  has: (id) => state.customer && state.ids.includes(Number(id)),

  /** Heart / un-heart a product. Not signed in: go and log in first, then come back to this page. */
  toggle(product) {
    if (!state.customer) {
      cart.notify(t("পছন্দের তালিকায় রাখতে আগে লগইন করুন"));
      return router.visit(`/account/login?next=${encodeURIComponent(window.location.pathname + window.location.search)}`);
    }
    const id = Number(product.id);
    const on = !state.ids.includes(id);
    state.ids = on ? [id, ...state.ids] : state.ids.filter((x) => x !== id);
    cart.notify(on ? t("পছন্দের তালিকায় যোগ হয়েছে") : t("পছন্দের তালিকা থেকে সরানো হয়েছে"));
    send("/account/wishlist/toggle", { product_id: id, on }).then((data) => data && (state.ids = data.ids));
  },

  /** Called with who is signed in: a customer's list is fetched from the server, a visitor has none */
  async connect(signedIn) {
    state.customer = signedIn;
    if (!signedIn) {
      state.ids = [];
      state.loaded = false;
      state.ready = false;
      return;
    }
    if (state.loaded) return;
    state.loaded = true;
    const data = await send("/account/wishlist/sync", { ids: [] });
    if (data) state.ids = data.ids;
    state.ready = true;
  },

  /** Sign-out: nothing stays on this device */
  clear() {
    state.ids = [];
    state.customer = false;
    state.loaded = false;
    state.ready = false;
  },
};
