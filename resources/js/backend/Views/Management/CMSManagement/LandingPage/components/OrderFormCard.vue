<template>
  <div class="card wcm-card mb-3" :class="{ open }">
    <div class="card-header d-flex justify-content-between align-items-center wcm-card-head" @click="open = !open">
      <h6 class="mb-0">অর্ডার ফর্ম (Order Form)</h6>
      <div class="wcm-head-actions">
        <label class="wcm-switch" @click.stop>
          <input
            type="checkbox"
            :checked="contentSettingsStore.isActive('order_form')"
            @change="contentSettingsStore.setActive('order_form', $event.target.checked)"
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
          <label>টাইটেল</label>
          <input type="text" class="form-control" v-model="title" />
        </div>
        <div class="wcm-field">
          <label>সাব-টাইটেল</label>
          <input type="text" class="form-control" v-model="subtitle" />
        </div>

        <p class="text-muted" style="font-size: 12px">
          নোট: কার্ট, ফর্ম ফিল্ড ও প্রাইসিং সরাসরি অর্ডার প্রসেস থেকে আসে — এখানে শুধু টাইটেল/সাব-টাইটেল এডিট করা যাবে।
        </p>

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
    title: "🛒 অর্ডার করুন",
    subtitle: "ক্যাশ অন ডেলিভারি · কোনো অগ্রিম পেমেন্ট নেই",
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
        const res = await axios.get("order-forms", {
          params: { status: "active", get_all: 1, limit: 1 },
        });
        const record = extractList(res.data)[0];
        if (record) {
          this.slug = record.slug;
          this.title = record.heading || this.title;
          const parsed = parseContent(record.content);
          if (typeof parsed.subtitle === "string") this.subtitle = parsed.subtitle;
        }
      } catch (e) {
        console.error("Failed to load order form settings:", e);
      } finally {
        this.loading = false;
      }
    },

    async save() {
      this.saving = true;
      try {
        const payload = {
          heading: this.title,
          content: JSON.stringify({ subtitle: this.subtitle }),
        };

        const res = this.slug
          ? await axios.post(`order-forms/update/${this.slug}`, payload)
          : await axios.post("order-forms/store", payload);

        const saved = res.data?.data;
        if (saved?.slug) this.slug = saved.slug;

        if (typeof window.s_alert === "function") {
          window.s_alert("Data successfully saved");
        } else {
          alert("সংরক্ষণ হয়েছে");
        }
      } catch (e) {
        console.error("Failed to save order form settings:", e);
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
