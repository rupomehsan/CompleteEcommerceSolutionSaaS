<template>
  <div>
    <div class="pf-row" style="justify-content:space-between;margin-bottom:12px">
      <h1 style="margin:0">প্ল্যান</h1>
      <button class="pf-btn" @click="edit(null)">+ নতুন প্ল্যান</button>
    </div>
    <div v-if="msg" class="pf-alert" :class="msgOk ? 'ok' : 'err'">{{ msg }}</div>

    <div class="pf-card">
      <table>
        <thead><tr><th>প্ল্যান</th><th>মাসিক</th><th>বাৎসরিক</th><th>ট্রায়াল</th><th>সীমা</th><th>গ্রাহক</th><th></th></tr></thead>
        <tbody>
          <tr v-for="p in plans" :key="p.id" :style="{ opacity: p.is_active ? 1 : .5 }">
            <td><b>{{ p.name }}</b><div class="pf-muted">{{ p.slug }}{{ p.is_active ? "" : " · বন্ধ" }}</div></td>
            <td>{{ taka(p.price_monthly) }}</td><td>{{ taka(p.price_yearly) }}</td><td>{{ p.trial_days }} দিন</td>
            <td class="pf-muted">
              <div v-for="k in numberKeys" :key="k">{{ labels[k] }}: {{ p.limits?.[k] ?? "∞" }}</div>
              <div>{{ featureKeys.filter((k) => p.limits?.[k]).map((k) => labels[k]).join(", ") || "—" }}</div>
            </td>
            <td>{{ p.subscribers }}</td>
            <td><button class="pf-btn sm ghost" @click="edit(p)">এডিট</button></td>
          </tr>
        </tbody>
      </table>
    </div>

    <form v-if="form" class="pf-card" @submit.prevent="save">
      <h3 style="margin:0 0 6px">{{ form.id ? "প্ল্যান এডিট" : "নতুন প্ল্যান" }}</h3>
      <div class="pf-grid">
        <div><label class="pf-label">নাম</label><input v-model="form.name" class="pf-input" required /></div>
        <div><label class="pf-label">Slug</label><input v-model="form.slug" class="pf-input" required /></div>
        <div><label class="pf-label">মাসিক দাম (৳)</label><input v-model.number="form.price_monthly" type="number" min="0" class="pf-input" required /></div>
        <div><label class="pf-label">বাৎসরিক দাম (৳)</label><input v-model.number="form.price_yearly" type="number" min="0" class="pf-input" required /></div>
        <div><label class="pf-label">ট্রায়াল (দিন)</label><input v-model.number="form.trial_days" type="number" min="0" max="90" class="pf-input" required /></div>
        <div><label class="pf-label">ক্রম</label><input v-model.number="form.sort_order" type="number" min="0" class="pf-input" /></div>
        <div v-for="k in numberKeys" :key="k">
          <label class="pf-label">{{ labels[k] }} (খালি = আনলিমিটেড)</label>
          <input v-model="form.limits[k]" type="number" min="0" class="pf-input" />
        </div>
      </div>
      <div class="pf-row" style="margin-top:10px">
        <label v-for="k in featureKeys" :key="k"><input v-model="form.limits[k]" type="checkbox" /> {{ labels[k] }}</label>
        <label><input v-model="form.is_active" type="checkbox" /> চালু</label>
      </div>
      <div class="pf-row" style="margin-top:12px">
        <button class="pf-btn">সংরক্ষণ</button>
        <button type="button" class="pf-btn ghost" @click="form = null">বাতিল</button>
      </div>
    </form>
  </div>
</template>

<script>
import api, { taka, errorMessage } from "../api.js";

const numberKeys = ["max_products", "max_orders_per_month", "max_staff", "storage_mb"];
const featureKeys = ["custom_domain", "remove_branding", "sms_notifications"];

export default {
  data: () => ({
    plans: [], form: null, msg: "", msgOk: true, numberKeys, featureKeys,
    labels: {
      max_products: "প্রোডাক্ট", max_orders_per_month: "মাসিক অর্ডার", max_staff: "ইউজার", storage_mb: "স্টোরেজ (MB)",
      custom_domain: "কাস্টম ডোমেইন", remove_branding: "ব্যাজ ছাড়া", sms_notifications: "SMS",
    },
  }),
  mounted() {
    this.load();
  },
  methods: {
    taka,
    async load() {
      this.plans = (await api.get("plans")).data.data;
    },
    edit(p) {
      const limits = {};
      numberKeys.forEach((k) => (limits[k] = p?.limits?.[k] ?? ""));
      featureKeys.forEach((k) => (limits[k] = !!p?.limits?.[k]));
      this.form = p
        ? { ...p, limits }
        : { name: "", slug: "", price_monthly: 0, price_yearly: 0, trial_days: 14, sort_order: this.plans.length + 1, is_active: true, limits };
    },
    async save() {
      try {
        const { id, subscribers, created_at, updated_at, ...body } = this.form;
        const { data } = id ? await api.put(`plans/${id}`, body) : await api.post("plans", body);
        this.msg = data.message; this.msgOk = true; this.form = null;
        await this.load();
      } catch (e) {
        this.msg = errorMessage(e); this.msgOk = false;
      }
    },
  },
};
</script>
