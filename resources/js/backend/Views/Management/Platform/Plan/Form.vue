<template>
  <form class="crud-form" @submit.prevent="submit">
    <page-header :title="id ? 'Edit plan' : 'New plan'" :subtitle="id ? 'Changes reach every shop on this plan at once.' : 'A plan sells one package with its own price and limits.'">
      <template #actions>
        <router-link class="btn btn-light btn-sm" :to="{ name: 'AllPlatformPlan' }"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to list</router-link>
      </template>
    </page-header>

    <div v-if="!form" class="card"><div class="card-body"><span class="skeleton"></span></div></div>
    <template v-else>
      <div class="card">
        <div class="card-header"><h5 class="card-title mb-0">Plan and price</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-4"><label class="form-label" for="p-name">Name</label><input id="p-name" v-model="form.name" class="form-control" required maxlength="100" /><field-error :errors="errors.name" /></div>
            <div class="col-md-4">
              <label class="form-label" for="p-slug">Code</label>
              <input id="p-slug" v-model="form.slug" class="form-control" required maxlength="60" pattern="[A-Za-z0-9_\-]+" title="Letters, numbers and hyphens" />
              <field-error :errors="errors.slug" />
              <small v-if="!errors.slug" class="text-muted">Used in links: /signup?plan={{ form.slug || "code" }}</small>
            </div>
            <div class="col-md-4">
              <label class="form-label" for="p-package">Package</label>
              <select id="p-package" v-model="form.package" class="form-select" required><option v-for="(label, key) in PACKAGES" :key="key" :value="key">{{ label }}</option></select>
              <field-error :errors="errors.package" />
              <small class="text-muted">Decides the website design and the menus.</small>
            </div>
            <div class="col-md-3"><label class="form-label" for="p-month">Monthly price (৳)</label><input id="p-month" v-model="form.price_monthly" type="number" min="0" step="any" class="form-control" required /><field-error :errors="errors.price_monthly" /></div>
            <div class="col-md-3"><label class="form-label" for="p-year">Yearly price (৳)</label><input id="p-year" v-model="form.price_yearly" type="number" min="0" step="any" class="form-control" required /><field-error :errors="errors.price_yearly" /></div>
            <div class="col-md-3"><label class="form-label" for="p-trial">Free trial (days)</label><input id="p-trial" v-model="form.trial_days" type="number" min="0" max="90" class="form-control" required /><field-error :errors="errors.trial_days" /></div>
            <div class="col-md-3"><label class="form-label" for="p-sort">Order on the page</label><input id="p-sort" v-model="form.sort_order" type="number" min="0" class="form-control" /></div>
          </div>
        </div>
      </div>

      <div class="card mt-3">
        <div class="card-header"><h5 class="card-title mb-0">Limits and features</h5></div>
        <div class="card-body">
          <div class="row g-3">
            <div v-for="limit in LIMITS" :key="limit.key" class="col-md-3">
              <label class="form-label" :for="limit.key">{{ limit.label }}</label>
              <input :id="limit.key" v-model="form.limits[limit.key]" type="number" min="0" class="form-control" placeholder="Unlimited" />
            </div>
            <div class="col-12 d-flex flex-wrap gap-4">
              <div v-for="feature in FEATURES" :key="feature.key" class="form-check">
                <input :id="feature.key" v-model="form.limits[feature.key]" type="checkbox" class="form-check-input" />
                <label class="form-check-label" :for="feature.key">{{ feature.label }}</label>
              </div>
              <div class="form-check">
                <input id="p-active" v-model="form.is_active" type="checkbox" class="form-check-input" />
                <label class="form-check-label" for="p-active">On sale</label>
              </div>
            </div>
          </div>
        </div>
        <div class="card-footer form-actions">
          <router-link class="btn btn-light" :to="{ name: 'AllPlatformPlan' }">Cancel</router-link>
          <button type="submit" class="btn btn-primary" :disabled="saving"><i class="fa-solid fa-check" aria-hidden="true"></i> {{ id ? "Save changes" : "Create plan" }}</button>
        </div>
      </div>
    </template>
  </form>
</template>

<script>
import api, { errorMessage } from "../api.js";
import FieldError from "../components/FieldError.vue";
import { FEATURES, LIMITS, PACKAGES } from "./fields.js";

export default {
  components: { FieldError },
  props: { id: { type: String, default: null } },
  data: () => ({ form: null, errors: {}, saving: false, FEATURES, LIMITS, PACKAGES }),
  async created() {
    const plan = this.id
      ? (await api.get(`plans/${this.id}`)).data.data
      : { name: "", slug: "", package: "basic", price_monthly: 0, price_yearly: 0, trial_days: 14, sort_order: 10, is_active: true, limits: {} };
    const limits = {};
    LIMITS.forEach(({ key }) => (limits[key] = plan.limits?.[key] ?? ""));
    FEATURES.forEach(({ key }) => (limits[key] = Boolean(plan.limits?.[key])));
    const { name, slug, price_monthly, price_yearly, trial_days, sort_order, is_active } = plan;
    this.form = { name, slug, package: plan.package, price_monthly: Number(price_monthly), price_yearly: Number(price_yearly), trial_days, sort_order, is_active, limits };
  },
  methods: {
    async submit() {
      this.saving = true;
      this.errors = {};
      try {
        await (this.id ? api.put(`plans/${this.id}`, this.form) : api.post("plans", this.form));
        window.s_alert("Plan saved");
        this.$router.push({ name: "AllPlatformPlan" });
      } catch (e) {
        this.errors = e.response?.data?.errors || {};
        window.s_alert(errorMessage(e), "error");
      } finally {
        this.saving = false;
      }
    },
  },
};
</script>
