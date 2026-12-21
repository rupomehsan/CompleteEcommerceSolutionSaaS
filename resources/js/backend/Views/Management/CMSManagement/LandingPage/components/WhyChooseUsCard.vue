<template>
  <div class="card wcm-card mb-3" :class="{ open }">
    <div class="card-header d-flex justify-content-between align-items-center wcm-card-head" @click="open = !open">
      <h6 class="mb-0">কেন আমাদের বেছে নেবেন (Why Choose Us)</h6>
      <div class="wcm-head-actions">
        <label class="wcm-switch" @click.stop>
          <input
            type="checkbox"
            :checked="contentSettingsStore.isActive('why_choose_us')"
            @change="contentSettingsStore.setActive('why_choose_us', $event.target.checked)"
          />
          <span class="wcm-switch-slider"></span>
        </label>
        <span class="wcm-chevron"><i class="zmdi zmdi-chevron-down"></i></span>
      </div>
    </div>

    <div class="card-body" v-show="open">
      <div v-if="loading" class="text-muted" style="font-size: 13px">লোড হচ্ছে...</div>

      <template v-else>
        <p class="text-muted" style="font-size: 12px">
          নোট: হেডিং টেক্সট এখনো এই মডিউল থেকে পরিবর্তনযোগ্য নয় — শুধু কার্ড লিস্ট ম্যানেজ করা যাবে।
        </p>

        <div class="wcm-list" style="margin-top: 0; padding-top: 0; border-top: none">
          <label class="wcm-list-label">কার্ড লিস্ট</label>

          <div v-for="(item, idx) in cards" :key="item.slug || `new-${idx}`" class="wcm-list-row">
            <input type="text" class="form-control" style="max-width: 70px" placeholder="আইকন" v-model="item.icon" />
            <input type="text" class="form-control" placeholder="টাইটেল" v-model="item.title" />
            <input type="text" class="form-control" placeholder="বর্ণনা" v-model="item.description" />
            <button type="button" class="btn btn-outline-danger btn-sm wcm-remove-btn" @click="removeCard(idx)">
              <i class="zmdi zmdi-close"></i>
            </button>
          </div>

          <button type="button" class="btn btn-outline-secondary btn-sm" @click="addCard">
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

function extractList(payload) {
  if (Array.isArray(payload)) return payload;
  if (payload && Array.isArray(payload.data)) return payload.data;
  if (payload && payload.data && Array.isArray(payload.data.data)) return payload.data.data;
  return [];
}

export default {
  data: () => ({
    open: false,
    loading: true,
    saving: false,
    cards: [],
    deletedSlugs: [],
    contentSettingsStore,
  }),
  created() {
    this.fetchData();
    contentSettingsStore.ensureLoaded();
  },
  methods: {
    addCard() {
      this.cards.push({ slug: null, icon: "", title: "", description: "" });
    },
    removeCard(idx) {
      const item = this.cards[idx];
      if (item.slug) this.deletedSlugs.push(item.slug);
      this.cards.splice(idx, 1);
    },

    async fetchData() {
      this.loading = true;
      try {
        const res = await axios.get("benefit-cards", {
          params: { status: "active", get_all: 1, limit: 50, sort_by_col: "display_order", sort_type: "asc" },
        });
        const list = extractList(res.data);
        this.cards = list.map((row) => ({
          slug: row.slug,
          icon: row.icon || "",
          title: row.title || "",
          description: row.description || "",
        }));
      } catch (e) {
        console.error("Failed to load benefit cards:", e);
      } finally {
        this.loading = false;
      }
    },

    async save() {
      this.saving = true;
      try {
        for (const slug of this.deletedSlugs) {
          await axios.post(`benefit-cards/destroy/${slug}`);
        }
        this.deletedSlugs = [];

        for (let i = 0; i < this.cards.length; i++) {
          const item = this.cards[i];
          const payload = {
            icon: item.icon || "",
            title: item.title || "",
            description: item.description || "",
            display_order: i + 1,
            is_active: "yes",
          };

          if (item.slug) {
            await axios.post(`benefit-cards/update/${item.slug}`, payload);
          } else {
            const res = await axios.post("benefit-cards/store", payload);
            const saved = res.data?.data;
            if (saved?.slug) item.slug = saved.slug;
          }
        }

        if (typeof window.s_alert === "function") {
          window.s_alert("Data successfully saved");
        } else {
          alert("সংরক্ষণ হয়েছে");
        }
      } catch (e) {
        console.error("Failed to save benefit cards:", e);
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
