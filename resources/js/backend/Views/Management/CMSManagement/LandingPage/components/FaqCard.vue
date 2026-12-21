<template>
  <div class="card wcm-card mb-3" :class="{ open }">
    <div class="card-header d-flex justify-content-between align-items-center wcm-card-head" @click="open = !open">
      <h6 class="mb-0">প্রশ্নোত্তর (FAQ)</h6>
      <div class="wcm-head-actions">
        <label class="wcm-switch" @click.stop>
          <input
            type="checkbox"
            :checked="contentSettingsStore.isActive('faq')"
            @change="contentSettingsStore.setActive('faq', $event.target.checked)"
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
          <div class="col-md-3 wcm-field">
            <label>আইকন</label>
            <input type="text" class="form-control" v-model="content.icon" />
          </div>
          <div class="col-md-4 wcm-field">
            <label>টাইটেল</label>
            <input type="text" class="form-control" v-model="title" />
          </div>
          <div class="col-md-5 wcm-field">
            <label>সাব-টাইটেল</label>
            <input type="text" class="form-control" v-model="content.subtitle" />
          </div>
        </div>

        <div class="wcm-list">
          <label class="wcm-list-label">প্রশ্ন ও উত্তর</label>

          <div v-for="(item, idx) in faqs" :key="item.slug || `new-${idx}`" class="wcm-gitem-row" style="align-items: flex-start">
            <div class="wcm-gitem-fields" style="flex: 1">
              <div class="row">
                <div class="col-md-8 wcm-field">
                  <label>প্রশ্ন</label>
                  <input type="text" class="form-control" v-model="item.question" />
                </div>
                <div class="col-md-4 wcm-field">
                  <label>ক্যাটাগরি</label>
                  <input type="text" class="form-control" v-model="item.category" />
                </div>
                <div class="col-md-12 wcm-field">
                  <label>উত্তর</label>
                  <textarea class="form-control" rows="2" v-model="item.answer"></textarea>
                </div>
              </div>
            </div>
            <button type="button" class="btn btn-outline-danger btn-sm wcm-remove-btn" @click="removeFaq(idx)">
              <i class="zmdi zmdi-close"></i>
            </button>
          </div>

          <button type="button" class="btn btn-outline-secondary btn-sm" @click="addFaq">
            <i class="zmdi zmdi-plus"></i> নতুন প্রশ্ন যোগ করুন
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
    icon: "❓",
    subtitle: "আপনার মনের প্রশ্নের উত্তর এখানে খুঁজে নিন",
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
    headerSlug: null,
    title: "প্রায়শই জিজ্ঞাসিত প্রশ্ন",
    content: defaultContent(),
    faqs: [],
    deletedSlugs: [],
    contentSettingsStore,
  }),
  created() {
    this.fetchData();
    contentSettingsStore.ensureLoaded();
  },
  methods: {
    addFaq() {
      this.faqs.push({ slug: null, question: "", answer: "", category: "" });
    },
    removeFaq(idx) {
      const item = this.faqs[idx];
      if (item.slug) this.deletedSlugs.push(item.slug);
      this.faqs.splice(idx, 1);
    },

    async fetchData() {
      this.loading = true;
      try {
        const [headerRes, faqRes] = await Promise.all([
          axios.get("faq-headers", { params: { status: "active", get_all: 1, limit: 1 } }),
          axios.get("f-a-qs", { params: { status: "active", get_all: 1, limit: 50, sort_by_col: "display_order", sort_type: "asc" } }),
        ]);

        const headerRecord = extractList(headerRes.data)[0];
        if (headerRecord) {
          this.headerSlug = headerRecord.slug;
          this.title = headerRecord.title || this.title;
          const parsed = parseContent(headerRecord.content);
          if (parsed) this.content = { ...defaultContent(), ...parsed };
        }

        const list = extractList(faqRes.data);
        this.faqs = list.map((row) => ({
          slug: row.slug,
          question: row.question || "",
          answer: row.answer || "",
          category: row.category || "",
        }));
      } catch (e) {
        console.error("Failed to load FAQ data:", e);
      } finally {
        this.loading = false;
      }
    },

    async save() {
      this.saving = true;
      try {
        const headerPayload = {
          title: this.title,
          content: JSON.stringify(this.content),
        };
        let headerRes;
        try {
          headerRes = this.headerSlug
            ? await axios.post(`faq-headers/update/${this.headerSlug}`, headerPayload)
            : await axios.post("faq-headers/store", headerPayload);
        } catch (e) {
          if (e?.response?.status === 404) {
            headerRes = await axios.post("faq-headers/store", headerPayload);
          } else {
            throw e;
          }
        }
        const savedHeader = headerRes.data?.data;
        if (savedHeader?.slug) this.headerSlug = savedHeader.slug;

        const bulkRes = await axios.post("f-a-qs/bulk-upsert", {
          items: this.faqs.map((item, i) => ({
            slug: item.slug || null,
            question: item.question || "",
            answer: item.answer || "",
            category: item.category || "",
            display_order: i + 1,
          })),
          deleted_slugs: this.deletedSlugs,
        });
        this.deletedSlugs = [];

        const freshList = extractList(bulkRes.data);
        this.faqs = freshList.map((row) => ({
          slug: row.slug,
          question: row.question || "",
          answer: row.answer || "",
          category: row.category || "",
        }));

        if (typeof window.s_alert === "function") {
          window.s_alert("Data successfully saved");
        } else {
          alert("সংরক্ষণ হয়েছে");
        }
      } catch (e) {
        console.error("Failed to save FAQ data:", e);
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
