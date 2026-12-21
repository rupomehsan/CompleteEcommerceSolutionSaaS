<template>
  <div v-if="!shop" class="card"><div class="card-body"><span class="skeleton"></span></div></div>

  <div v-else class="crud-details">
    <page-header :title="shop.tenant.name" :subtitle="mainAddress">
      <template #actions>
        <router-link class="btn btn-light btn-sm" :to="{ name: 'AllPlatformShop' }"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to list</router-link>
        <a class="btn btn-light btn-sm" :href="shop.shop_url" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i> Website</a>
        <router-link class="btn btn-primary btn-sm" :to="{ name: 'AdminPlatformShop', params: { id } }"><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> Open admin as owner</router-link>
      </template>
    </page-header>

    <div class="row g-3">
      <div class="col-lg-6">
        <div class="card h-100">
          <div class="card-header"><h5 class="card-title mb-0">Shop</h5></div>
          <div class="card-body p-0">
            <table class="details-table">
              <tbody>
                <tr><th>Status</th><td><status-badge :status="shop.tenant.status" /></td></tr>
                <tr><th>Owner</th><td>{{ shop.owner?.name || "—" }}</td></tr>
                <tr><th>E-mail</th><td>{{ shop.tenant.owner_email || shop.owner?.email || "—" }}</td></tr>
                <tr><th>Phone</th><td>{{ shop.tenant.owner_phone || "—" }}</td></tr>
                <tr><th>Created</th><td>{{ date(shop.tenant.created_at) }}</td></tr>
                <tr><th>Products</th><td>{{ shop.usage.products }}</td></tr>
                <tr><th>Orders</th><td>{{ shop.usage.orders_total }} ({{ shop.usage.orders_this_month }} this month)</td></tr>
                <tr><th>Users</th><td>{{ shop.usage.users }}</td></tr>
              </tbody>
            </table>
          </div>
          <div class="card-footer d-flex gap-2">
            <button v-if="shop.tenant.status !== 'suspended'" type="button" class="btn btn-outline-danger btn-sm" @click="act('suspend', {}, 'Suspend this shop? Its website will close.')">Suspend shop</button>
            <button v-else type="button" class="btn btn-primary btn-sm" @click="act('activate', {}, 'Open this shop again?')">Activate shop</button>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card h-100">
          <div class="card-header"><h5 class="card-title mb-0">Plan</h5></div>
          <div class="card-body">
            <p class="mb-1"><b>{{ shop.tenant.plan?.name || "No plan" }}</b> <span class="text-muted">{{ sub?.billing_cycle }}</span></p>
            <p v-if="sub" class="text-muted">Runs until {{ date(sub.current_period_end) }}<template v-if="sub.next_plan">, then {{ sub.next_plan.name }}</template></p>

            <label class="form-label" for="new-plan">Change plan (at once, without an invoice)</label>
            <div class="d-flex gap-2 mb-3">
              <select id="new-plan" v-model="planId" class="form-select"><option v-for="p in plans" :key="p.id" :value="p.id">{{ p.name }}</option></select>
              <button type="button" class="btn btn-light" :disabled="planId === shop.tenant.plan_id" @click="act('plan', { plan_id: planId }, 'Change the plan now? No data is deleted.')">Change</button>
            </div>

            <label class="form-label" for="days">Extra days</label>
            <div class="d-flex gap-2">
              <input id="days" v-model.number="days" type="number" min="1" max="90" class="form-control" style="max-width: 110px" />
              <button v-if="shop.tenant.status === 'trialing'" type="button" class="btn btn-light" @click="act('extend-trial', { days })">Extend trial</button>
              <button v-else type="button" class="btn btn-light" @click="act('activate', { days }, `Give ${days} free days?`)">Give free days</button>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12">
        <div class="card">
          <div class="card-header"><h5 class="card-title mb-0">Domains</h5></div>
          <div class="card-body p-0">
            <div v-for="d in domains" :key="d.id" class="pf-domain">
              <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                  <b>{{ d.domain }}</b>
                  <span v-if="d.is_primary" class="status-badge is-success ms-2">Main address</span>
                  <span v-if="d.system" class="text-muted ms-2">system address</span>
                </div>
                <div class="d-flex gap-2">
                  <button v-if="!d.system" type="button" class="btn btn-light btn-sm" @click="open = open === d.id ? null : d.id">DNS records</button>
                  <button v-if="!d.is_primary" type="button" class="btn btn-light btn-sm" @click="makePrimary(d)">Make main address</button>
                  <button v-if="!d.system" type="button" class="btn btn-outline-danger btn-sm" @click="removeDomain(d)">Remove</button>
                </div>
              </div>
              <dns-records v-if="open === d.id" class="mt-3" :records="d.dns" />
            </div>
          </div>
          <div class="card-footer">
            <form v-if="shop.tenant.plan?.limits?.custom_domain" class="d-flex flex-wrap gap-2" @submit.prevent="addDomain">
              <input v-model="domain" class="form-control" style="max-width: 320px" placeholder="rupomwatch.com" aria-label="Customer's domain" required />
              <button class="btn btn-primary">Add domain</button>
            </form>
            <span v-else class="text-muted">The {{ shop.tenant.plan?.name }} plan has no own domain. Change the plan to add one.</span>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="card h-100">
          <div class="card-header"><h5 class="card-title mb-0">Invoices</h5></div>
          <div class="table-responsive">
            <table class="table mb-0">
              <thead><tr><th>Invoice</th><th>Amount</th><th>Status</th><th>Due</th></tr></thead>
              <tbody>
                <tr v-for="i in shop.invoices" :key="i.id"><td>{{ i.invoice_number }}</td><td>{{ taka(i.amount) }}</td><td><status-badge :status="i.status" /></td><td class="cell-muted">{{ date(i.due_date) }}</td></tr>
                <tr v-if="!shop.invoices.length"><td colspan="4" class="cell-muted">No invoices yet</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="card h-100">
          <div class="card-header"><h5 class="card-title mb-0">Activity</h5></div>
          <div class="table-responsive">
            <table class="table mb-0">
              <tbody>
                <tr v-for="a in shop.audit" :key="a.id"><td>{{ a.action }}</td><td class="cell-muted">{{ a.admin?.name || "System" }}</td><td class="cell-muted">{{ date(a.created_at) }}</td></tr>
                <tr v-if="!shop.audit.length"><td class="cell-muted">Nothing yet</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import api, { date, errorMessage, taka } from "../api.js";
import DnsRecords from "../components/DnsRecords.vue";
import StatusBadge from "../components/StatusBadge.vue";

export default {
  components: { DnsRecords, StatusBadge },
  props: { id: { type: String, required: true } },
  data: () => ({ shop: null, domains: [], plans: [], planId: null, days: 7, domain: "", open: null }),
  computed: {
    sub() {
      return this.shop.tenant.subscription;
    },
    mainAddress() {
      return this.domains.find((d) => d.is_primary)?.domain || this.shop.tenant.slug;
    },
  },
  async created() {
    await this.load();
    this.plans = (await api.get("plans")).data.data;
  },
  methods: {
    date,
    taka,
    async load() {
      const [shop, domains] = await Promise.all([api.get(`tenants/${this.id}`), api.get(`tenants/${this.id}/domains`)]);
      this.domains = domains.data.data;
      this.shop = shop.data.data;
      this.planId = this.shop.tenant.plan_id;
    },
    /** Run a change, show the answer, refresh. Returns the error response if it failed. */
    async run(request) {
      try {
        const { data } = await request();
        window.s_alert(data.message);
        await this.load();
        return null;
      } catch (e) {
        return e;
      }
    },
    async act(action, body, question) {
      if (question && !(await window.s_confirm(question))) return;
      const e = await this.run(() => api.post(`tenants/${this.id}/${action}`, body));
      if (e) window.s_alert(errorMessage(e), "error");
    },
    async addDomain() {
      const e = await this.run(() => api.post(`tenants/${this.id}/domains`, { domain: this.domain }));
      if (e) return window.s_alert(errorMessage(e), "error");
      this.domain = "";
      const added = this.domains.find((d) => !d.system && !d.is_primary);
      this.open = added?.id || null; // the next thing to do is the DNS
    },
    async makePrimary(d) {
      const e = await this.run(() => api.post(`tenants/${this.id}/domains/${d.id}/primary`));
      if (!e) return;
      if (e.response?.data?.data?.code !== "dns_not_ready") return window.s_alert(errorMessage(e), "error");

      const sure = await window.s_confirm(
        `${d.domain} does not point to our server yet. If it is behind Cloudflare that is normal. Make it the main address anyway?`,
        "Yes, it is connected"
      );
      if (!sure) return;
      const failed = await this.run(() => api.post(`tenants/${this.id}/domains/${d.id}/primary`, { force: true }));
      if (failed) window.s_alert(errorMessage(failed), "error");
    },
    async removeDomain(d) {
      if (!(await window.s_confirm(`Remove ${d.domain}? The shop stays open on its system address.`))) return;
      const e = await this.run(() => api.delete(`tenants/${this.id}/domains/${d.id}`));
      if (e) window.s_alert(errorMessage(e), "error");
    },
  },
};
</script>
