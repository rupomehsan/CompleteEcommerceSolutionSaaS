<template>
  <div class="card wcm-card mb-3" :class="{ open }">
    <div class="card-header d-flex justify-content-between align-items-center wcm-card-head" @click="open = !open">
      <h6 class="mb-0">অ্যাট আ গ্ল্যান্স (At A Glance Stats)</h6>
      <div class="wcm-head-actions">
        <label class="wcm-switch" @click.stop>
          <input
            type="checkbox"
            :checked="contentSettingsStore.isActive('at_a_glance')"
            @change="contentSettingsStore.setActive('at_a_glance', $event.target.checked)"
          />
          <span class="wcm-switch-slider"></span>
        </label>
        <span class="wcm-chevron"><i class="zmdi zmdi-chevron-down"></i></span>
      </div>
    </div>

    <div class="card-body" v-show="open">
      <div v-if="loading" class="text-muted" style="font-size: 13px">লোড হচ্ছে...</div>

      <template v-else>
        <div class="wcm-list" style="margin-top: 0; padding-top: 0; border-top: none">
          <label class="wcm-list-label">স্ট্যাট আইটেম</label>

          <div v-for="(item, idx) in items" :key="idx" class="wcm-list-row">
            <input type="text" class="form-control" placeholder="ভ্যালু (যেমন: ২৪৮৯+)" v-model="item.value" />
            <input type="text" class="form-control" placeholder="লেবেল (যেমন: সন্তুষ্ট গ্রাহক)" v-model="item.label" />
            <button type="button" class="btn btn-outline-danger btn-sm wcm-remove-btn" @click="items.splice(idx, 1)">
              <i class="zmdi zmdi-close"></i>
            </button>
          </div>

          <button type="button" class="btn btn-outline-secondary btn-sm" @click="items.push({ value: '', label: '' })">
            <i class="zmdi zmdi-plus"></i> নতুন যোগ করুন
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

function defaultItems() {
  return [
    { value: "২৪৮৯+", label: "সন্তুষ্ট গ্রাহক" },
    { value: "৫ বছর+", label: "অভিজ্ঞতা" },
    { value: "৬৪ জেলায়", label: "ডেলিভারি" },
    { value: "১০০%", label: "খাঁটি প্রোডাক্ট" },
  ];
}

function extractList(payload) {
  if (Array.isArray(payload)) return payload;
  if (payload && Array.isArray(payload.data)) return payload.data;
  if (payload && payload.data && Array.isArray(payload.data.data)) return payload.data.data;
  return [];
}

function parseContent(raw) {
  if (Array.isArray(raw)) return raw;
  if (typeof raw === "string" && raw) {
    try {
      const parsed = JSON.parse(raw);
      return Array.isArray(parsed) ? parsed : [];
    } catch {
      return [];
    }
  }
  return [];
}

export default {
  data: () => ({
    open: false,
    loading: true,
    saving: false,
    slug: null,
    heading: "",
    items: defaultItems(),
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
        const res = await axios.get("at-a-glance-stats", {
          params: { status: "active", get_all: 1, limit: 1 },
        });
        const record = extractList(res.data)[0];
        if (record) {
          this.slug = record.slug;
          this.heading = record.heading || "";
          const parsed = parseContent(record.content);
          if (parsed.length) this.items = parsed;
        }
      } catch (e) {
        console.error("Failed to load at-a-glance stats:", e);
      } finally {
        this.loading = false;
      }
    },

    async save() {
      this.saving = true;
      try {
        const payload = {
          heading: this.heading,
          content: JSON.stringify(this.items),
        };

        const res = this.slug
          ? await axios.post(`at-a-glance-stats/update/${this.slug}`, payload)
          : await axios.post("at-a-glance-stats/store", payload);

        const saved = res.data?.data;
        if (saved?.slug) this.slug = saved.slug;

        if (typeof window.s_alert === "function") {
          window.s_alert("Data successfully saved");
        } else {
          alert("সংরক্ষণ হয়েছে");
        }
      } catch (e) {
        console.error("Failed to save at-a-glance stats:", e);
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
