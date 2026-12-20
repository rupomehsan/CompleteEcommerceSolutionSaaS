<template>
  <div v-if="d">
    <div class="pf-row" style="justify-content:space-between;margin-bottom:12px">
      <h1 style="margin:0">{{ d.tenant.name }} <span class="pf-badge" :class="d.tenant.status">{{ STATUS_LABELS[d.tenant.status] }}</span></h1>
      <a :href="d.shop_url" target="_blank" rel="noopener" class="pf-btn ghost" style="text-decoration:none">শপ খুলুন ↗</a>
    </div>

    <div v-if="msg" class="pf-alert" :class="msgOk ? 'ok' : 'err'">{{ msg }}</div>

    <div class="pf-grid" style="margin-bottom:16px">
      <div class="pf-stat"><b>{{ d.tenant.plan?.name || "—" }}</b><span>প্ল্যান</span></div>
      <div class="pf-stat"><b>{{ date(d.tenant.subscription?.current_period_end) }}</b><span>মেয়াদ শেষ</span></div>
      <div class="pf-stat"><b>{{ d.usage.products }}</b><span>প্রোডাক্ট</span></div>
      <div class="pf-stat"><b>{{ d.usage.orders_this_month }}</b><span>এ মাসের অর্ডার</span></div>
      <div class="pf-stat"><b>{{ d.usage.orders_total }}</b><span>মোট অর্ডার</span></div>
      <div class="pf-stat"><b>{{ d.usage.users }}</b><span>ইউজার</span></div>
    </div>

    <div class="pf-card">
      <h3 style="margin:0 0 10px">অ্যাকশন</h3>
      <div class="pf-row">
        <button v-if="d.tenant.status !== 'suspended'" class="pf-btn danger" @click="act('suspend', {}, 'শপটি সাসপেন্ড করবেন?')">সাসপেন্ড</button>
        <button v-else class="pf-btn" @click="act('activate', {}, 'শপটি চালু করবেন?')">চালু করুন</button>
        <span class="pf-row"><input v-model.number="days" type="number" min="1" max="90" class="pf-input" style="width:80px" /> দিন
          <button class="pf-btn ghost" @click="act('extend-trial', { days })">ট্রায়াল বাড়ান</button>
          <button class="pf-btn ghost" @click="act('activate', { days }, 'এই কয়দিন বিনা পেমেন্টে চালু রাখবেন?')">ফ্রি দিন দিন</button>
        </span>
        <span class="pf-row">
          <select v-model="planId" class="pf-input" style="width:160px"><option v-for="p in plans" :key="p.id" :value="p.id">{{ p.name }}</option></select>
          <button class="pf-btn ghost" @click="act('plan', { plan_id: planId }, 'প্ল্যান বদলাবেন (ইনভয়েস ছাড়া)?')">প্ল্যান বদলান</button>
        </span>
        <button class="pf-btn ghost" @click="impersonate">Owner হিসেবে লগইন ↗</button>
      </div>
    </div>

    <div class="pf-card">
      <h3 style="margin:0 0 10px">তথ্য</h3>
      <table>
        <tr><th style="width:180px">Slug</th><td>{{ d.tenant.slug }}</td></tr>
        <tr><th>ডোমেইন</th><td><div v-for="dm in d.tenant.domains" :key="dm.id">{{ dm.domain }} <span class="pf-muted">{{ dm.verified_at ? "✓ ভেরিফাইড" : "যাচাই বাকি" }}</span></div></td></tr>
        <tr><th>মালিক</th><td>{{ d.owner?.name }} — {{ d.owner?.email }} · {{ d.tenant.owner_phone }}</td></tr>
        <tr><th>ট্রায়াল শেষ</th><td>{{ date(d.tenant.trial_ends_at) }}</td></tr>
        <tr><th>তৈরি</th><td>{{ date(d.tenant.created_at) }}</td></tr>
      </table>
    </div>

    <div class="pf-card">
      <h3 style="margin:0 0 10px">ইনভয়েস</h3>
      <table>
        <thead><tr><th>নম্বর</th><th>টাকা</th><th>অবস্থা</th><th>শেষ তারিখ</th><th>পরিশোধ</th></tr></thead>
        <tbody>
          <tr v-for="i in d.invoices" :key="i.id">
            <td>{{ i.invoice_number }}</td><td>{{ taka(i.amount) }}</td>
            <td><span class="pf-badge" :class="i.status">{{ STATUS_LABELS[i.status] }}</span></td>
            <td>{{ date(i.due_date) }}</td><td class="pf-muted">{{ i.paid_at ? date(i.paid_at) + " · " + (i.transaction_id || "") : "—" }}</td>
          </tr>
          <tr v-if="!d.invoices.length"><td colspan="5" class="pf-muted">কোনো ইনভয়েস নেই</td></tr>
        </tbody>
      </table>
    </div>

    <div class="pf-card">
      <h3 style="margin:0 0 10px">অডিট লগ</h3>
      <div v-for="a in d.audit" :key="a.id" class="pf-muted">{{ date(a.created_at) }} — <b>{{ a.action }}</b> · {{ a.admin?.name || "সিস্টেম" }}</div>
      <div v-if="!d.audit.length" class="pf-muted">কিছু নেই</div>
    </div>
  </div>
</template>

<script>
import api, { date, taka, errorMessage, STATUS_LABELS } from "../api.js";

export default {
  props: ["id"],
  data: () => ({ d: null, plans: [], planId: null, days: 7, msg: "", msgOk: true, STATUS_LABELS }),
  async mounted() {
    await this.load();
    this.plans = (await api.get("plans")).data.data;
  },
  methods: {
    date, taka,
    async load() {
      this.d = (await api.get(`tenants/${this.id}`)).data.data;
      this.planId = this.d.tenant.plan_id;
    },
    async act(action, body, confirmText) {
      if (confirmText && !window.confirm(confirmText)) return;
      try {
        const { data } = await api.post(`tenants/${this.id}/${action}`, body);
        this.msg = data.message; this.msgOk = true;
        await this.load();
      } catch (e) {
        this.msg = errorMessage(e); this.msgOk = false;
      }
    },
    async impersonate() {
      try {
        const { data } = await api.post(`tenants/${this.id}/impersonate`);
        window.open(data.data.url, "_blank", "noopener");
        this.msg = data.message; this.msgOk = true;
      } catch (e) {
        this.msg = errorMessage(e); this.msgOk = false;
      }
    },
  },
};
</script>
