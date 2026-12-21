<template>
  <div class="py-3">
    <h4 class="mb-3">বিলিং ও সাবস্ক্রিপশন</h4>
    <div v-if="paymentNotice" class="alert" :class="paymentNotice.cls">{{ paymentNotice.text }}</div>
    <div v-if="!b" class="text-muted">লোড হচ্ছে…</div>
    <template v-else>
      <div class="row g-3 mb-3">
        <div class="col-md-4">
          <div class="card h-100"><div class="card-body">
            <div class="text-muted small">বর্তমান প্ল্যান</div>
            <h5 class="mb-1">{{ b.subscription?.plan?.name || "—" }} <span class="badge" :class="badge(b.status)">{{ label(b.status) }}</span></h5>
            <div class="small text-muted">মেয়াদ শেষ: {{ date(b.subscription?.current_period_end) }} · {{ b.subscription?.billing_cycle === "yearly" ? "বাৎসরিক" : "মাসিক" }}</div>
            <div v-if="b.subscription?.next_plan" class="small mt-1">{{ date(b.subscription.plan_changes_at) }} তারিখে <b>{{ b.subscription.next_plan.name }}</b> প্ল্যান চালু হবে।
              <button class="btn btn-link btn-sm p-0" @click="keepPlan">এখনকার প্ল্যানই রাখুন</button></div>
            <div v-if="b.subscription?.cancel_at" class="small text-danger mt-1">{{ date(b.subscription.cancel_at) }} তারিখে বাতিল হবে
              <button class="btn btn-link btn-sm p-0" @click="resume">বাতিল তুলে নিন</button></div>
            <button v-else-if="b.subscription && b.status !== 'cancelled'" class="btn btn-link btn-sm p-0 text-danger mt-1" @click="cancel">সাবস্ক্রিপশন বাতিল</button>
          </div></div>
        </div>
        <div class="col-md-8">
          <div class="card h-100"><div class="card-body">
            <div class="text-muted small mb-2">ব্যবহার</div>
            <div v-for="u in usageRows" :key="u.key" class="mb-2">
              <div class="d-flex justify-content-between small"><span>{{ u.label }}</span><span>{{ u.used }} / {{ u.limit ?? "∞" }}</span></div>
              <div class="progress" style="height:6px"><div class="progress-bar" :class="u.pct >= 100 ? 'bg-danger' : u.pct >= 80 ? 'bg-warning' : 'bg-success'" :style="{ width: Math.min(u.pct, 100) + '%' }"></div></div>
            </div>
          </div></div>
        </div>
      </div>

      <div v-if="open" class="card mb-3 border-warning"><div class="card-body">
        <h6>পরিশোধ বাকি: {{ open.invoice_number }} — ৳{{ open.amount }} <span class="text-muted small">(শেষ তারিখ {{ date(open.due_date) }})</span></h6>
        <button v-if="b.payment_info.online" class="btn btn-success mb-3" :disabled="redirecting" @click="payOnline">
          {{ redirecting ? "গেটওয়েতে নিয়ে যাওয়া হচ্ছে…" : "অনলাইনে পেমেন্ট করুন (কার্ড / bKash / নগদ)" }}
        </button>
        <p class="small mb-2" v-if="b.payment_info.bkash || b.payment_info.nagad">
          নিচের নম্বরে <b>Send Money</b> করুন, তারপর Transaction ID দিন:
          <span v-if="b.payment_info.bkash"> bKash: <b>{{ b.payment_info.bkash }}</b></span>
          <span v-if="b.payment_info.nagad"> · Nagad: <b>{{ b.payment_info.nagad }}</b></span>
        </p>
        <div v-if="open.submitted_at" class="alert alert-info py-2 small mb-2">
          আপনার দেওয়া TrxID <b>{{ open.payment_submission?.transaction_id }}</b> যাচাই করা হচ্ছে। চাইলে আবার জমা দিতে পারেন।
        </div>
        <form class="row g-2" @submit.prevent="pay">
          <div class="col-md-3"><select v-model="payment.method" class="form-control"><option value="bkash">bKash</option><option value="nagad">Nagad</option><option value="rocket">Rocket</option><option value="bank">ব্যাংক</option></select></div>
          <div class="col-md-4"><input v-model="payment.transaction_id" class="form-control" placeholder="Transaction ID" required /></div>
          <div class="col-md-3"><input v-model="payment.sender_number" class="form-control" placeholder="যে নম্বর থেকে পাঠিয়েছেন" /></div>
          <div class="col-md-2"><button class="btn btn-primary w-100">জমা দিন</button></div>
        </form>
      </div></div>

      <div class="card mb-3"><div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="mb-0">প্ল্যান বেছে নিন</h6>
          <div class="btn-group btn-group-sm">
            <button class="btn" :class="cycle === 'monthly' ? 'btn-primary' : 'btn-outline-primary'" @click="cycle = 'monthly'">মাসিক</button>
            <button class="btn" :class="cycle === 'yearly' ? 'btn-primary' : 'btn-outline-primary'" @click="cycle = 'yearly'">বাৎসরিক</button>
          </div>
        </div>
        <div class="row g-3">
          <div v-for="p in b.plans" :key="p.id" class="col-md-4">
            <div class="border rounded p-3 h-100" :class="{ 'border-primary': p.slug === ($route.query.plan || b.subscription?.plan?.slug) }">
              <h6>{{ p.name }}</h6>
              <div class="fs-4 fw-bold">৳{{ cycle === "yearly" ? p.price_yearly : p.price_monthly }}<small class="text-muted fs-6">/{{ cycle === "yearly" ? "বছর" : "মাস" }}</small></div>
              <ul class="small text-muted ps-3 my-2">
                <li>প্রোডাক্ট: {{ p.limits?.max_products ?? "আনলিমিটেড" }}</li>
                <li>মাসিক অর্ডার: {{ p.limits?.max_orders_per_month ?? "আনলিমিটেড" }}</li>
                <li>ইউজার: {{ p.limits?.max_staff ?? "আনলিমিটেড" }}</li>
                <li v-if="p.limits?.custom_domain">কাস্টম ডোমেইন</li>
                <li v-if="p.limits?.remove_branding">"Powered by" ব্যাজ ছাড়া</li>
              </ul>
              <button v-if="isCurrent(p) || !canChange" class="btn btn-sm btn-outline-primary w-100" @click="checkout(p)">{{ isCurrent(p) ? "এই প্ল্যানে পেমেন্ট করুন" : "এই প্ল্যানে চালু করুন" }}</button>
              <button v-else class="btn btn-sm btn-primary w-100" :disabled="b.subscription?.next_plan?.id === p.id" @click="changePlan(p)">{{ changeLabel(p) }}</button>
            </div>
          </div>
        </div>
      </div></div>

      <div class="card"><div class="card-body">
        <h6>ইনভয়েস</h6>
        <table class="table table-sm mb-0">
          <thead><tr><th>নম্বর</th><th>প্ল্যান</th><th>টাকা</th><th>অবস্থা</th><th>সময়কাল</th><th>পরিশোধ</th></tr></thead>
          <tbody>
            <tr v-for="i in b.invoices" :key="i.id">
              <td>{{ i.invoice_number }}</td><td>{{ i.plan?.name }}<small v-if="i.kind === 'upgrade'" class="text-muted"> (আপগ্রেড)</small></td><td>৳{{ i.amount }}</td>
              <td><span class="badge" :class="badge(i.status)">{{ label(i.status) }}</span></td>
              <td class="small">{{ date(i.period_start) }} – {{ date(i.period_end) }}</td>
              <td class="small">{{ i.paid_at ? date(i.paid_at) + " · " + (i.transaction_id || "") : (i.submitted_at ? "যাচাই চলছে" : "—") }}</td>
            </tr>
            <tr v-if="!b.invoices.length"><td colspan="6" class="text-muted">এখনো কোনো ইনভয়েস নেই</td></tr>
          </tbody>
        </table>
      </div></div>
    </template>
  </div>
</template>

<script>
import axios from "axios";
import { saas_store } from "./saas_store.js";

const LABELS = { trialing: "ট্রায়াল", active: "চালু", past_due: "বকেয়া", suspended: "বন্ধ", cancelled: "বাতিল", unpaid: "অপরিশোধিত", paid: "পরিশোধিত", void: "বাতিল" };

export default {
  data: () => ({ b: null, cycle: "monthly", redirecting: false, payment: { method: "bkash", transaction_id: "", sender_number: "" } }),
  computed: {
    paymentNotice() {
      const p = this.$route.query.payment;
      return {
        success: { cls: "alert-success", text: "পেমেন্ট সফল হয়েছে, সাবস্ক্রিপশন চালু ✓" },
        pending: { cls: "alert-info", text: "পেমেন্ট যাচাই হচ্ছে। কয়েক মিনিটের মধ্যে চালু হবে।" },
        failed: { cls: "alert-danger", text: "পেমেন্ট হয়নি। আবার চেষ্টা করুন।" },
        cancelled: { cls: "alert-warning", text: "পেমেন্ট বাতিল করা হয়েছে।" },
      }[p] || null;
    },
    open() {
      return this.b?.invoices.find((i) => i.status === "unpaid") || null;
    },
    /** Suspended or cancelled shops first pay to open again. */
    canChange() {
      return ["trialing", "active", "past_due"].includes(this.b.subscription?.status);
    },
    usageRows() {
      const u = this.b.usage, l = this.b.limits || {};
      return [
        { key: "p", label: "প্রোডাক্ট", used: u.products, limit: l.max_products },
        { key: "o", label: "এ মাসের অর্ডার", used: u.orders_this_month, limit: l.max_orders_per_month },
        { key: "s", label: "ইউজার", used: u.staff, limit: l.max_staff },
        { key: "m", label: "স্টোরেজ (MB)", used: u.storage_mb, limit: l.storage_mb },
      ].map((r) => ({ ...r, pct: r.limit ? (r.used * 100) / r.limit : 0 }));
    },
  },
  mounted() {
    this.load();
  },
  methods: {
    label: (s) => LABELS[s] || s,
    badge: (s) => ({ active: "bg-success", paid: "bg-success", trialing: "bg-info", past_due: "bg-warning", unpaid: "bg-warning" }[s] || "bg-secondary"),
    date: (v) => (v ? new Date(v).toLocaleDateString("en-GB") : "—"),
    async load() {
      this.b = (await axios.get("saas/billing")).data.data;
      this.cycle = this.b.subscription?.billing_cycle || "monthly";
      saas_store().load(true);
    },
    async checkout(p) {
      const price = this.cycle === "yearly" ? p.price_yearly : p.price_monthly;
      if (!(await window.s_confirm(`${p.name} (${this.cycle === "yearly" ? "বাৎসরিক" : "মাসিক"}) — ৳${price} এর ইনভয়েস তৈরি হবে।`))) return;
      await axios.post("saas/billing/checkout", { plan: p.slug, billing_cycle: this.cycle });
      await this.load();
      window.s_alert?.("ইনভয়েস তৈরি হয়েছে, এখন পেমেন্টের তথ্য দিন");
    },
    isCurrent(p) {
      return p.id === this.b.subscription?.plan_id;
    },
    isUpgrade(p) {
      return Number(p.price_monthly) > Number(this.b.subscription?.plan?.price_monthly || 0);
    },
    changeLabel(p) {
      if (this.b.subscription?.next_plan?.id === p.id) return "ঠিক করা আছে";
      return this.isUpgrade(p) ? "আপগ্রেড করুন" : "এই প্ল্যানে নামুন";
    },
    async changePlan(p) {
      const trial = this.b.subscription.status === "trialing";
      const what = trial
        ? `ট্রায়াল চলবে, এখনই ${p.name} প্ল্যান চালু হবে।`
        : this.isUpgrade(p)
          ? "বাকি দিনগুলোর জন্য শুধু দামের পার্থক্যের ইনভয়েস হবে। পেমেন্ট হলেই নতুন প্ল্যান চালু।"
          : "মেয়াদ শেষ হলে ছোট প্ল্যান চালু হবে। কোনো ডাটা মুছবে না।";
      if (!(await window.s_confirm(what))) return;
      const { data } = await axios.post("saas/billing/change-plan", { plan: p.slug });
      window.s_alert?.(data.message);
      if (data.data.result === "now") return window.location.reload(); // menus follow the new package
      await this.load();
    },
    async keepPlan() {
      const { data } = await axios.post("saas/billing/keep-plan");
      window.s_alert?.(data.message);
      await this.load();
    },
    async payOnline() {
      this.redirecting = true;
      try {
        const { data } = await axios.post(`saas/billing/invoices/${this.open.invoice_number}/pay-online`);
        window.location.href = data.data.url;
      } catch (e) {
        this.redirecting = false;
      }
    },
    async pay() {
      const { data } = await axios.post(`saas/billing/invoices/${this.open.invoice_number}/pay`, this.payment);
      window.s_alert?.(data.message);
      this.payment.transaction_id = "";
      await this.load();
    },
    async cancel() {
      if (!(await window.s_confirm("মেয়াদ শেষে সাবস্ক্রিপশন বাতিল হবে। নিশ্চিত?"))) return;
      await axios.post("saas/billing/cancel");
      await this.load();
    },
    async resume() {
      await axios.post("saas/billing/resume");
      await this.load();
    },
  },
};
</script>
