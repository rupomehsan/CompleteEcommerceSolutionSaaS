import axios from "axios";
import { defineStore } from "pinia";

/** Current shop's SaaS status (plan, trial, onboarding) for the banner and pages. */
export const saas_store = defineStore("saas_store", {
  state: () => ({ shop: null, loading: false }),
  actions: {
    async load(force = false) {
      if (this.loading || (this.shop && !force)) return this.shop;
      this.loading = true;
      try {
        const { data } = await axios.get("saas/shop");
        this.shop = data.data;
      } catch (e) {
        this.shop = null;
      } finally {
        this.loading = false;
      }
      return this.shop;
    },
  },
});
