<template>
  <div class="card wcm-card mb-3" :class="{ open }">
    <div class="card-header d-flex justify-content-between align-items-center wcm-card-head" @click="open = !open">
      <h6 class="mb-0">কম্বো প্রাইস প্যাকেজ (Combo Price)</h6>
      <div class="wcm-head-actions">
        <label class="wcm-switch" @click.stop>
          <input
            type="checkbox"
            :checked="contentSettingsStore.isActive('combo_price')"
            @change="contentSettingsStore.setActive('combo_price', $event.target.checked)"
          />
          <span class="wcm-switch-slider"></span>
        </label>
        <span class="wcm-chevron"><i class="zmdi zmdi-chevron-down"></i></span>
      </div>
    </div>

    <div class="card-body" v-show="open">
      <div v-if="loading" class="text-muted" style="font-size: 13px">লোড হচ্ছে...</div>

      <template v-else>
        <div class="row">
          <div class="col-md-6 wcm-field">
            <label>হেডিং</label>
            <input type="text" class="form-control" v-model="heading" />
          </div>
          <div class="col-md-6 wcm-field">
            <label>হাইলাইট টেক্সট</label>
            <input type="text" class="form-control" v-model="highlightText" />
          </div>
        </div>

        <div class="wcm-list">
          <label class="wcm-list-label">প্যাকেজসমূহ</label>

          <div v-for="(pkg, idx) in packages" :key="idx" class="wcm-list-row row">
            <div class="col-md-4">
              <input type="text" class="form-control" placeholder="সাইজ" v-model="pkg.size" />
            </div>
            <div class="col-md-3">
              <input type="text" class="form-control" placeholder="দাম" v-model="pkg.price" />
            </div>
            <div class="col-md-4">
              <input type="text" class="form-control" placeholder="নোট" v-model="pkg.note" />
            </div>
            <div class="col-md-1">
              <button type="button" class="btn btn-outline-danger btn-sm wcm-remove-btn" @click="packages.splice(idx, 1)">
                <i class="zmdi zmdi-close"></i>
              </button>
            </div>
          </div>

          <button type="button" class="btn btn-outline-secondary btn-sm" @click="packages.push({ size: '', price: '', note: '' })">
            <i class="zmdi zmdi-plus"></i> নতুন প্যাকেজ যোগ করুন
          </button>
        </div>

        <div class="wcm-footer">
          <button type="button" class="btn btn-light btn-square px-4" :disabled="saving" @click="save">
            <i class="icon-lock"></i> {{ saving ? "সংরক্ষণ হচ্ছে..." : "সংরক্ষণ করুন" }}
          </button>
        </div>
      </template>
    </div>
  </div>
</template>

<script>
import axios from "axios";
import contentSettingsStore from "./contentSettingsStore";

function defaultPackages() {
  return [
    { size: "৬ ফুট বাই ৭ ফুট", price: "১৬০০ টাকা", note: "প্রোডাক্ট ও ২টি এক্সট্রা আইটেমসহ" },
    { size: "৭ ফুট বাই ৮ ফুট", price: "১৮০০ টাকা", note: "প্রোডাক্ট ও ২টি এক্সট্রা আইটেমসহ" },
  ];
}

function extractList(payload) {
  if (Array.isArray(payload)) return payload;
  if (payload && Array.isArray(payload.data)) return payload.data;
  if (payload && payload.data && Array.isArray(payload.data.data)) return payload.data.data;
  return [];
}

function parseContent(raw) {
  if (raw && typeof raw === "object" && !Array.isArray(raw)) return raw;
  if (typeof raw === "string" && raw) {
    try {
      const parsed = JSON.parse(raw);
      if (parsed && typeof parsed === "object" && !Array.isArray(parsed)) return parsed;
    } catch {
      return {};
    }
  }
  return {};
}

export default {
  data: () => ({
    open: false,
    loading: true,
    saving: false,
    slug: null,
    heading: "আমাদের কম্বো প্যাকেজের",
    highlightText: "সাইজ ও দাম",
    packages: defaultPackages(),
    contentSettingsStore,
  }),
  created() {
    this.fetchData();
    contentSettingsStore.ensureLoaded();
  },
  methods: {
    async fetchData() {
      this.loading = true;
      try {
        const res = await axios.get("combo-prices", {
          params: { status: "active", get_all: 1, limit: 1 },
        });
        const record = extractList(res.data)[0];
        if (record) {
          this.slug = record.slug;
          this.heading = record.heading || this.heading;
          const parsed = parseContent(record.content);
          if (typeof parsed.highlight_text === "string") this.highlightText = parsed.highlight_text;
          if (Array.isArray(parsed.packages) && parsed.packages.length) this.packages = parsed.packages;
        }
      } catch (e) {
        console.error("Failed to load combo prices:", e);
      } finally {
        this.loading = false;
      }
    },

    async save() {
      this.saving = true;
      try {
        const payload = {
          heading: this.heading,
          content: JSON.stringify({
            highlight_text: this.highlightText,
            packages: this.packages,
          }),
        };

        const res = this.slug
          ? await axios.post(`combo-prices/update/${this.slug}`, payload)
          : await axios.post("combo-prices/store", payload);

        const saved = res.data?.data;
        if (saved?.slug) this.slug = saved.slug;

        if (typeof window.s_alert === "function") {
          window.s_alert("Data successfully saved");
        } else {
          alert("সংরক্ষণ হয়েছে");
        }
      } catch (e) {
        console.error("Failed to save combo prices:", e);
        const msg = e?.response?.data?.message || "সংরক্ষণ ব্যর্থ হয়েছে";
        if (typeof window.s_alert === "function") {
          window.s_alert(msg, "error");
        } else {
          alert(msg);
        }
      } finally {
        this.saving = false;
      }
    },
  },
};
</script>
