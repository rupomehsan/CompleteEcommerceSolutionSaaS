<template>
  <div class="card wcm-card mb-3" :class="{ open }">
    <div class="card-header d-flex justify-content-between align-items-center wcm-card-head" @click="open = !open">
      <h6 class="mb-0">কিভাবে পাবেন (How To Get)</h6>
      <div class="wcm-head-actions">
        <label class="wcm-switch" @click.stop>
          <input
            type="checkbox"
            :checked="contentSettingsStore.isActive('how_to_get')"
            @change="contentSettingsStore.setActive('how_to_get', $event.target.checked)"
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

        <div class="wcm-list">
          <label class="wcm-list-label">স্টেপ লিস্ট</label>

          <div v-for="(item, idx) in steps" :key="idx" class="wcm-list-row">
            <input type="text" class="form-control" style="max-width: 60px" placeholder="নাম্বার" v-model="item.num" />
            <input type="text" class="form-control" placeholder="টাইটেল" v-model="item.title" />
            <input type="text" class="form-control" placeholder="বর্ণনা" v-model="item.description" />
            <button type="button" class="btn btn-outline-danger btn-sm wcm-remove-btn" @click="steps.splice(idx, 1)">
              <i class="zmdi zmdi-close"></i>
            </button>
          </div>

          <button type="button" class="btn btn-outline-secondary btn-sm" @click="steps.push({ num: '', title: '', description: '' })">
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

function defaultSteps() {
  return [
    { num: "১", title: "অর্ডার করুন", description: "নিচের ফর্মে আপনার নাম, ফোন ও ঠিকানা দিন" },
    { num: "২", title: "কনফার্ম করুন", description: "আমাদের টিম ফোন করে অর্ডার নিশ্চিত করবে" },
    { num: "৩", title: "ডেলিভারি পান", description: "৩-৫ কার্যদিবসের মধ্যে দরজায় পৌঁছে যাবে" },
    { num: "৪", title: "পেমেন্ট করুন", description: "পণ্য হাতে পেয়ে ক্যাশ অন ডেলিভারি সুবিধা" },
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
    heading: "কিভাবে পাবেন?",
    steps: defaultSteps(),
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
        const res = await axios.get("how-to-gets", {
          params: { status: "active", get_all: 1, limit: 1 },
        });
        const record = extractList(res.data)[0];
        if (record) {
          this.slug = record.slug;
          this.heading = record.title || this.heading;
          const parsed = parseContent(record.content);
          if (parsed.length) this.steps = parsed;
        }
      } catch (e) {
        console.error("Failed to load how-to-get steps:", e);
      } finally {
        this.loading = false;
      }
    },

    async save() {
      this.saving = true;
      try {
        const payload = {
          title: this.heading,
          content: JSON.stringify(this.steps),
        };

        const res = this.slug
          ? await axios.post(`how-to-gets/update/${this.slug}`, payload)
          : await axios.post("how-to-gets/store", payload);

        const saved = res.data?.data;
        if (saved?.slug) this.slug = saved.slug;

        if (typeof window.s_alert === "function") {
          window.s_alert("Data successfully saved");
        } else {
          alert("সংরক্ষণ হয়েছে");
        }
      } catch (e) {
        console.error("Failed to save how-to-get steps:", e);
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
