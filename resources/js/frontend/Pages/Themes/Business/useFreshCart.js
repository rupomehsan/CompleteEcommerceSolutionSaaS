import { onMounted } from "vue";
import { router } from "@inertiajs/vue3";
import { cart } from "./cart.js";

/** Cart and checkout pages: replace saved prices with the shop's current ones. */
export function useFreshCart() {
  onMounted(() => {
    const ids = cart.ids();
    if (!ids) return;
    router.reload({ data: { ids }, only: ["products"], replace: true, onSuccess: (page) => cart.sync(page.props.products) });
  });
}
