<template>
  <div class="mk-page">
    <page-header title="Marketing" subtitle="Pixels, ad tracking, chat buttons, campaign report and product feed. Same tools in every package." icon="fa-solid fa-bullhorn" />

    <ul class="nav nav-tabs mb-3">
      <li v-for="t in tabs" :key="t.key" class="nav-item">
        <a href="#" class="nav-link" :class="{ active: tab === t.key }" @click.prevent="open(t.key)">
          <i :class="t.icon" aria-hidden="true"></i> {{ t.label }}
        </a>
      </li>
    </ul>

    <!-- Pixels -->
    <div v-show="tab === 'pixels'" class="card">
      <div class="card-body">
        <div class="alert alert-light border small">
          Paste only the ID of each tool. Leave a field empty to switch that tool off. Purchase events are sent to every pixel with the order number, so nothing is counted twice.
        </div>
        <div class="row g-3">
          <div v-for="f in pixelFields" :key="f.key" class="col-md-6">
            <label class="form-label fw-semibold">{{ f.label }}</label>
            <input v-model.trim="s[f.key]" class="form-control" :placeholder="f.ph" />
            <div class="form-text">{{ f.help }}</div>
          </div>
        </div>

        <h6 class="mt-4"><i class="fa-brands fa-facebook"></i> Facebook Conversions API (server side)</h6>
        <p class="small text-muted mb-2">Works even when ad-blockers or iOS block the browser pixel. Needs the Facebook Pixel ID above plus an access token from Events Manager → Settings → Conversions API.</p>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label fw-semibold">Access token <span v-if="secretsSet.fb_capi_token" class="badge bg-success">saved</span></label>
            <input v-model="sec.fb_capi_token" type="password" autocomplete="new-password" class="form-control" :placeholder="secretsSet.fb_capi_token ? 'Saved. Type only to replace it' : 'EAAB…'" />
            <button v-if="secretsSet.fb_capi_token" type="button" class="btn btn-link btn-sm px-0 text-danger" @click="sec.fb_capi_token = '__clear__'">Remove saved token</button>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold">Test event code (optional)</label>
            <input v-model.trim="sec.fb_test_event_code" class="form-control" placeholder="TEST12345" />
            <div class="form-text">Only while testing in Events Manager. Clear it when you go live.</div>
          </div>
        </div>

        <h6 class="mt-4">Custom code</h6>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">Inside &lt;head&gt;</label><textarea v-model="s.head_script" class="form-control font-monospace" rows="4" placeholder="Other tracking scripts"></textarea></div>
          <div class="col-md-6"><label class="form-label">At end of &lt;body&gt;</label><textarea v-model="s.body_script" class="form-control font-monospace" rows="4"></textarea></div>
        </div>

        <h6 class="mt-4">Checklist</h6>
        <ul class="list-unstyled mb-0">
          <li v-for="c in checklist" :key="c.t"><i :class="c.ok ? 'fa-solid fa-circle-check text-success' : 'fa-regular fa-circle text-muted'"></i> {{ c.t }}</li>
        </ul>
      </div>
    </div>

    <!-- Chat -->
    <div v-show="tab === 'chat'" class="card">
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label fw-semibold">WhatsApp number</label><input v-model.trim="s.whatsapp_number" class="form-control" placeholder="8801XXXXXXXXX (with country code)" /></div>
          <div class="col-md-6"><label class="form-label fw-semibold">WhatsApp first message</label><input v-model="s.whatsapp_message" class="form-control" placeholder="আমি এই পণ্য সম্পর্কে জানতে চাই" /></div>
          <div class="col-md-6"><label class="form-label fw-semibold">Facebook page username</label><input v-model.trim="s.messenger_page" class="form-control" placeholder="yourpage  (m.me/yourpage)" /></div>
          <div class="col-md-6"><label class="form-label fw-semibold">Call button number</label><input v-model.trim="s.call_number" class="form-control" placeholder="01XXXXXXXXX" /></div>
          <div class="col-md-6"><label class="form-label fw-semibold">Share image (og:image) URL</label><input v-model.trim="s.og_image" class="form-control" placeholder="https://…/banner.jpg  (1200×630)" /><div class="form-text">Picture shown when your link is shared on Facebook or WhatsApp.</div></div>
          <div class="col-md-6 d-flex flex-column justify-content-end">
            <div class="form-check form-switch"><input id="cb" v-model="s.chat_buttons" class="form-check-input" type="checkbox" /><label for="cb" class="form-check-label">Show floating chat / call buttons</label></div>
            <div class="form-check form-switch"><input id="cl" v-model="s.capture_leads" class="form-check-input" type="checkbox" /><label for="cl" class="form-check-label">Save the phone number when a visitor types it but does not order (leads)</label></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Report -->
    <div v-show="tab === 'report'" class="card">
      <div class="card-body">
        <div class="d-flex flex-wrap gap-2 align-items-end mb-3">
          <div><label class="form-label small mb-0">From</label><input v-model="rep.from" type="date" class="form-control form-control-sm" /></div>
          <div><label class="form-label small mb-0">To</label><input v-model="rep.to" type="date" class="form-control form-control-sm" /></div>
          <div><label class="form-label small mb-0">Group by</label>
            <select v-model="rep.by" class="form-select form-select-sm"><option value="source">Source</option><option value="campaign">Campaign</option></select></div>
          <button class="btn btn-sm btn-primary" @click="loadReport">Show</button>
        </div>
        <div v-if="report" class="row g-2 mb-3">
          <div class="col-4"><div class="border rounded p-2"><div class="small text-muted">Orders</div><strong>{{ report.total_orders }}</strong></div></div>
          <div class="col-4"><div class="border rounded p-2"><div class="small text-muted">Revenue</div><strong>৳{{ Number(report.total_revenue).toLocaleString() }}</strong></div></div>
          <div class="col-4"><div class="border rounded p-2"><div class="small text-muted">Leads</div><strong>{{ report.leads }}</strong></div></div>
        </div>
        <table v-if="report" class="table table-sm align-middle">
          <thead><tr><th>{{ rep.by === 'campaign' ? 'Campaign' : 'Source' }}</th><th class="text-end">Orders</th><th class="text-end">Revenue</th><th style="width:35%"></th></tr></thead>
          <tbody>
            <tr v-for="r in report.rows" :key="r.name">
              <td>{{ r.name }}</td><td class="text-end">{{ r.orders }}</td><td class="text-end">৳{{ Number(r.revenue).toLocaleString() }}</td>
              <td><div class="progress" style="height:8px"><div class="progress-bar" :style="{ width: (report.total_orders ? r.orders / report.total_orders * 100 : 0) + '%' }"></div></div></td>
            </tr>
            <tr v-if="!report.rows.length"><td colspan="4" class="text-muted text-center py-3">No orders in this period.</td></tr>
          </tbody>
        </table>
        <p class="small text-muted mb-0">Tip: add <code>?utm_source=facebook&amp;utm_campaign=eid-offer</code> to your ad link. Links with fbclid / gclid are detected automatically.</p>
      </div>
    </div>

    <!-- Leads -->
    <div v-show="tab === 'leads'" class="card">
      <div class="card-body">
        <table class="table table-sm align-middle">
          <thead><tr><th>Phone</th><th>Name</th><th>Source</th><th>Status</th><th>Date</th><th></th></tr></thead>
          <tbody>
            <tr v-for="l in leads" :key="l.id">
              <td><a :href="'tel:' + l.phone">{{ l.phone }}</a></td><td>{{ l.name || '—' }}</td>
              <td>{{ l.attribution?.utm_source || 'direct' }}</td>
              <td><span class="badge" :class="l.status === 'converted' ? 'bg-success' : 'bg-warning text-dark'">{{ l.status }}</span></td>
              <td class="small">{{ new Date(l.created_at).toLocaleString() }}</td>
              <td class="text-end"><button class="btn btn-sm btn-outline-danger" @click="removeLead(l)"><i class="fa-regular fa-trash-can"></i></button></td>
            </tr>
            <tr v-if="!leads.length"><td colspan="6" class="text-muted text-center py-3">No leads yet. They appear when a visitor types a phone number but does not finish the order.</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Feed -->
    <div v-show="tab === 'feed'" class="card">
      <div class="card-body">
        <p>Use these links in Facebook Commerce Manager, Google Merchant Center or TikTok Catalog (scheduled fetch). They always show your active products.</p>
        <div v-for="f in feeds" :key="f.url" class="input-group mb-2">
          <span class="input-group-text">{{ f.label }}</span>
          <input class="form-control" readonly :value="f.url" @focus="$event.target.select()" />
          <button class="btn btn-outline-secondary" type="button" @click="copy(f.url)">Copy</button>
        </div>
      </div>
    </div>

    <div v-if="tab === 'pixels' || tab === 'chat'" class="mt-3">
      <button class="btn btn-primary" :disabled="saving" @click="save"><i class="fa-regular fa-floppy-disk"></i> {{ saving ? "Saving…" : "Save changes" }}</button>
    </div>
  </div>
</template>

<script>
export default {
  name: "MarketingPage",
  data() {
    const today = new Date().toISOString().slice(0, 10);
    const from = new Date(Date.now() - 29 * 864e5).toISOString().slice(0, 10);
    return {
      tab: "pixels", saving: false, s: { chat_buttons: true, capture_leads: true }, sec: {}, secretsSet: {},
      rep: { from, to: today, by: "source" }, report: null, leads: [],
      tabs: [
        { key: "pixels", label: "Pixels & tracking", icon: "fa-solid fa-crosshairs" },
        { key: "chat", label: "Chat & share", icon: "fa-brands fa-whatsapp" },
        { key: "report", label: "Campaign report", icon: "fa-solid fa-chart-column" },
        { key: "leads", label: "Leads", icon: "fa-solid fa-user-clock" },
        { key: "feed", label: "Product feed", icon: "fa-solid fa-rss" },
      ],
      pixelFields: [
        { key: "facebook_pixel_id", label: "Facebook (Meta) Pixel ID", ph: "123456789012345", help: "Events Manager → Data sources." },
        { key: "fb_domain_verification", label: "Facebook domain verification code", ph: "abc123…", help: "Only the content value of the meta tag." },
        { key: "tiktok_pixel_id", label: "TikTok Pixel ID", ph: "C1ABCDEF…", help: "TikTok Ads → Events." },
        { key: "google_analytics_id", label: "Google Analytics 4 ID", ph: "G-XXXXXXXXXX", help: "Starts with G-." },
        { key: "gtm_id", label: "Google Tag Manager ID", ph: "GTM-XXXXXXX", help: "Use this when you manage tags in GTM." },
        { key: "google_ads_id", label: "Google Ads conversion ID", ph: "AW-123456789", help: "Starts with AW-." },
        { key: "google_ads_label", label: "Google Ads conversion label", ph: "AbC-D_efG-h12", help: "Purchase conversion label." },
        { key: "pinterest_tag_id", label: "Pinterest Tag ID", ph: "2612345678901", help: "Optional." },
        { key: "snapchat_pixel_id", label: "Snapchat Pixel ID", ph: "xxxxxxxx-xxxx-…", help: "Optional." },
      ],
    };
  },
  computed: {
    checklist() {
      const s = this.s;
      return [
        { t: "Facebook Pixel ID added", ok: !!s.facebook_pixel_id },
        { t: "Conversions API token saved (better tracking on iPhone)", ok: !!this.secretsSet.fb_capi_token || !!this.sec.fb_capi_token },
        { t: "Domain verified for Facebook", ok: !!s.fb_domain_verification },
        { t: "Google Analytics or Tag Manager added", ok: !!(s.google_analytics_id || s.gtm_id) },
        { t: "WhatsApp or call button set", ok: !!(s.whatsapp_number || s.call_number || s.messenger_page) },
      ];
    },
    feeds() {
      const o = location.origin;
      return [
        { label: "XML", url: o + "/api/v1/public/catalog-feed" },
        { label: "CSV", url: o + "/api/v1/public/catalog-feed?format=csv" },
      ];
    },
  },
  async mounted() {
    try {
      const { data } = await axios.get("marketing/settings");
      this.s = { chat_buttons: true, capture_leads: true, ...data.data.settings };
      ["chat_buttons", "capture_leads"].forEach((k) => (this.s[k] = !(this.s[k] === false || this.s[k] === "0")));
      this.secretsSet = data.data.secrets_set || {};
    } catch { window.s_alert?.("Could not load marketing settings", "error"); }
  },
  methods: {
    open(t) {
      this.tab = t;
      if (t === "report" && !this.report) this.loadReport();
      if (t === "leads") this.loadLeads();
    },
    async save() {
      this.saving = true;
      try {
        const { data } = await axios.post("marketing/settings", { settings: this.s, secrets: this.sec });
        this.secretsSet = data.data.secrets_set || {};
        this.sec = {};
        window.s_alert?.("Marketing settings saved");
      } catch (e) {
        window.s_alert?.(e.response?.data?.message || "Could not save", "error");
      } finally { this.saving = false; }
    },
    async loadReport() {
      const { data } = await axios.get("marketing/report", { params: this.rep });
      this.report = data.data;
    },
    async loadLeads() {
      const { data } = await axios.get("marketing/leads", { params: { limit: 50 } });
      this.leads = data.data.data || [];
    },
    async removeLead(l) {
      await axios.post(`marketing/leads/${l.id}/delete`);
      this.leads = this.leads.filter((x) => x.id !== l.id);
    },
    copy(t) { navigator.clipboard?.writeText(t); window.s_alert?.("Link copied"); },
  },
};
</script>
