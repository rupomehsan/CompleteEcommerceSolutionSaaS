<template>
  <div class="card wcm-card mb-3" :class="{ open }">
    <div class="card-header d-flex justify-content-between align-items-center wcm-card-head" @click="open = !open">
      <h6 class="mb-0">প্রাইস হাইলাইট (Price Highlight)</h6>
      <div class="wcm-head-actions">
        <label class="wcm-switch" @click.stop>
          <input
            type="checkbox"
            :checked="contentSettingsStore.isActive('price_highlight')"
            @change="contentSettingsStore.setActive('price_highlight', $event.target.checked)"
          />
          <span class="wcm-switch-slider"></span>
        </label>
        <span class="wcm-chevron"><i class="zmdi zmdi-chevron-down"></i></span>
      </div>
    </div>

    <div class="card-body" v-show="open">
      <div v-if="loading" class="text-muted" style="font-size: 13px">লোড হচ্ছে...</div>

      <template v-else>
        <div class="wcm-field">
          <label>হেডিং</label>
          <input type="text" class="form-control" v-model="heading" />
        </div>
        <div class="row">
          <div class="col-md-6 wcm-field">
            <label>প্যাকেজ ১ - সাইজ</label>
            <input type="text" class="form-control" v-model="package1.size" />
          </div>
          <div class="col-md-6 wcm-field">
            <label>প্যাকেজ ১ - দাম</label>
            <input type="text" class="form-control" v-model="package1.price" />
          </div>
          <div class="col-md-6 wcm-field">
            <label>প্যাকেজ ২ - সাইজ</label>
            <input type="text" class="form-control" v-model="package2.size" />
          </div>
          <div class="col-md-6 wcm-field">
            <label>প্যাকেজ ২ - দাম</label>
            <input type="text" class="form-control" v-model="package2.price" />
          </div>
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
    heading: "শুধুমাত্র প্রোডাক্টের দাম",
    package1: { size: "৬ ফুট বাই ৭ ফুট", price: "১২৫০ টাকা" },
    package2: { size: "৭ ফুট বাই ৮ ফুট", price: "১৪৫০ টাকা" },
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
        const res = await axios.get("price-highlights", {
          params: { status: "active", get_all: 1, limit: 1 },
        });
        const record = extractList(res.data)[0];
        if (record) {
          this.slug = record.slug;
          this.heading = record.heading || this.heading;
          const parsed = parseContent(record.content);
          if (parsed.package_1) this.package1 = { ...this.package1, ...parsed.package_1 };
          if (parsed.package_2) this.package2 = { ...this.package2, ...parsed.package_2 };
        }
      } catch (e) {
        console.error("Failed to load price highlight:", e);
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
            package_1: this.package1,
            package_2: this.package2,
          }),
        };

        const res = this.slug
          ? await axios.post(`price-highlights/update/${this.slug}`, payload)
          : await axios.post("price-highlights/store", payload);

        const saved = res.data?.data;
        if (saved?.slug) this.slug = saved.slug;

        if (typeof window.s_alert === "function") {
          window.s_alert("Data successfully saved");
        } else {
          alert("সংরক্ষণ হয়েছে");
        }
      } catch (e) {
        console.error("Failed to save price highlight:", e);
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
