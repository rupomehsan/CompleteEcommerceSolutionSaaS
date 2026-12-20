<template>
  <div>
    <h1>শপসমূহ</h1>
    <div class="pf-card">
      <div class="pf-row" style="margin-bottom:12px">
        <input v-model="search" class="pf-input" style="max-width:280px" placeholder="নাম, slug বা ইমেইল…" @keyup.enter="load(1)" />
        <select v-model="status" class="pf-input" style="max-width:180px" @change="load(1)">
          <option value="">সব অবস্থা</option>
          <option v-for="(label, s) in statuses" :key="s" :value="s">{{ label }}</option>
        </select>
        <button class="pf-btn ghost" @click="load(1)">খুঁজুন</button>
      </div>
      <table>
        <thead><tr><th>শপ</th><th>অবস্থা</th><th>প্ল্যান</th><th>মালিক</th><th>তৈরি</th><th></th></tr></thead>
        <tbody>
          <tr v-for="t in rows" :key="t.id">
            <td><b>{{ t.name }}</b><div class="pf-muted">{{ t.slug }}</div></td>
            <td><span class="pf-badge" :class="t.status">{{ STATUS_LABELS[t.status] || t.status }}</span></td>
            <td>{{ t.plan?.name || "—" }}</td>
            <td class="pf-muted">{{ t.owner_email || "—" }}<br />{{ t.owner_phone }}</td>
            <td class="pf-muted">{{ date(t.created_at) }}</td>
            <td><router-link :to="`/tenants/${t.id}`" class="pf-btn sm ghost" style="text-decoration:none">বিস্তারিত</router-link></td>
          </tr>
          <tr v-if="!rows.length"><td colspan="6" class="pf-muted">কোনো শপ পাওয়া যায়নি</td></tr>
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
import api, { date, STATUS_LABELS } from "../api.js";

export default {
  data: () => ({
    rows: [], meta: {}, search: "", status: "", STATUS_LABELS,
    statuses: { pending: "অপেক্ষমাণ", trialing: "ট্রায়াল", active: "চালু", past_due: "বকেয়া", suspended: "সাসপেন্ড", cancelled: "বাতিল" },
  }),
  mounted() {
    this.load(1);
  },
  methods: {
    date,
    async load(page) {
      const { data } = await api.get("tenants", { params: { page, search: this.search || undefined, status: this.status || undefined } });
      this.rows = data.data.data;
      this.meta = data.data;
    },
  },
};
</script>
