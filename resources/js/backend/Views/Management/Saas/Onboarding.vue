<template>
  <div class="py-3" style="max-width:760px">
    <h4 class="mb-1">শপ সেটআপ</h4>
    <p class="text-muted">কয়েকটি ধাপে আপনার শপ চালু করুন। পরে যেকোনো সময় বদলাতে পারবেন।</p>

    <div class="d-flex flex-wrap gap-2 mb-3">
      <button v-for="(s, i) in steps" :key="s.key" type="button" class="btn btn-sm"
        :class="s.key === step ? 'btn-primary' : (i < stepIndex || completed ? 'btn-outline-success' : 'btn-outline-secondary')" @click="step = s.key">
        {{ i + 1 }}. {{ s.title }}
      </button>
    </div>

    <div v-if="!loaded" class="text-muted">লোড হচ্ছে…</div>
    <form v-else class="card" @submit.prevent="save"><div class="card-body">
      <template v-if="step === 'shop'">
        <label class="form-label">শপের নাম</label>
        <input v-model="v.site_name" class="form-control mb-3" required maxlength="150" />
        <label class="form-label">ফোন নম্বর</label>
        <input v-model="v.phone_number" class="form-control mb-3" maxlength="30" />
        <label class="form-label">লোগো</label>
        <div class="d-flex align-items-center gap-3">
          <img v-if="v.logo" :src="'/' + v.logo" style="height:48px" alt="logo" />
          <input type="file" accept="image/*" class="form-control" @change="files.logo = $event.target.files[0]" />
        </div>
      </template>

      <template v-else-if="step === 'product'">
        <label class="form-label">প্রোডাক্টের নাম</label>
        <input v-model="v.product.name" class="form-control mb-3" required />
        <div class="row g-2 mb-3">
          <div class="col"><label class="form-label">আসল দাম (৳)</label><input v-model.number="v.product.regular_price" type="number" min="0" class="form-control" required /></div>
          <div class="col"><label class="form-label">ছাড়ের দাম (৳)</label><input v-model.number="v.product.sales_price" type="number" min="0" class="form-control" /></div>
        </div>
        <label class="form-label">বিবরণ</label>
        <textarea v-model="v.product.description" class="form-control mb-3" rows="4"></textarea>
        <label class="form-label">ছবি</label>
        <input type="file" accept="image/*" class="form-control" @change="files.image = $event.target.files[0]" />
      </template>

      <template v-else-if="step === 'categories'">
        <p class="text-muted small">আপনার দোকানে কী ধরনের পণ্য থাকবে? নমুনা নামগুলো বদলে নিন। বাদ দেওয়া ক্যাটাগরি বন্ধ থাকবে, মুছবে না।</p>
        <div v-for="(c, i) in v.categories" :key="i" class="row g-2 mb-2">
          <div class="col-10"><input v-model="c.category_name" class="form-control" placeholder="ক্যাটাগরির নাম" required maxlength="255" /></div>
          <div class="col-2"><button type="button" class="btn btn-outline-danger w-100" :disabled="v.categories.length <= 1" aria-label="বাদ দিন" @click="v.categories.splice(i, 1)">✕</button></div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary" @click="v.categories.push({ category_name: '' })">+ ক্যাটাগরি যোগ করুন</button>
        <p class="mt-3 mb-0"><router-link :to="{ name: 'AllProduct' }">প্রোডাক্টের তালিকা</router-link> থেকে নমুনা পণ্য বদলে নিজের পণ্য দিন।</p>
      </template>

      <template v-else-if="step === 'delivery'">
        <p class="text-muted small">কোন কোন এলাকায় ডেলিভারি দেবেন এবং চার্জ কত।</p>
        <div v-for="(a, i) in v.delivery_areas" :key="i" class="row g-2 mb-2">
          <div class="col-7"><input v-model="a.area_name" class="form-control" placeholder="এলাকা (যেমন ঢাকার ভেতরে)" required /></div>
          <div class="col-3"><input v-model.number="a.delivery_charge" type="number" min="0" class="form-control" placeholder="চার্জ" required /></div>
          <div class="col-2"><button type="button" class="btn btn-outline-danger w-100" :disabled="v.delivery_areas.length <= 1" @click="v.delivery_areas.splice(i, 1)">✕</button></div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary" @click="v.delivery_areas.push({ area_name: '', delivery_charge: 0 })">+ এলাকা যোগ করুন</button>
      </template>

      <template v-else-if="step === 'contact'">
        <label class="form-label">WhatsApp নম্বর</label>
        <input v-model="v.whatsapp_number" class="form-control mb-3" />
        <label class="form-label">Messenger লিংক</label>
        <input v-model="v.messenger_url" type="url" class="form-control mb-3" placeholder="https://m.me/yourpage" />
        <label class="form-label">ঠিকানা</label>
        <input v-model="v.address" class="form-control" />
      </template>

      <template v-else>
        <h5>সব প্রস্তুত! 🎉</h5>
        <p>আপনার শপ দেখুন: <a :href="shopUrl" target="_blank" rel="noopener">{{ shopUrl }}</a></p>
        <p class="text-muted small">হিরো সেকশন, FAQ ইত্যাদি সাইডবারের "Website" অংশ থেকে সাজাতে পারবেন।</p>
      </template>

      <div class="d-flex justify-content-between mt-4">
        <button type="button" class="btn btn-outline-secondary" :disabled="stepIndex === 0" @click="step = steps[stepIndex - 1].key">← আগে</button>
        <button class="btn btn-primary" :disabled="saving">{{ step === "finish" ? "সেটআপ শেষ করুন" : "সংরক্ষণ করে পরের ধাপ →" }}</button>
      </div>
    </div></form>
  </div>
</template>

<script>
import axios from "axios";
import { saas_store } from "./saas_store.js";

const TITLES = { shop: "শপ", product: "প্রোডাক্ট", categories: "ক্যাটাগরি", delivery: "ডেলিভারি", contact: "যোগাযোগ", finish: "শেষ" };

export default {
  data: () => ({
    steps: [], // depends on the package, see ShopController::STEPS
    step: "shop", completed: false, loaded: false, saving: false, shopUrl: "",
    v: { product: {}, categories: [], delivery_areas: [] }, files: {},
  }),
  computed: {
    stepIndex() {
      return this.steps.findIndex((s) => s.key === this.step);
    },
  },
  async mounted() {
    const { data } = await axios.get("saas/onboarding");
    const d = data.data;
    this.steps = d.steps.map((key) => ({ key, title: TITLES[key] || key }));
    // The package may have changed since the last visit
    this.step = d.steps.includes(d.step) ? d.step : "shop";
    this.completed = d.completed;
    this.shopUrl = d.shop_url;
    this.v = { ...d.values, product: d.values.product || { name: "", regular_price: 0 }, delivery_areas: d.values.delivery_areas.length ? d.values.delivery_areas : [{ area_name: "ঢাকার ভেতরে", delivery_charge: 60 }] };
    this.loaded = true;
  },
  methods: {
    payload() {
      const v = this.v;
      switch (this.step) {
        case "shop": return this.form({ site_name: v.site_name, phone_number: v.phone_number || "", logo: this.files.logo });
        case "product": return this.form({ ...v.product, sales_price: v.product.sales_price ?? "", description: v.product.description || "", image: this.files.image, id: undefined });
        case "categories": return { categories: v.categories.map(({ id, category_name }) => ({ id: id || null, category_name })) };
        case "delivery": return { areas: v.delivery_areas.map(({ area_name, delivery_charge }) => ({ area_name, delivery_charge })) };
        case "contact": return { whatsapp_number: v.whatsapp_number || null, messenger_url: v.messenger_url || null, address: v.address || null };
        default: return {};
      }
    },
    form(obj) {
      const fd = new FormData();
      Object.entries(obj).forEach(([k, val]) => {
        if (val !== undefined && val !== null) fd.append(k, val);
      });
      return fd;
    },
    async save() {
      this.saving = true;
      try {
        const { data } = await axios.post(`saas/onboarding/${this.step}`, this.payload());
        this.files = {};
        if (data.data.completed && this.step === "finish") {
          await saas_store().load(true);
          this.$router.push({ name: "adminDashboard" });
          return;
        }
        this.step = data.data.next;
        if (this.step === "shop") this.step = "finish";
      } finally {
        this.saving = false;
      }
    },
  },
};
</script>
