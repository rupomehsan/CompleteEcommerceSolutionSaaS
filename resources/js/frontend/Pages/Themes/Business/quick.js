import { reactive } from "vue";
import { t } from "../../../Shared/i18n.js";

/** The quick-view window: opened from a product card, shows one product without leaving the list */
export const quick = reactive({
  open: false,
  loading: false,
  failed: false,
  product: null,
  async show(product) {
    Object.assign(quick, { open: true, loading: true, failed: false, product: null });
    try {
      const res = await fetch(`/quick/${product.slug}`, { headers: { Accept: "application/json" }, credentials: "same-origin" });
      if (!res.ok) throw new Error(t("লোড করা যায়নি"));
      quick.product = await res.json();
    } catch {
      quick.failed = true;
    } finally {
      quick.loading = false;
    }
  },
  close() {
    quick.open = false;
  },
});
