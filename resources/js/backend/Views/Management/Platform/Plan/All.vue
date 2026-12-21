<template>
  <list-page
    ref="list"
    title="Plans"
    subtitle="What customers can buy: price, package and limits."
    endpoint="plans"
    :columns="columns"
    :tabs="tabs"
    :bulk="bulk"
    search-placeholder="Search plans…"
  >
    <template #actions>
      <router-link :to="{ name: 'CreatePlatformPlan' }" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus" aria-hidden="true"></i> New plan</router-link>
    </template>

    <template #name="{ row }"><router-link class="cell-strong" :to="{ name: 'EditPlatformPlan', params: { id: row.id } }">{{ row.name }}</router-link></template>
    <template #package="{ row }">{{ PACKAGES[row.package] || row.package }}</template>
    <template #price="{ row }">{{ taka(row.price_monthly) }} <small class="text-muted">/ {{ taka(row.price_yearly) }} yearly</small></template>
    <template #products="{ row }">{{ row.limits?.max_products ?? "Unlimited" }}</template>
    <template #orders="{ row }">{{ row.limits?.max_orders_per_month ?? "Unlimited" }}</template>
    <template #domain="{ row }">{{ row.limits?.custom_domain ? "Yes" : "No" }}</template>
    <template #status="{ row }"><status-badge :status="row.is_active ? 'active' : 'inactive'" /></template>

    <template #menu="{ row }">
      <router-link class="dropdown-item" :to="{ name: 'EditPlatformPlan', params: { id: row.id } }"><i class="fa-regular fa-pen-to-square" aria-hidden="true"></i> Edit</router-link>
      <button type="button" class="dropdown-item" @click="toggle(row)">
        <i :class="row.is_active ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye'" aria-hidden="true"></i> {{ row.is_active ? "Stop selling" : "Sell again" }}
      </button>
    </template>
  </list-page>
</template>

<script>
import api, { errorMessage, taka } from "../api.js";
import ListPage from "../components/ListPage.vue";
import StatusBadge from "../components/StatusBadge.vue";
import { PACKAGES } from "./fields.js";

export default {
  components: { ListPage, StatusBadge },
  data: () => ({
    PACKAGES,
    columns: [
      { key: "name", label: "Plan" },
      { key: "package", label: "Package", csv: (row) => PACKAGES[row.package] },
      { key: "price", label: "Monthly price", csv: (row) => row.price_monthly },
      { key: "products", label: "Products", csv: (row) => row.limits?.max_products ?? "Unlimited" },
      { key: "orders", label: "Orders a month", csv: (row) => row.limits?.max_orders_per_month ?? "Unlimited" },
      { key: "domain", label: "Own domain", csv: (row) => Boolean(row.limits?.custom_domain) },
      { key: "subscribers", label: "Shops" },
      { key: "status", label: "Status", csv: (row) => (row.is_active ? "On sale" : "Hidden") },
    ],
    bulk: [
      { value: "sell", label: "Sell again" },
      { value: "hide", label: "Stop selling", question: "Shops already on them are not affected." },
    ],
    tabs: [
      { value: "", label: "All", icon: "fa-solid fa-list" },
      { value: "active", label: "On sale", icon: "fa-regular fa-circle-check" },
      { value: "inactive", label: "Hidden", icon: "fa-regular fa-eye-slash" },
    ],
  }),
  methods: {
    taka,
    async toggle(plan) {
      const question = plan.is_active
        ? `Stop selling “${plan.name}”? Shops already on it are not affected.`
        : `Sell “${plan.name}” again?`;
      if (!(await window.s_confirm(question))) return;
      try {
        await api.put(`plans/${plan.id}`, { ...plan, is_active: !plan.is_active });
        window.s_alert("Saved");
        this.$refs.list.load();
      } catch (e) {
        window.s_alert(errorMessage(e), "error");
      }
    },
  },
};
</script>
