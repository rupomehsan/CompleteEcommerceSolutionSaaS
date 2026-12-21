<template>
  <list-page
    ref="list"
    title="Shops"
    subtitle="Every customer's shop on the platform."
    endpoint="tenants"
    :columns="columns"
    :tabs="tabs"
    :bulk="bulk"
    search-placeholder="Search name, e-mail, phone or domain…"
    empty-text="Add the first shop, or wait for a customer to sign up."
  >
    <template #actions>
      <router-link :to="{ name: 'CreatePlatformShop' }" class="btn btn-primary btn-sm"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add shop</router-link>
    </template>

    <template #name="{ row }">
      <router-link :to="{ name: 'DetailsPlatformShop', params: { id: row.id } }" class="cell-strong">{{ row.name }}</router-link>
    </template>
    <template #address="{ row }">
      <span v-for="domain in addresses(row)" :key="domain.id" class="d-block">
        {{ domain.domain }} <small v-if="domain.is_primary && row.domains.length > 1" class="text-muted">main</small>
      </span>
    </template>
    <template #plan="{ row }">{{ row.plan?.name || "—" }}</template>
    <template #owner_email="{ row }">
      <span class="d-block">{{ row.owner_email || "—" }}</span>
      <small class="text-muted">{{ row.owner_phone }}</small>
    </template>
    <template #status="{ row }"><status-badge :status="row.status" /></template>
    <template #created_at="{ row }">{{ date(row.created_at) }}</template>

    <template #menu="{ row }">
      <router-link class="dropdown-item" :to="{ name: 'DetailsPlatformShop', params: { id: row.id } }"><i class="fa-regular fa-eye" aria-hidden="true"></i> Details</router-link>
      <router-link class="dropdown-item" :to="{ name: 'AdminPlatformShop', params: { id: row.id } }"><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> Open admin as owner</router-link>
      <div class="dropdown-divider"></div>
      <button v-if="row.status !== 'suspended'" type="button" class="dropdown-item is-danger" @click="act(row, 'suspend', `Suspend “${row.name}”? Its website will close.`)">
        <i class="fa-solid fa-ban" aria-hidden="true"></i> Suspend
      </button>
      <button v-else type="button" class="dropdown-item" @click="act(row, 'activate', `Open “${row.name}” again?`)"><i class="fa-solid fa-play" aria-hidden="true"></i> Activate</button>
    </template>
  </list-page>
</template>

<script>
import api, { date, errorMessage } from "../api.js";
import ListPage from "../components/ListPage.vue";
import StatusBadge from "../components/StatusBadge.vue";

/** Main address first */
const addresses = (row) => [...row.domains].sort((a, b) => Number(b.is_primary) - Number(a.is_primary));

export default {
  components: { ListPage, StatusBadge },
  data: () => ({
    columns: [
      { key: "name", label: "Shop" },
      { key: "address", label: "Address", csv: (row) => addresses(row).map((d) => d.domain) },
      { key: "plan", label: "Plan" },
      { key: "owner_email", label: "Owner", csv: (row) => [row.owner_email, row.owner_phone] },
      { key: "status", label: "Status" },
      { key: "created_at", label: "Created", class: "cell-muted", csv: (row) => date(row.created_at) },
    ],
    bulk: [
      { value: "suspend", label: "Suspend", question: "Their websites will close." },
      { value: "activate", label: "Activate", question: "Only suspended shops are opened again." },
    ],
    tabs: [
      { value: "", label: "All", icon: "fa-solid fa-list" },
      { value: "active", label: "Active", icon: "fa-regular fa-circle-check" },
      { value: "trialing", label: "Trial", icon: "fa-regular fa-clock" },
      { value: "past_due", label: "Payment due", icon: "fa-regular fa-credit-card" },
      { value: "suspended", label: "Suspended", icon: "fa-solid fa-ban" },
    ],
  }),
  methods: {
    date,
    addresses,
    async act(row, action, question) {
      if (!(await window.s_confirm(question))) return;
      try {
        await api.post(`tenants/${row.id}/${action}`);
        window.s_alert("Saved");
        this.$refs.list.load();
      } catch (e) {
        window.s_alert(errorMessage(e), "error");
      }
    },
  },
};
</script>
