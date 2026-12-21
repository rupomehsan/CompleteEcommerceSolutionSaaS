<template>
  <div class="card wcm-card mb-3" :class="{ open }">
    <div class="card-header d-flex justify-content-between align-items-center wcm-card-head" @click="open = !open">
      <h6 class="mb-0">রিভিউ স্লাইডার (Reviews)</h6>
      <div class="wcm-head-actions">
        <label class="wcm-switch" @click.stop>
          <input
            type="checkbox"
            :checked="contentSettingsStore.isActive('reviews')"
            @change="contentSettingsStore.setActive('reviews', $event.target.checked)"
          />
          <span class="wcm-switch-slider"></span>
        </label>
        <span class="wcm-chevron"><i class="zmdi zmdi-chevron-down"></i></span>
      </div>
    </div>

    <div class="card-body" v-show="open">
      <div class="wcm-field">
        <label>হেডিং লাইন ১</label>
        <input type="text" class="form-control" v-model="data.heading_line1" />
      </div>
      <div class="row">
        <div class="col-md-6 wcm-field">
          <label>হেডিং লাইন ২</label>
          <input type="text" class="form-control" v-model="data.heading_line2" />
        </div>
        <div class="col-md-6 wcm-field">
          <label>হাইলাইট টেক্সট</label>
          <input type="text" class="form-control" v-model="data.highlight_text" />
        </div>
      </div>

      <div v-if="loading" class="text-muted" style="font-size: 13px">লোড হচ্ছে...</div>

      <template v-else>
        <div class="wcm-list">
          <label class="wcm-list-label">টেস্টিমোনিয়াল আইটেম</label>

          <div v-for="(item, idx) in items" :key="idx" class="wcm-review-row">
            <div class="wcm-upload-tile wcm-review-tile" title="কাস্টমারের ছবি">
              <img v-if="itemPreview(item)" :src="itemPreview(item)" alt="" />
              <div v-else class="wcm-upload-plus"><i class="zmdi zmdi-plus"></i></div>
              <input type="file" accept="image/*" class="wcm-upload-input" @change="onItemImageChange(idx, $event)" />
            </div>

            <div class="wcm-review-fields">
              <input type="text" class="form-control" placeholder="কাস্টমারের নাম" v-model="item.customer_name" />
              <input type="text" class="form-control" placeholder="লোকেশন" v-model="item.customer_location" />

              <select class="form-control wcm-review-type" v-model="item.review_type">
                <option value="text">রিভিউ টাইপ: টেক্সট</option>
                <option value="image">রিভিউ টাইপ: ইমেজ</option>
              </select>
              <input
                type="number"
                class="form-control wcm-review-rating"
                min="0"
                max="5"
                placeholder="রেটিং (০-৫)"
                v-model.number="item.rating"
              />

              <textarea
                v-if="item.review_type !== 'image'"
                class="form-control"
                rows="2"
                placeholder="রিভিউ টেক্সট"
                v-model="item.testimonial_text"
              ></textarea>
              <div v-else class="wcm-review-image-wrap">
                <div class="wcm-upload-tile wcm-review-tile" title="রিভিউ ইমেজ">
                  <img v-if="reviewImagePreview(item)" :src="reviewImagePreview(item)" alt="" />
                  <div v-else class="wcm-upload-plus"><i class="zmdi zmdi-plus"></i></div>
                  <input type="file" accept="image/*" class="wcm-upload-input" @change="onReviewImageChange(idx, $event)" />
                </div>
              </div>
            </div>

            <button type="button" class="btn btn-outline-danger btn-sm wcm-remove-btn" :disabled="item.deleting" @click="removeItem(idx)">
              <i class="zmdi zmdi-close"></i>
            </button>
          </div>

          <button type="button" class="btn btn-outline-secondary btn-sm" @click="addItem">
            <i class="zmdi zmdi-plus"></i> নতুন টেস্টিমোনিয়াল যোগ করুন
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
import { loadSection, saveSection, notifySaved } from "./sectionStorage";
import contentSettingsStore from "./contentSettingsStore";

const SECTION_KEY = "reviews";

function defaults() {
  return {
    is_active: true,
    heading_line1: "সন্তুষ্টিভূত কাস্টমারদের",
    heading_line2: "রিভিউ গুলো",
    highlight_text: "আমাদের প্রশান্তি দেয়",
  };
}

function extractList(payload) {
  if (Array.isArray(payload)) return payload;
  if (payload && Array.isArray(payload.data)) return payload.data;
  if (payload && payload.data && Array.isArray(payload.data.data)) return payload.data.data;
  return [];
}

function resolveUrl(path) {
  if (!path) return "";
  if (/^https?:\/\//i.test(path)) return path;
  return `${window.location.origin}/${String(path).replace(/^\/+/, "")}`;
}

function blankItem() {
  return {
    slug: null,
    customer_name: "",
    customer_image: "",
    customer_location: "",
    testimonial_text: "",
    rating: 5,
    image_review: "",
    review_type: "text",
    imageFile: null,
    imageFilePreview: "",
    reviewImageFile: null,
    reviewImageFilePreview: "",
    deleting: false,
  };
}

export default {
  data: () => ({
    open: false,
    loading: true,
    saving: false,
    data: loadSection(SECTION_KEY, defaults()),
    items: [],
    contentSettingsStore,
  }),
  created() {
    this.fetchItems();
    contentSettingsStore.ensureLoaded();
  },
  methods: {
    itemPreview(item) {
      return item.imageFilePreview || resolveUrl(item.customer_image);
    },
    reviewImagePreview(item) {
      return item.reviewImageFilePreview || resolveUrl(item.image_review);
    },
    addItem() {
      this.items.push(blankItem());
    },
    onItemImageChange(idx, e) {
      const file = e.target.files && e.target.files[0];
      if (!file) return;
      this.items[idx].imageFile = file;
      this.items[idx].imageFilePreview = URL.createObjectURL(file);
    },
    onReviewImageChange(idx, e) {
      const file = e.target.files && e.target.files[0];
      if (!file) return;
      this.items[idx].reviewImageFile = file;
      this.items[idx].reviewImageFilePreview = URL.createObjectURL(file);
    },

    async fetchItems() {
      this.loading = true;
      try {
        const res = await axios.get("testimonials", {
          params: { get_all: 1, limit: 100 },
        });
        const list = extractList(res.data);
        this.items = list.map((it) => ({
          slug: it.slug,
          customer_name: it.customer_name || "",
          customer_image: it.customer_image || "",
          customer_location: it.customer_location || "",
          testimonial_text: it.testimonial_text || "",
          rating: it.rating ?? 5,
          image_review: it.image_review || "",
          review_type: it.review_type === "image" ? "image" : "text",
          imageFile: null,
          imageFilePreview: "",
          reviewImageFile: null,
          reviewImageFilePreview: "",
          deleting: false,
        }));
      } catch (e) {
        console.error("Failed to load testimonials:", e);
      } finally {
        this.loading = false;
      }
    },

    async removeItem(idx) {
      const item = this.items[idx];
      if (!item.slug) {
        this.items.splice(idx, 1);
        return;
      }
      item.deleting = true;
      try {
        await axios.post(`testimonials/destroy/${item.slug}`);
        this.items.splice(idx, 1);
      } catch (e) {
        console.error("Failed to delete testimonial:", e);
        const msg = e?.response?.data?.message || "ডিলিট ব্যর্থ হয়েছে";
        if (typeof window.s_alert === "function") window.s_alert(msg, "error");
        else alert(msg);
      } finally {
        item.deleting = false;
      }
    },

    async saveItem(item) {
      const body = new FormData();
      body.append("customer_name", item.customer_name || "");
      body.append("customer_location", item.customer_location || "");
      body.append("rating", item.rating || 0);
      body.append("review_type", item.review_type === "image" ? "image" : "text");
      body.append("testimonial_text", item.review_type === "image" ? "" : item.testimonial_text || "");
      if (item.review_type === "image" && item.reviewImageFile) body.append("image_review", item.reviewImageFile);
      if (item.imageFile) body.append("customer_image", item.imageFile);

      const res = item.slug
        ? await axios.post(`testimonials/update/${item.slug}`, body)
        : await axios.post("testimonials/store", body);

      const saved = res.data?.data;
      if (saved) {
        item.slug = saved.slug;
        item.customer_image = saved.customer_image || item.customer_image;
        item.image_review = saved.image_review || item.image_review;
        item.review_type = saved.review_type === "image" ? "image" : "text";
        item.imageFile = null;
        item.imageFilePreview = "";
        item.reviewImageFile = null;
        item.reviewImageFilePreview = "";
      }
    },

    async save() {
      saveSection(SECTION_KEY, this.data);

      this.saving = true;
      try {
        await Promise.all(this.items.map((item) => this.saveItem(item)));
        notifySaved();
      } catch (e) {
        console.error("Failed to save testimonials:", e);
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
