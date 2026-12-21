<template>
  <div class="crud-page">
    <page-header title="প্যাকেজ আপগ্রেড" :subtitle="subtitle" />

    <div v-if="failed" class="card">
      <div class="card-body">এই ফিচারটি আপনার শপের প্যাকেজে নেই। আপগ্রেড করতে শপের মালিককে জানান।</div>
    </div>

    <div v-else-if="!plans" class="card">
      <div class="card-body"><span class="skeleton"></span></div>
    </div>

    <div v-else class="row g-3">
      <div v-for="plan in plans" :key="plan.id" class="col-md-6 col-xl-4">
        <div class="card h-100" :class="{ 'border-primary': plan.recommended }">
          <div class="card-body d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <h5 class="mb-0">{{ plan.name }}</h5>
              <span v-if="plan.current" class="status-badge">এখনকার প্যাকেজ</span>
              <span v-else-if="plan.recommended" class="status-badge is-success">{{ feature }} আছে</span>
            </div>
            <p class="text-muted mb-2">{{ INTRO[plan.package] }}</p>
            <div class="fs-4 fw-bold mb-2">৳{{ Number(plan.price_monthly) }}<small class="text-muted fs-6">/মাস</small></div>
            <ul class="ps-3 mb-4">
              <li>প্রোডাক্ট: {{ plan.limits?.max_products ?? "আনলিমিটেড" }}</li>
              <li>মাসিক অর্ডার: {{ plan.limits?.max_orders_per_month ?? "আনলিমিটেড" }}</li>
              <li>ইউজার: {{ plan.limits?.max_staff ?? "আনলিমিটেড" }}</li>
              <li v-if="plan.limits?.custom_domain">নিজের ডোমেইন</li>
              <li v-for="extra in EXTRAS[plan.package]" :key="extra">{{ extra }}</li>
            </ul>
            <router-link
              v-if="!plan.current"
              class="btn mt-auto"
              :class="plan.recommended ? 'btn-primary' : 'btn-light'"
              :to="{ name: 'SaasBilling', query: { plan: plan.slug } }"
            >
              এই প্যাকেজে যান
            </router-link>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";
import { mapState } from "pinia";
import { auth_store, package_allows } from "../../../GlobalStore/auth_store";

const INTRO = {
  basic: "এক প্রোডাক্টের ল্যান্ডিং পেজ",
  medium: "এক পেজে অনেক প্রোডাক্ট, ক্যাটাগরি আর কার্ট",
  pro: "অনেক পেজের পূর্ণ ই-কমার্স ওয়েবসাইট",
};
const EXTRAS = {
  basic: ["ল্যান্ডিং পেজের সব সেকশন"],
  medium: ["ক্যাটাগরি, সাইজ ও কালার"],
  pro: ["ব্লগ", "শপ, প্রোডাক্ট ও চেকআউট পেজ"],
};

/** Opened by a locked menu item or a direct link to a closed module (?permission=blog-view&feature=Blog). */
export default {
  data: () => ({ plans: null, failed: false, INTRO, EXTRAS }),
  computed: {
    ...mapState(auth_store, ["package_info"]),
    feature() {
      return this.$route.query.feature || "এই ফিচার";
    },
    subtitle() {
      return this.$route.query.feature
        ? `“${this.feature}” আপনার ${this.package_info?.label || ""} প্যাকেজে নেই। আপগ্রেড করলে সাথে সাথে চালু হবে, আগের কোনো ডাটা মুছবে না।`
        : "বড় প্যাকেজে গেলে আগের কোনো ডাটা মুছবে না।";
    },
  },
  async created() {
    try {
      const billing = (await axios.get("saas/billing")).data.data;
      const packages = this.package_info?.all || [];
      const rank = (key) => packages.findIndex((p) => p.key === key);
      const current = rank(this.package_info?.key);
      const permission = this.$route.query.permission;
      const opens = (key) => {
        const pkg = packages.find((p) => p.key === key);
        return Boolean(permission && pkg && package_allows({ ...this.package_info, ...pkg }, permission));
      };
      const list = billing.plans.filter((p) => rank(p.package) >= current);
      const first = list.find((p) => rank(p.package) > current && opens(p.package));
      this.plans = list.map((p) => ({ ...p, current: p.id === billing.subscription?.plan_id, recommended: p === first }));
    } catch (e) {
      this.failed = true; // only the shop owner may see billing
    }
  },
};
</script>
