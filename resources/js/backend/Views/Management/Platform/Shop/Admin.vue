<template>
  <div class="pf-switch">
    <header class="pf-switch-bar">
      <button type="button" class="btn btn-light btn-sm" @click="$router.push(back)"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Platform</button>
      <label class="tb-package" :data-package="shop?.plan?.package">
        <i class="fa-solid fa-store" aria-hidden="true"></i>
        <select :value="id" aria-label="Switch to another shop" @change="$router.replace({ params: { id: $event.target.value } })">
          <option v-if="!shops.length" :value="id">Loading…</option>
          <optgroup label="Plan admin panels">
            <option v-for="d in demos" :key="d.id" :value="String(d.id)">{{ d.label }}</option>
          </optgroup>
          <optgroup v-if="customers.length" label="Customers' shops">
            <option v-for="s in customers" :key="s.id" :value="String(s.id)">{{ s.name }} ({{ s.plan?.name || "no plan" }})</option>
          </optgroup>
        </select>
      </label>
      <span class="pf-muted pf-switch-note">{{ shop?.name }}: you are working as the owner.</span>
      <router-link class="btn btn-light btn-sm" :to="{ name: 'DetailsPlatformShop', params: { id } }">Plan & domains</router-link>
    </header>

    <div v-if="problem" class="p-4"><div class="alert alert-danger">{{ problem }}</div></div>
    <iframe v-else-if="src" :key="src" :src="src" :title="`Admin of ${shop?.name || 'shop'}`"></iframe>
    <div v-if="!src && !problem" class="pf-switch-wait"><span class="spinner-border" role="status" aria-label="Opening the shop"></span></div>
  </div>
</template>

<script>
import api, { errorMessage, shop_admin_url } from "../api.js";

/** A shop's own admin inside the platform panel: same tab, with a bar to switch shop or go back. */
export default {
  props: { id: { type: String, required: true } },
  data: () => ({ shops: [], demos: [], src: "", problem: "", back: { name: "adminDashboard" } }),
  computed: {
    customers() {
      return this.shops.filter((s) => !this.demos.some((d) => d.id === s.id));
    },
    shop() {
      return this.shops.find((s) => String(s.id) === this.id);
    },
  },
  watch: {
    id: { immediate: true, handler: "open" },
  },
  // Not history.back(): pages visited inside the frame are in the same history
  beforeRouteEnter(to, from, next) {
    next((page) => {
      if (from.name) page.back = { name: from.name, params: from.params, query: from.query };
    });
  },
  async created() {
    const [demos, shops] = await Promise.all([api.get("demo-shops"), api.get("tenants", { params: { limit: 100 } })]);
    this.demos = demos.data.data;
    this.shops = shops.data.data.data;
  },
  methods: {
    async open() {
      const id = this.id;
      this.src = "";
      this.problem = "";
      try {
        const url = await shop_admin_url(id);
        if (id === this.id) this.src = url;
      } catch (e) {
        if (id === this.id) this.problem = errorMessage(e);
      }
    },
  },
};
</script>
