<template>
  <div class="card wcm-card mb-3" :class="{ open }">
    <div class="card-header d-flex justify-content-between align-items-center wcm-card-head" @click="open = !open">
      <h6 class="mb-0">প্রোডাক্ট ডিটেইলস (Product Details)</h6>
      <div class="wcm-head-actions">
        <label class="wcm-switch" @click.stop>
          <input
            type="checkbox"
            :checked="contentSettingsStore.isActive('product_details')"
            @change="contentSettingsStore.setActive('product_details', $event.target.checked)"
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
          <label>ইমেজ</label>
          <div class="wcm-upload-tile">
            <img v-if="imagePreview" :src="imagePreview" alt="" />
            <div v-else class="wcm-upload-plus"><i class="zmdi zmdi-plus"></i></div>
            <input type="file" accept="image/*" class="wcm-upload-input" @change="onImageChange" />
          </div>
        </div>

        <div class="wcm-field">
          <label>হেডিং</label>
          <input type="text" class="form-control" v-model="data.heading" />
        </div>
        <div class="wcm-field">
          <label>টাইটেল</label>
          <input type="text" class="form-control" v-model="data.title" />
        </div>

        <div class="wcm-list">
          <label class="wcm-list-label">ফিচার লিস্ট</label>

          <div v-for="(item, idx) in features" :key="idx" class="wcm-list-row">
            <input type="text" class="form-control" style="max-width: 70px" placeholder="আইকন" v-model="item.icon" />
            <input type="text" class="form-control" placeholder="টেক্সট" v-model="item.text" />
            <button type="button" class="btn btn-outline-danger btn-sm wcm-remove-btn" @click="features.splice(idx, 1)">
              <i class="zmdi zmdi-close"></i>
            </button>
          </div>

          <button type="button" class="btn btn-outline-secondary btn-sm" @click="features.push({ icon: '', text: '' })">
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

function defaultFeatures() {
  return [
    { icon: "🌿", text: "সেরা মানের কাঁচামাল থেকে প্রস্তুত, সম্পূর্ণ তাজা ও মানসম্মত।" },
    { icon: "🧪", text: "কোনো কৃত্রিম রং, চিনি বা কেমিক্যাল মেশানো হয় না।" },
    { icon: "📦", text: "ফুড-গ্রেড প্যাকেজিং এ প্যাক করা হয়।" },
    { icon: "🎁", text: "অর্ডারের সাথে থাকছে স্পেশাল ফ্রি গিফট।" },
    { icon: "🚚", text: "সারা বাংলাদেশে ফ্রি হোম ডেলিভারি। ক্যাশ অন ডেলিভারি সুবিধা।" },
  ];
}

function extractList(payload) {
  if (Array.isArray(payload)) return payload;
  if (payload && Array.isArray(payload.data)) return payload.data;
  if (payload && payload.data && Array.isArray(payload.data.data)) return payload.data.data;
  return [];
}

function parseFeatures(raw) {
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

function resolveUrl(path) {
  if (!path) return "";
  if (/^https?:\/\//i.test(path)) return path;
  return `${window.location.origin}/${String(path).replace(/^\/+/, "")}`;
}

export default {
  data: () => ({
    open: false,
    loading: true,
    saving: false,
    slug: null,
    data: { heading: "", title: "", image: "" },
    features: defaultFeatures(),
    imageFile: null,
    imageFilePreview: "",
    contentSettingsStore,
  }),
  computed: {
    imagePreview() {
      return this.imageFilePreview || resolveUrl(this.data.image);
    },
  },
  created() {
    this.fetchData();
    contentSettingsStore.ensureLoaded();
  },
  methods: {
    onImageChange(e) {
      const file = e.target.files && e.target.files[0];
      if (!file) return;
      this.imageFile = file;
      this.imageFilePreview = URL.createObjectURL(file);
    },

    async fetchData() {
      this.loading = true;
      try {
        const res = await axios.get("product-details", {
          params: { status: "active", get_all: 1, limit: 1 },
        });
        const record = extractList(res.data)[0];
        if (record) {
          this.slug = record.slug;
          this.data = {
            heading: record.heading || "",
            title: record.title || "",
            image: record.image || "",
          };
          const parsed = parseFeatures(record.description);
          if (parsed.length) this.features = parsed;
        }
      } catch (e) {
        console.error("Failed to load product details:", e);
      } finally {
        this.loading = false;
      }
    },

    async save() {
      this.saving = true;
      try {
        let body;

        if (this.imageFile) {
          body = new FormData();
          body.append("heading", this.data.heading || "");
          body.append("title", this.data.title || "");
          body.append("description", JSON.stringify(this.features));
          body.append("image", this.imageFile);
        } else {
          body = {
            heading: this.data.heading || "",
            title: this.data.title || "",
            description: JSON.stringify(this.features),
          };
        }

        const res = this.slug
          ? await axios.post(`product-details/update/${this.slug}`, body)
          : await axios.post("product-details/store", body);

        const saved = res.data?.data;
        if (saved?.slug) this.slug = saved.slug;
        if (saved?.image) this.data.image = saved.image;
        this.imageFile = null;
        this.imageFilePreview = "";

        if (typeof window.s_alert === "function") {
          window.s_alert("Data successfully saved");
        } else {
          alert("সংরক্ষণ হয়েছে");
        }
      } catch (e) {
        console.error("Failed to save product details:", e);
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
