<template>
  <Head title="শপ খুলুন" />
  <div class="su-wrap">
    <div class="su-card">
      <div class="su-head">
        <h1>৫ মিনিটে নিজের অনলাইন শপ খুলুন</h1>
        <p>ফ্রি ট্রায়াল দিয়ে শুরু করুন। শুরুতে কোনো পেমেন্ট লাগবে না।</p>
        <ol class="su-steps">
          <li :class="{ on: step >= 1 }">প্ল্যান</li>
          <li :class="{ on: step >= 2 }">শপের তথ্য</li>
          <li :class="{ on: step >= 3 }">ভেরিফাই</li>
        </ol>
      </div>

      <div v-if="error" class="su-alert err">{{ error }}</div>

      <!-- Step 1: plan -->
      <section v-if="step === 1">
        <div class="su-toggle">
          <button :class="{ on: form.billing_cycle === 'monthly' }" @click="form.billing_cycle = 'monthly'">মাসিক</button>
          <button :class="{ on: form.billing_cycle === 'yearly' }" @click="form.billing_cycle = 'yearly'">বাৎসরিক (২ মাস ফ্রি)</button>
        </div>
        <div class="su-plans">
          <button v-for="p in plans" :key="p.slug" class="su-plan" :class="{ on: form.plan === p.slug }" @click="form.plan = p.slug">
            <img v-if="p.package" :src="`/saas/package-${p.package}.svg`" alt="" width="240" height="150" />
            <b>{{ p.name }}</b>
            <span>{{ about[p.package] }}</span>
            <span class="su-price">৳{{ form.billing_cycle === "yearly" ? p.price_yearly : p.price_monthly }}<small>/{{ form.billing_cycle === "yearly" ? "বছর" : "মাস" }}</small></span>
            <small>{{ p.trial_days }} দিন ফ্রি ট্রায়াল</small>
            <ul>
              <li>প্রোডাক্ট: {{ p.limits?.max_products ?? "আনলিমিটেড" }}</li>
              <li>মাসিক অর্ডার: {{ p.limits?.max_orders_per_month ?? "আনলিমিটেড" }}</li>
              <li v-if="p.limits?.custom_domain">নিজের ডোমেইন</li>
            </ul>
          </button>
        </div>
        <button class="su-btn" :disabled="!form.plan" @click="step = 2">পরের ধাপ →</button>
      </section>

      <!-- Step 2: shop + owner -->
      <form v-else-if="step === 2" @submit.prevent="toVerify">
        <label>শপের নাম</label>
        <input v-model="form.shop_name" required maxlength="150" @input="autoSlug" />
        <label>শপের ঠিকানা</label>
        <div class="su-slug">
          <input v-model="form.slug" required maxlength="40" @input="slugTouched = true; checkSlug()" />
          <span>.{{ baseDomain }}</span>
        </div>
        <small :class="slugOk ? 'ok' : 'bad'" v-if="slugMsg">{{ slugMsg }}</small>
        <div class="su-row">
          <div><label>আপনার নাম</label><input v-model="form.owner_name" required maxlength="30" /></div>
          <div><label>মোবাইল</label><input v-model="form.phone" required maxlength="20" /></div>
        </div>
        <label>ইমেইল</label>
        <input v-model="form.email" type="email" required maxlength="150" />
        <div class="su-row">
          <div><label>পাসওয়ার্ড</label><input v-model="form.password" type="password" required minlength="8" autocomplete="new-password" /></div>
          <div><label>আবার পাসওয়ার্ড</label><input v-model="form.password_confirmation" type="password" required minlength="8" autocomplete="new-password" /></div>
        </div>
        <label class="su-terms"><input v-model="form.accept_terms" type="checkbox" required />
          <span>আমি <a href="/terms" target="_blank">শর্তাবলি</a>, <a href="/privacy" target="_blank">গোপনীয়তা নীতি</a> ও <a href="/refund" target="_blank">রিফান্ড নীতি</a> মেনে নিচ্ছি</span></label>
        <div class="su-actions">
          <button type="button" class="su-btn ghost" @click="step = 1">← আগে</button>
          <button class="su-btn" :disabled="busy || !slugOk">{{ busy ? "অপেক্ষা করুন…" : "ইমেইলে কোড পাঠান →" }}</button>
        </div>
      </form>

      <!-- Step 3: OTP -->
      <form v-else @submit.prevent="register">
        <p><b>{{ form.email }}</b> ঠিকানায় ৬ অঙ্কের একটি কোড পাঠানো হয়েছে।</p>
        <p v-if="devOtp" class="su-alert">লোকাল ডেভেলপমেন্ট: কোড হলো <b>{{ devOtp }}</b></p>
        <label>কোড</label>
        <input v-model="form.otp" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required class="su-otp" />
        <div class="su-actions">
          <button type="button" class="su-btn ghost" :disabled="busy" @click="sendOtp">আবার পাঠান</button>
          <button class="su-btn" :disabled="busy">{{ busy ? "শপ তৈরি হচ্ছে…" : "শপ তৈরি করুন 🚀" }}</button>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
export default {
  props: { plans: { type: Array, default: () => [] }, baseDomain: { type: String, default: "" } },
  data() {
    return {
      about: { basic: "এক প্রোডাক্টের ল্যান্ডিং পেজ", medium: "এক পেজে অনেক প্রোডাক্ট", pro: "অনেক পেজের পূর্ণ ওয়েবসাইট" },
      step: 1, busy: false, error: "", devOtp: "", slugMsg: "", slugOk: false, slugTouched: false, slugTimer: null,
      form: {
        // ?plan=medium from the marketing page pre-selects that plan
        plan: this.plans.some((p) => p.slug === new URLSearchParams(location.search).get("plan"))
          ? new URLSearchParams(location.search).get("plan")
          : (this.plans[1]?.slug || this.plans[0]?.slug || ""),
        billing_cycle: "monthly",
        shop_name: "", slug: "", owner_name: "", phone: "", email: "", password: "", password_confirmation: "", otp: "", accept_terms: false,
      },
    };
  },
  methods: {
    async api(path, body) {
      const res = await fetch("/api/saas/" + path, {
        method: body ? "POST" : "GET",
        headers: { Accept: "application/json", "Content-Type": "application/json" },
        body: body ? JSON.stringify(body) : undefined,
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok) {
        const first = data.errors ? Object.values(data.errors).flat()[0] : null;
        throw new Error(first || data.message || "কিছু একটা সমস্যা হয়েছে");
      }
      return data;
    },
    autoSlug() {
      if (this.slugTouched) return;
      this.form.slug = this.form.shop_name.toLowerCase().normalize("NFKD").replace(/[^a-z0-9]+/g, "-").replace(/^-+|-+$/g, "").slice(0, 40);
      this.checkSlug();
    },
    checkSlug() {
      clearTimeout(this.slugTimer);
      this.slugOk = false;
      if (!this.form.slug) { this.slugMsg = ""; return; }
      this.slugTimer = setTimeout(async () => {
        try {
          const { data } = await this.api("check-slug?slug=" + encodeURIComponent(this.form.slug));
          this.slugOk = data.available;
          this.slugMsg = data.available ? `✓ ${data.url}` : data.message;
        } catch (e) {
          this.slugMsg = e.message;
        }
      }, 350);
    },
    async sendOtp() {
      this.busy = true; this.error = "";
      try {
        const res = await this.api("signup/send-otp", { email: this.form.email });
        this.devOtp = res.data?.otp || "";
        return true;
      } catch (e) {
        this.error = e.message;
        return false;
      } finally {
        this.busy = false;
      }
    },
    async toVerify() {
      if (this.form.password !== this.form.password_confirmation) { this.error = "দুটি পাসওয়ার্ড মেলেনি।"; return; }
      if (await this.sendOtp()) this.step = 3;
    },
    async register() {
      this.busy = true; this.error = "";
      try {
        const res = await this.api("signup", this.form);
        window.location.href = res.data.redirect;               // one-time login into the new shop
      } catch (e) {
        this.error = e.message;
        this.busy = false;
      }
    },
  },
};
</script>

<style scoped>
.su-wrap{min-height:100vh;background:linear-gradient(135deg,#0f766e,#1e3a8a);display:grid;place-items:center;padding:24px;font-family:"Hind Siliguri","Noto Sans Bengali","Nirmala UI",system-ui,sans-serif}
.su-card{background:#fff;border-radius:20px;max-width:760px;width:100%;padding:30px;box-shadow:0 20px 60px rgba(0,0,0,.25);color:#0f172a}
.su-head h1{font-size:26px;margin:0 0 6px}.su-head p{color:#64748b;margin:0 0 14px}
.su-steps{display:flex;gap:8px;list-style:none;padding:0;margin:0 0 18px}
.su-steps li{flex:1;text-align:center;padding:6px;border-radius:8px;background:#f1f5f9;color:#64748b;font-size:14px}
.su-steps li.on{background:#e6fffa;color:#0f766e;font-weight:600}
.su-toggle{display:flex;gap:6px;margin-bottom:12px}
.su-toggle button,.su-plan{font-family:inherit;cursor:pointer}
.su-toggle button{border:1px solid #cbd5e1;background:#fff;border-radius:99px;padding:5px 14px}
.su-toggle button.on{background:#0f766e;color:#fff;border-color:#0f766e}
.su-plans{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;margin-bottom:16px}
.su-plan{text-align:left;border:2px solid #e2e8f0;background:#fff;border-radius:14px;padding:14px;display:flex;flex-direction:column;gap:4px}
.su-plan img{width:100%;height:auto;border-radius:8px;margin-bottom:4px}
.su-plan.on{border-color:#0f766e;background:#f0fdfa}
.su-price{font-size:24px;font-weight:700;color:#0f766e}.su-price small{font-size:13px;color:#64748b}
.su-plan ul{padding-left:18px;margin:6px 0 0;color:#475569;font-size:13.5px}
label{display:block;font-size:14px;color:#475569;margin:10px 0 4px}
input{width:100%;border:1px solid #cbd5e1;border-radius:10px;padding:10px 12px;font-size:15px;font-family:inherit;box-sizing:border-box}
.su-slug{display:flex;align-items:center;border:1px solid #cbd5e1;border-radius:10px;overflow:hidden}
.su-slug input{border:0;border-radius:0}.su-slug span{padding:0 12px;color:#64748b;background:#f8fafc;align-self:stretch;display:flex;align-items:center}
small.ok{color:#15803d}small.bad{color:#b91c1c}
.su-row{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.su-actions{display:flex;justify-content:space-between;margin-top:18px;gap:10px}
.su-btn{background:#0f766e;color:#fff;border:0;border-radius:10px;padding:11px 20px;font-size:15px;font-family:inherit;cursor:pointer}
.su-btn:disabled{opacity:.5;cursor:not-allowed}.su-btn.ghost{background:#fff;color:#0f766e;border:1px solid #0f766e}
.su-alert{background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;padding:10px 12px;margin:10px 0}
.su-alert.err{background:#fef2f2;border-color:#fecaca;color:#991b1b}
.su-terms{display:flex;gap:8px;align-items:flex-start;margin-top:14px;font-size:14px}.su-terms input{width:auto;margin-top:5px}
.su-otp{font-size:24px;letter-spacing:8px;text-align:center;max-width:220px}
@media (max-width:600px){.su-row{grid-template-columns:1fr}.su-card{padding:20px}}
</style>
