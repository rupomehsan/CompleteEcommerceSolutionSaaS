<template>
  <div class="card wcm-card mb-3" :class="{ open }">
    <div class="card-header d-flex justify-content-between align-items-center wcm-card-head" @click="open = !open">
      <h6 class="mb-0">প্রোডাক্ট ইমেজ গ্যালারি (Product Image Gallery)</h6>
      <div class="wcm-head-actions">
        <label class="wcm-switch" @click.stop>
          <input
            type="checkbox"
            :checked="contentSettingsStore.isActive('product_gallery')"
            @change="contentSettingsStore.setActive('product_gallery', $event.target.checked)"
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
          <label class="wcm-list-label">গ্যালারি আইটেম</label>

          <div v-for="(item, idx) in items" :key="idx" class="wcm-gitem-row">
            <div class="wcm-upload-tile wcm-gitem-tile">
              <img v-if="itemPreview(item)" :src="itemPreview(item)" alt="" />
              <div v-else class="wcm-upload-plus"><i class="zmdi zmdi-plus"></i></div>
              <input type="file" accept="image/*" class="wcm-upload-input" @change="onItemImageChange(idx, $event)" />
            </div>

            <div class="wcm-gitem-fields">
              <input type="text" class="form-control" placeholder="ট্যাগ টেক্সট" v-model="item.tag_text" />
              <input type="text" class="form-control" placeholder="প্রোডাক্ট কোড" v-model="item.product_code" />
            </div>

            <button type="button" class="btn btn-outline-danger btn-sm wcm-remove-btn" @click="items.splice(idx, 1)">
              <i class="zmdi zmdi-close"></i>
            </button>
          </div>

          <button type="button" class="btn btn-outline-secondary btn-sm" @click="addItem">
            <i class="zmdi zmdi-plus"></i> নতুন আইটেম যোগ করুন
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

function parseItems(raw) {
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

function blankItem() {
  return { image: "", tag_text: "", product_code: "", imageFile: null, imageFilePreview: "" };
}

export default {
  data: () => ({
    open: false,
    loading: true,
    saving: false,
    slug: null,
    items: [],
    contentSettingsStore,
  }),
  created() {
    this.fetchData();
    contentSettingsStore.ensureLoaded();
  },
  methods: {
    itemPreview(item) {
      return item.imageFilePreview || resolveUrl(item.image);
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

    async fetchData() {
      this.loading = true;
      try {
        const res = await axios.get("product-galleries", {
          params: { status: "active", get_all: 1, limit: 1 },
        });
        const record = extractList(res.data)[0];
        if (record) {
          this.slug = record.slug;
          const parsed = parseItems(record.images);
          this.items = parsed.map((it) => ({
            image: it.image || "",
            tag_text: it.tag_text || "",
            product_code: it.product_code || "",
            imageFile: null,
            imageFilePreview: "",
          }));

          // Migrate legacy single tag_text/product_code/image columns into
          // the new list the first time this card loads with an empty list.
          if (this.items.length === 0 && (record.tag_text || record.product_code || record.image)) {
            this.items.push({
              image: record.image || "",
              tag_text: record.tag_text || "",
              product_code: record.product_code || "",
              imageFile: null,
              imageFilePreview: "",
            });
          }
        }
        if (this.items.length === 0) this.items.push(blankItem());
      } catch (e) {
        console.error("Failed to load product gallery settings:", e);
      } finally {
        this.loading = false;
      }
    },

    async save() {
      this.saving = true;
      try {
        const body = new FormData();
        const itemsMeta = this.items.map((item) => ({
          image: item.imageFile ? null : item.image || null,
          tag_text: item.tag_text || "",
          product_code: item.product_code || "",
        }));
        body.append("items", JSON.stringify(itemsMeta));
        this.items.forEach((item, idx) => {
          if (item.imageFile) body.append(`item_image_${idx}`, item.imageFile);
        });

        const res = this.slug
          ? await axios.post(`product-galleries/update/${this.slug}`, body)
          : await axios.post("product-galleries/store", body);

        const saved = res.data?.data;
        if (saved?.slug) this.slug = saved.slug;
        if (saved?.images !== undefined) {
          const parsed = parseItems(saved.images);
          this.items = parsed.map((it) => ({
            image: it.image || "",
            tag_text: it.tag_text || "",
            product_code: it.product_code || "",
            imageFile: null,
            imageFilePreview: "",
          }));
        }

        if (typeof window.s_alert === "function") {
          window.s_alert("Data successfully saved");
        } else {
          alert("সংরক্ষণ হয়েছে");
        }
      } catch (e) {
        console.error("Failed to save product gallery settings:", e);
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
