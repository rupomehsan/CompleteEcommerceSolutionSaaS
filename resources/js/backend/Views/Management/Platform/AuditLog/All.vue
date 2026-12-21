<template>
  <list-page title="Audit log" subtitle="Everything done from the platform, and plan changes made by shops." endpoint="audit-logs" :columns="columns" search-placeholder="Search action or shop…">
    <template #created_at="{ row }">{{ time(row.created_at) }}</template>
    <template #action="{ row }"><b>{{ row.action }}</b></template>
    <template #tenant="{ row }"><router-link v-if="row.tenant" :to="{ name: 'DetailsPlatformShop', params: { id: row.tenant.id } }">{{ row.tenant.name }}</router-link><template v-else>—</template></template>
    <template #admin="{ row }">{{ row.admin?.name || "System" }}</template>
    <template #payload="{ row }"><code>{{ details(row.payload) }}</code></template>
  </list-page>
</template>

<script>
import ListPage from "../components/ListPage.vue";

const time = (value) => new Date(value).toLocaleString("en-GB", { dateStyle: "medium", timeStyle: "short" });
const details = (payload) =>
  (payload ? Object.entries(payload).filter(([, v]) => v !== null && v !== false && v !== "").map(([k, v]) => `${k}: ${typeof v === "object" ? JSON.stringify(v) : v}`).join(", ") : "—");

export default {
  components: { ListPage },
  data: () => ({
    columns: [
      { key: "created_at", label: "Time", class: "cell-muted", csv: (row) => time(row.created_at) },
      { key: "action", label: "Action" },
      { key: "tenant", label: "Shop" },
      { key: "admin", label: "By", csv: (row) => row.admin?.name || "System" },
      { key: "payload", label: "Details", class: "text-wrap", csv: (row) => details(row.payload) },
      { key: "ip", label: "IP", class: "cell-muted" },
    ],
  }),
  methods: { time, details },
};
</script>
