<template>
  <div class="card wcm-card mb-3" :class="{ open }">
    <div class="card-header d-flex justify-content-between align-items-center wcm-card-head" @click="open = !open">
      <h6 class="mb-0">কেন আমাদের কাছ থেকে নিবেন (Why From Us)</h6>
      <div class="wcm-head-actions">
        <label class="wcm-switch" @click.stop>
          <input
            type="checkbox"
            :checked="contentSettingsStore.isActive('why_from_us')"
            @change="contentSettingsStore.setActive('why_from_us', $event.target.checked)"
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
            <label>টাইটেল</label>
            <input type="text" class="form-control" v-model="title" />
          </div>
          <div class="col-md-6 wcm-field">
            <label>পিল ১ টেক্সট</label>
            <input type="text" class="form-control" v-model="content.pill_1_text" />
          </div>
          <div class="col-md-6 wcm-field">
            <label>পিল ২ টেক্সট</label>
            <input type="text" class="form-control" v-model="content.pill_2_text" />
          </div>
          <div class="col-md-6 wcm-field">
            <label>পিল ২ হাইলাইট</label>
            <input type="text" class="form-control" v-model="content.pill_2_highlight" />
          </div>
          <div class="col-md-6 wcm-field">
            <label>বাটন টেক্সট</label>
            <input type="text" class="form-control" v-model="content.cta_text" />
          </div>
          <div class="col-md-6 wcm-field">
            <label>বাটন লিংক</label>
            <input type="text" class="form-control" v-model="content.cta_link" />
          </div>
          <div class="col-md-12 wcm-field">
            <label>নোট টেক্সট</label>
            <textarea class="form-control" rows="2" v-model="content.note_text"></textarea>
          </div>
        </div>

        <div class="wcm-list">
          <label class="wcm-list-label">চেকলিস্ট আইটেম</label>

          <div v-for="(item, idx) in content.items" :key="idx" class="wcm-list-row">
            <input type="text" class="form-control" v-model="content.items[idx]" />
            <button type="button" class="btn btn-outline-danger btn-sm wcm-remove-btn" @click="content.items.splice(idx, 1)">
              <i class="zmdi zmdi-close"></i>
            </button>
          </div>

          <button type="button" class="btn btn-outline-secondary btn-sm" @click="content.items.push('')">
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

function defaultContent() {
  return {
    pill_1_text: "৩০ দিনের রিপ্লেসমেন্ট গ্যারান্টি",
    pill_2_text: "আজকের জন্য ডেলিভারি চার্জ",
    pill_2_highlight: "সম্পূর্ণ ফ্রী",
    cta_text: "🖐 অর্ডার করুন",
    cta_link: "#orderForm",
    note_text: "অর্ডার করতে নিচের ফর্মে আপনার নাম, পূর্ণ ঠিকানা এবং মোবাইল নাম্বার লিখুন।",
    items: [
      "প্রিমিয়াম ও এক্সপোর্ট কোয়ালিটি!",
      "সারা দেশে ফাস্ট ডেলিভারি (মাত্র ৩-৫ দিনেই)",
      "১০০% আসল কোয়ালিটি",
      "অগ্রিম পেমেন্ট দিতে হবে না, হাতে পেয়ে তারপর পেমেন্ট করুন",
    ],
  };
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
      /* ignore */
    }
  }
  return null;
}

export default {
  data: () => ({
    open: false,
    loading: true,
    saving: false,
    slug: null,
    title: "কেন আমাদের কাছ থেকে নিবেন?",
    content: defaultContent(),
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
        const res = await axios.get("why-from-uses", {
          params: { status: "active", get_all: 1, limit: 1 },
        });
        const record = extractList(res.data)[0];
        if (record) {
          this.slug = record.slug;
          this.title = record.title || this.title;
          const parsed = parseContent(record.content);
          if (parsed) this.content = { ...defaultContent(), ...parsed };
        }
      } catch (e) {
        console.error("Failed to load why-from-us data:", e);
      } finally {
        this.loading = false;
      }
    },

    async save() {
      this.saving = true;
      try {
        const payload = {
          title: this.title,
          content: JSON.stringify(this.content),
        };

        const res = this.slug
          ? await axios.post(`why-from-uses/update/${this.slug}`, payload)
          : await axios.post("why-from-uses/store", payload);

        const saved = res.data?.data;
        if (saved?.slug) this.slug = saved.slug;

        if (typeof window.s_alert === "function") {
          window.s_alert("Data successfully saved");
        } else {
          alert("সংরক্ষণ হয়েছে");
        }
      } catch (e) {
        console.error("Failed to save why-from-us data:", e);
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
