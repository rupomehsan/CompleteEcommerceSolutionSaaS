<template>
  <div class="card wcm-card mb-3" :class="{ open }">
    <div class="card-header d-flex justify-content-between align-items-center wcm-card-head" @click="open = !open">
      <h6 class="mb-0">ট্রাস্ট স্ট্রিপ (Trust Strip)</h6>
      <div class="wcm-head-actions">
        <label class="wcm-switch" @click.stop>
          <input
            type="checkbox"
            :checked="contentSettingsStore.isActive('trust_strip')"
            @change="contentSettingsStore.setActive('trust_strip', $event.target.checked)"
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
          <label class="wcm-list-label">ট্রাস্ট আইটেম</label>

          <div v-for="(item, idx) in items" :key="idx" class="wcm-list-row">
            <input type="text" class="form-control" style="max-width: 70px" placeholder="আইকন" v-model="item.icon" />
            <input type="text" class="form-control" placeholder="টেক্সট" v-model="item.text" />
            <button type="button" class="btn btn-outline-danger btn-sm wcm-remove-btn" @click="items.splice(idx, 1)">
              <i class="zmdi zmdi-close"></i>
            </button>
          </div>

          <button type="button" class="btn btn-outline-secondary btn-sm" @click="items.push({ icon: '', text: '' })">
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
    { icon: "🏆", text: "১০০% খাঁটি প্রোডাক্ট" },
    { icon: "🚚", text: "ফ্রি ডেলিভারি" },
    { icon: "🔄", text: "মানি-ব্যাক গ্যারান্টি" },
    { icon: "🧑‍🌾", text: "সরাসরি বাগান থেকে" },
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
        const res = await axios.get("trust-strip-items", {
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
        console.error("Failed to load trust strip items:", e);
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
          ? await axios.post(`trust-strip-items/update/${this.slug}`, payload)
          : await axios.post("trust-strip-items/store", payload);

        const saved = res.data?.data;
        if (saved?.slug) this.slug = saved.slug;

        if (typeof window.s_alert === "function") {
          window.s_alert("Data successfully saved");
        } else {
          alert("সংরক্ষণ হয়েছে");
        }
      } catch (e) {
        console.error("Failed to save trust strip items:", e);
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
