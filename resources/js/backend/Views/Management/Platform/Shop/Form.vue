<template>
  <div v-if="done" class="crud-page">
    <page-header title="Shop is ready" :subtitle="`Send these details to the owner of ${done.name}.`" />
    <div class="card">
      <div class="card-body">
        <table class="details-table">
          <tbody>
            <tr><th>Website</th><td><a :href="done.shop_url" target="_blank" rel="noopener">{{ done.shop_url }}</a></td></tr>
            <tr><th>Admin login</th><td><a :href="done.admin_url" target="_blank" rel="noopener">{{ done.admin_url }}</a></td></tr>
            <tr><th>E-mail</th><td>{{ done.email }}</td></tr>
            <tr><th>Password</th><td>the one you just typed</td></tr>
          </tbody>
        </table>
      </div>
    </div>
    <div v-if="done.domain && !done.domain.is_primary" class="card mt-3">
      <div class="card-header"><h5 class="card-title mb-0">Connect {{ done.domain.domain }}</h5></div>
      <div class="card-body">
        <p>The shop already works on the address above. To use the customer's own domain, add one of these DNS records where the domain was bought, then set it as the main address on the shop's page.</p>
        <dns-records :records="done.domain.dns" />
      </div>
    </div>
    <div class="d-flex gap-2 mt-3">
      <router-link class="btn btn-primary" :to="{ name: 'DetailsPlatformShop', params: { id: done.id } }">Open shop page</router-link>
      <button type="button" class="btn btn-light" @click="again">Add another shop</button>
    </div>
  </div>

  <form v-else class="crud-form" @submit.prevent="submit">
    <page-header title="Add shop" subtitle="Open a shop for a customer. It starts with the sample content of its package.">
      <template #actions>
        <router-link class="btn btn-light btn-sm" :to="{ name: 'AllPlatformShop' }"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to list</router-link>
      </template>
    </page-header>

    <div class="card">
      <div class="card-header"><h5 class="card-title mb-0">Shop and address</h5></div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label" for="shop_name">Shop name</label>
            <input id="shop_name" v-model="form.shop_name" class="form-control" required maxlength="150" @input="suggestSlug" />
            <field-error :errors="errors.shop_name" />
          </div>
          <div class="col-md-6">
            <label class="form-label" for="slug">System address</label>
            <div class="input-group">
              <input id="slug" v-model="form.slug" class="form-control" required maxlength="40" @input="slugTouched = true" />
              <span class="input-group-text">.{{ base }}</span>
            </div>
            <field-error :errors="errors.slug" />
            <small v-if="!errors.slug" class="text-muted">Always works, also when the customer has their own domain.</small>
          </div>

          <div class="col-12">
            <span class="form-label d-block">Does the customer have their own domain?</span>
            <div class="segmented" role="radiogroup" aria-label="Own domain">
              <button type="button" role="radio" class="segmented-item" :class="{ 'is-active': !own }" :aria-checked="!own" @click="own = false">No, use the system address</button>
              <button type="button" role="radio" class="segmented-item" :class="{ 'is-active': own }" :aria-checked="own" @click="own = true">Yes, own domain</button>
            </div>
          </div>
          <div v-if="own" class="col-md-6">
            <label class="form-label" for="domain">Customer's domain</label>
            <input id="domain" v-model="form.domain" class="form-control" placeholder="rupomwatch.com" required />
            <field-error :errors="errors.domain" />
            <small v-if="!errors.domain" class="text-muted">Needs a plan with “own domain”. You get the DNS records after saving.</small>
          </div>
        </div>
      </div>
    </div>

    <div class="card mt-3">
      <div class="card-header"><h5 class="card-title mb-0">Plan</h5></div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label" for="plan">Plan</label>
            <select id="plan" v-model="form.plan" class="form-select" required>
              <option v-for="plan in plans" :key="plan.slug" :value="plan.slug" :disabled="own && !plan.limits?.custom_domain">
                {{ plan.name }} ({{ taka(form.billing_cycle === "yearly" ? plan.price_yearly : plan.price_monthly) }}){{ own && !plan.limits?.custom_domain ? ", no own domain" : "" }}
              </option>
            </select>
            <field-error :errors="errors.plan" />
          </div>
          <div class="col-md-4">
            <label class="form-label" for="cycle">Billing</label>
            <select id="cycle" v-model="form.billing_cycle" class="form-select">
              <option value="monthly">Monthly</option>
              <option value="yearly">Yearly</option>
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label" for="start">Start with</label>
            <select id="start" v-model="form.paid" class="form-select">
              <option :value="false">Free trial ({{ chosen?.trial_days ?? 14 }} days)</option>
              <option :value="true">Paid already ({{ form.billing_cycle === "yearly" ? "1 year" : "1 month" }})</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <div class="card mt-3">
      <div class="card-header"><h5 class="card-title mb-0">Owner's login</h5></div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label" for="owner_name">Name</label>
            <input id="owner_name" v-model="form.owner_name" class="form-control" required maxlength="30" />
            <field-error :errors="errors.owner_name" />
          </div>
          <div class="col-md-6">
            <label class="form-label" for="phone">Phone</label>
            <input id="phone" v-model="form.phone" class="form-control" required maxlength="20" />
            <field-error :errors="errors.phone" />
          </div>
          <div class="col-md-6">
            <label class="form-label" for="email">E-mail</label>
            <input id="email" v-model="form.email" type="email" class="form-control" required maxlength="50" autocomplete="off" />
            <field-error :errors="errors.email" />
          </div>
          <div class="col-md-6">
            <label class="form-label" for="password">Password</label>
            <div class="input-group">
              <input id="password" v-model="form.password" class="form-control" required minlength="8" maxlength="100" autocomplete="off" />
              <button type="button" class="btn btn-light" @click="form.password = random()">Generate</button>
            </div>
            <field-error :errors="errors.password" />
          </div>
        </div>
      </div>
      <div class="card-footer form-actions">
        <router-link class="btn btn-light" :to="{ name: 'AllPlatformShop' }">Cancel</router-link>
        <button type="submit" class="btn btn-primary" :disabled="saving">
          <span v-if="saving" class="spinner-border spinner-border-sm" aria-hidden="true"></span>
          <i v-else class="fa-solid fa-check" aria-hidden="true"></i> {{ saving ? "Creating the shop…" : "Create shop" }}
        </button>
      </div>
    </div>
  </form>
</template>

<script>
import api, { errorMessage, taka } from "../api.js";
import DnsRecords from "../components/DnsRecords.vue";
import FieldError from "../components/FieldError.vue";

const empty = () => ({ shop_name: "", slug: "", domain: "", plan: "", billing_cycle: "monthly", paid: false, owner_name: "", phone: "", email: "", password: "" });

export default {
  components: { DnsRecords, FieldError },
  data: () => ({ form: empty(), own: false, slugTouched: false, plans: [], errors: {}, saving: false, done: null, base: "" }),
  computed: {
    chosen() {
      return this.plans.find((plan) => plan.slug === this.form.plan);
    },
  },
  watch: {
    // The chosen plan may not allow an own domain
    own(own) {
      if (own && !this.chosen?.limits?.custom_domain) this.form.plan = this.plans.find((plan) => plan.limits?.custom_domain)?.slug || "";
    },
  },
  async created() {
    this.base = document.querySelector('meta[name="base-domain"]')?.content || window.location.hostname;
    this.plans = (await api.get("plans", { params: { status: "active" } })).data.data;
    this.form.plan = this.plans[0]?.slug || "";
  },
  methods: {
    taka,
    suggestSlug() {
      if (this.slugTouched) return;
      this.form.slug = this.form.shop_name.toLowerCase().normalize("NFKD").replace(/[^a-z0-9]+/g, "-").replace(/^-+|-+$/g, "").slice(0, 40);
    },
    random() {
      // No look-alikes (0/O, 1/l): this gets read out over the phone
      const letters = "abcdefghjkmnpqrstuvwxyzABCDEFGHJKMNPQRSTUVWXYZ23456789";
      return [...crypto.getRandomValues(new Uint32Array(12))].map((n) => letters[n % letters.length]).join("");
    },
    async submit() {
      this.saving = true;
      this.errors = {};
      try {
        const { data } = await api.post("tenants", { ...this.form, domain: this.own ? this.form.domain : "" });
        this.done = data.data;
        window.scrollTo(0, 0);
      } catch (e) {
        this.errors = e.response?.data?.errors || {};
        window.s_alert(errorMessage(e), "error");
      } finally {
        this.saving = false;
      }
    },
    again() {
      this.form = { ...empty(), plan: this.plans[0]?.slug || "" };
      this.own = false;
      this.slugTouched = false;
      this.done = null;
    },
  },
};
</script>
