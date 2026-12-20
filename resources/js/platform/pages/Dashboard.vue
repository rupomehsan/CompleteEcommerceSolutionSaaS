<template>
  <div>
    <h1>ড্যাশবোর্ড</h1>
    <div v-if="!m" class="pf-muted">লোড হচ্ছে…</div>
    <template v-else>
      <div class="pf-grid" style="margin-bottom:16px">
        <div class="pf-stat"><b>{{ taka(m.mrr) }}</b><span>MRR (মাসিক নিয়মিত আয়)</span></div>
        <div class="pf-stat"><b>{{ taka(m.revenue_this_month) }}</b><span>এ মাসে আদায়</span></div>
        <div class="pf-stat"><b>{{ m.shops.total }}</b><span>মোট শপ</span></div>
        <div class="pf-stat"><b>{{ m.signups_30d }}</b><span>নতুন সাইনআপ (৩০ দিন)</span></div>
        <div class="pf-stat"><b>{{ m.trial_conversion ?? "—" }}{{ m.trial_conversion !== null ? "%" : "" }}</b><span>ট্রায়াল → পেইড</span></div>
        <div class="pf-stat"><b>{{ m.churn_30d ?? "—" }}{{ m.churn_30d !== null ? "%" : "" }}</b><span>Churn (৩০ দিন)</span></div>
        <div class="pf-stat"><b>{{ m.orders_30d }}</b><span>সব শপের অর্ডার (৩০ দিন)</span></div>
        <router-link to="/invoices?needs_review=1" class="pf-stat" style="text-decoration:none;color:inherit">
          <b :style="{ color: m.payments_to_review ? 'var(--amber)' : '' }">{{ m.payments_to_review }}</b><span>যাচাই বাকি পেমেন্ট</span>
        </router-link>
      </div>

      <div class="pf-card">
        <h3 style="margin:0 0 10px">শপের অবস্থা</h3>
        <div class="pf-row">
          <span v-for="(n, s) in statusOnly" :key="s" class="pf-badge" :class="s">{{ STATUS_LABELS[s] || s }}: {{ n }}</span>
        </div>
      </div>

      <div class="pf-card">
        <h3 style="margin:0 0 10px">গত ১২ মাস</h3>
        <canvas ref="chart" height="90"></canvas>
      </div>
    </template>
  </div>
</template>

<script>
import { Chart, registerables } from "chart.js";
import api, { taka, STATUS_LABELS } from "../api.js";

Chart.register(...registerables);

export default {
  data: () => ({ m: null, chart: null, STATUS_LABELS }),
  computed: {
    statusOnly() {
      const { total, ...rest } = this.m.shops;
      return rest;
    },
  },
  async mounted() {
    const { data } = await api.get("metrics");
    this.m = data.data;
    await this.$nextTick();
    this.chart = new Chart(this.$refs.chart, {
      type: "bar",
      data: {
        labels: this.m.chart.map((r) => r.month),
        datasets: [
          { type: "bar", label: "আয় (৳)", data: this.m.chart.map((r) => r.revenue), backgroundColor: "#99f6e4", yAxisID: "y" },
          { type: "line", label: "সাইনআপ", data: this.m.chart.map((r) => r.signups), borderColor: "#1d4ed8", yAxisID: "y1" },
        ],
      },
      options: { scales: { y: { beginAtZero: true }, y1: { beginAtZero: true, position: "right", grid: { drawOnChartArea: false } } } },
    });
  },
  beforeUnmount() {
    this.chart?.destroy();
  },
  methods: { taka },
};
</script>
