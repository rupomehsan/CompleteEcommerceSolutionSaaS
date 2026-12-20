<template>
  <div>
    <h1>অডিট লগ</h1>
    <div class="pf-card">
      <table>
        <thead><tr><th>সময়</th><th>অ্যাকশন</th><th>শপ</th><th>অ্যাডমিন</th><th>বিস্তারিত</th><th>IP</th></tr></thead>
        <tbody>
          <tr v-for="a in rows" :key="a.id">
            <td class="pf-muted">{{ new Date(a.created_at).toLocaleString("en-GB") }}</td>
            <td><b>{{ a.action }}</b></td>
            <td><router-link v-if="a.tenant" :to="`/tenants/${a.tenant.id}`">{{ a.tenant.name }}</router-link></td>
            <td>{{ a.admin?.name || "সিস্টেম" }}</td>
            <td class="pf-muted"><code>{{ a.payload ? JSON.stringify(a.payload) : "" }}</code></td>
            <td class="pf-muted">{{ a.ip }}</td>
          </tr>
          <tr v-if="!rows.length"><td colspan="6" class="pf-muted">কিছু নেই</td></tr>
        </tbody>
      </table>
      <div class="pf-pager" v-if="meta.last_page > 1">
        <button class="pf-btn sm ghost" :disabled="meta.current_page <= 1" @click="load(meta.current_page - 1)">আগে</button>
        <span class="pf-muted">{{ meta.current_page }} / {{ meta.last_page }}</span>
        <button class="pf-btn sm ghost" :disabled="meta.current_page >= meta.last_page" @click="load(meta.current_page + 1)">পরে</button>
      </div>
    </div>
  </div>
</template>

<script>
import api from "../api.js";

export default {
  data: () => ({ rows: [], meta: {} }),
  mounted() {
    this.load(1);
  },
  methods: {
    async load(page) {
      const { data } = await api.get("audit-logs", { params: { page } });
      this.rows = data.data.data;
      this.meta = data.data;
    },
  },
};
</script>
