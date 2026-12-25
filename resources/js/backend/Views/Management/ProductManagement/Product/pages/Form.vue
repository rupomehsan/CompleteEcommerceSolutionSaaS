<template>
  <form class="crud-form" @submit.prevent="submitHandler">
    <page-header :title="pageTitle" :subtitle="pageSubtitle">
      <template #actions>
        <router-link
          v-if="param_id && item.slug"
          class="btn btn-light btn-sm"
          :to="{ name: `Details${setup.route_prefix}`, params: { id: item.slug } }"
        >
          <i class="fa-regular fa-eye" aria-hidden="true"></i> View
        </router-link>
        <router-link class="btn btn-light btn-sm" :to="{ name: `All${setup.route_prefix}` }">
          <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to list
        </router-link>
      </template>
    </page-header>

    <div class="card">
      <div class="card-header">
        <div>
          <h5 class="card-title">{{ singular }} information</h5>
          <p class="card-subtitle">All fields are saved together when you submit.</p>
        </div>
      </div>
      <div class="card-body">
        <div class="row">
          <template v-for="form_field in visible_fields" :key="form_field.name">
            <div v-if="form_field.section" class="col-12">
              <h6 class="mt-2 mb-1">{{ form_field.section }}</h6>
              <hr class="mt-1 mb-3" />
            </div>
            <common-input
              :label="form_field.label"
              :type="form_field.type"
              :name="form_field.name"
              :placeholder="form_field.placeholder"
              :rows="form_field.rows"
              :multiple="form_field.multiple"
              :value="form_field.value"
              :sub_fields="form_field.sub_fields"
              :data_list="form_field.data_list"
              :is_visible="form_field.is_visible"
              :class="form_field.class"
            />
          </template>
        </div>

        <!-- Lists the shop owner fills in once (Pro): open them in a new tab so this form is not lost -->
        <p v-if="has_lookups" class="text-muted small mt-1 mb-3">
          Missing one? Add a
          <template v-for="(item, i) in quick_links" :key="item.route">
            <a :href="href(item.route)" target="_blank" rel="noopener">{{ item.label }}</a><span v-if="i < quick_links.length - 1">, </span>
          </template>
          in a new tab, then
          <button type="button" class="btn btn-link btn-sm p-0 align-baseline" @click="refresh_lists">refresh the lists</button>.
        </p>

        <!-- Attribute options (size, colour …) -->
        <template v-if="has_attributes && attributes.length">
          <!-- tells the API the options were on the form, so none ticked means "remove all" -->
          <input type="hidden" name="_has_attribute_options" value="1" />
          <h6 class="mt-3 mb-1">Product attributes</h6>
          <p class="text-muted small mb-2">
            Tick the sizes and colours this product comes in. Customers choose them on the product page.
            <a :href="href('CreateAttribute')" target="_blank" rel="noopener">Add a new size or colour</a> ·
            <button type="button" class="btn btn-link btn-sm p-0 align-baseline" @click="refresh_lists">refresh</button>
          </p>
          <div class="row">
            <div v-for="attribute in attributes" :key="attribute.id" class="col-md-6 col-lg-4 mb-3">
              <fieldset class="border rounded p-3 h-100">
                <legend class="h6 d-flex justify-content-between mb-2">
                  {{ attribute.name }}
                  <small class="text-muted">{{ chosen_count(attribute) }}/{{ attribute.options.length }}</small>
                </legend>
                <div v-for="option in attribute.options" :key="option.id" class="form-check mb-1">
                  <input
                    :id="`option_${option.id}`"
                    v-model="attribute_option_ids"
                    class="form-check-input"
                    type="checkbox"
                    name="attribute_option_ids[]"
                    :value="option.id"
                  />
                  <label class="form-check-label" :for="`option_${option.id}`">
                    <span
                      v-if="option.color_code"
                      class="d-inline-block rounded-circle border align-middle"
                      :style="{ background: option.color_code, width: '14px', height: '14px' }"
                    ></span>
                    {{ option.option_value }}
                  </label>
                </div>
              </fieldset>
            </div>
          </div>
        </template>
      </div>
      <div class="card-footer form-actions">
        <span class="form-actions-hint">
          {{ param_id ? "Editing an existing record" : "Creating a new record" }}
        </span>
        <router-link class="btn btn-light" :to="{ name: `All${setup.route_prefix}` }">Cancel</router-link>
        <button type="submit" class="btn btn-primary" :disabled="submitting">
          <span v-if="submitting" class="spinner-border spinner-border-sm" aria-hidden="true"></span>
          <i v-else class="fa-solid fa-check" aria-hidden="true"></i>
          {{ param_id ? "Save changes" : `Create ${singularLower}` }}
        </button>
      </div>
    </div>
  </form>
</template>

<script>
import { mapActions, mapState } from "pinia";
import { store } from "../store";
import setup from "../setup";
import form_fields from "../setup/form_fields";
import { auth_store } from "@/GlobalStore/auth_store";
import { humanize, humanizeWords } from "@/shared/helpers/humanize";

// Pro product form: selects filled from other modules (API path, title)
const LOOKUPS = {
  brand_id: { url: "brands", title: "Brand" },
  model_id: { url: "product-models", title: "Model" },
  unit_id: { url: "units", title: "Unit" },
  warranty_id: { url: "product-warranties", title: "Warranty" },
  flag_id: { url: "flags", title: "Flag" },
};

export default {
  data: () => ({
    setup,
    form_fields,
    param_id: null,
    submitting: false,
    attributes: [],
    attribute_option_ids: [],
  }),
  created: function () {
    this.param_id = this.$route.params.id ?? null;
    this.reset_fields();
  },
  mounted: async function () {
    // Load FK select options first, then populate edit values.
    // This order guarantees data_list exists when value is set,
    // so the select component can resolve the label immediately.
    await this.loadSelectOptions();
    if (this.param_id) {
      await this.set_fields(this.param_id);
    }
  },
  methods: {
    ...mapActions(store, {
      create: "create",
      update: "update",
      details: "details",
      get_all: "get_all",
      set_only_latest_data: "set_only_latest_data",
    }),
    loadSelectOptions: async function () {
      const jobs = [];
      if (this.shows("category_id")) jobs.push(this.load_categories());
      for (const [name, look] of Object.entries(LOOKUPS)) if (this.shows(name)) jobs.push(this.load_lookup(name, look));
      if (this.has_attributes) jobs.push(this.load_attributes());
      await Promise.all(jobs);
    },
    // Fields with `packages` in form_fields only show in those packages
    shows(name) {
      const field = this.form_fields.find((f) => f.name === name);
      return Boolean(field) && (!field.packages || field.packages.includes(this.package_key));
    },
    load_categories: async function () {
      try {
        const res = await axios.get("product-categories?get_all=1&status=active");
        const categories = res.data?.data ?? [];
        const names = Object.fromEntries(categories.map((c) => [c.id, c.category_name]));
        this.form_fields.find((f) => f.name === "category_id").data_list = [
          { label: "— Select category —", value: "" },
          ...categories.map((c) => ({
            label: names[c.parent_category_id] ? `${names[c.parent_category_id]} › ${c.category_name}` : c.category_name,
            value: c.id,
          })),
        ];
      } catch (e) {
        console.warn("Failed to load categories", e);
      }
    },
    load_attributes: async function () {
      try {
        const res = await axios.get("attributes?get_all=1&status=active");
        this.attributes = (res.data?.data ?? [])
          .map((a) => ({ ...a, options: (a.options ?? []).filter((o) => o.is_active === "yes") }))
          .filter((a) => a.options.length);
      } catch (e) {
        console.warn("Failed to load attributes", e);
      }
    },
    // Brand, model, unit, warranty, flag: `{ label, value }` list for the select
    load_lookup: async function (name, look) {
      try {
        const res = await axios.get(`${look.url}?get_all=1&status=active`);
        const rows = res.data?.data ?? [];
        const field = this.form_fields.find((f) => f.name === name);
        field.data_list = [{ label: `— Select ${look.title.toLowerCase()} —`, value: "" }, ...rows.map((r) => ({ label: r.name, value: r.id }))];
      } catch (e) {
        console.warn(`Failed to load ${look.title}`, e);
      }
    },
    refresh_lists: async function () {
      const keep = Object.fromEntries(this.form_fields.map((f) => [f.name, f.value]));
      await this.loadSelectOptions();
      this.form_fields.forEach((f) => (f.value = keep[f.name]));
    },
    href(route) {
      return this.$router.resolve({ name: route }).href;
    },
    chosen_count(attribute) {
      return attribute.options.filter((o) => this.attribute_option_ids.includes(o.id)).length;
    },
    reset_fields: function () {
      this.form_fields.forEach((item) => {
        item.value = item.name === "is_featured" ? "0" : item.default ?? "";
      });
    },
    set_fields: async function (id) {
      this.param_id = id;
      await this.details(id);
      this.attribute_option_ids = (this.item?.attribute_options ?? []).map((o) => o.id);
      if (this.item) {
        this.form_fields.forEach((field, index) => {
          Object.entries(this.item).forEach(([key, val]) => {
            if (field.name == key) {
              // FK select fields: API returns the relation object instead of the raw ID.
              // Extract .id so the select component can match it against data_list values.
              if (
                field.type === "select" &&
                field.api_end_point &&
                typeof val === "object" &&
                val !== null &&
                val.id !== undefined
              ) {
                this.form_fields[index].value = val.id;
              } else if (field.default !== undefined) {
                // Yes/No switches arrive as 0/1 (or true/false)
                this.form_fields[index].value = val ? "1" : "0";
              } else if (field.lookup) {
                this.form_fields[index].value = val ?? "";
              } else {
                this.form_fields[index].value = val;
              }
            }

            // Rich-text fields: push the value into Summernote once it is ready
            // (until then TextEditor sets it itself when it finishes loading)
            if ((field.type === "textarea" || field.type === "editor") && field.name == key) {
              const $editor = $(`#${field.name}`);
              if ($editor.next(".note-editor").length) $editor.summernote("code", val ?? "");
            }
          });
        });
      }
    },

    syncEditors: function () {
      // Flush Summernote content into the hidden textarea for every editor field
      // so new FormData(form) captures the typed content at submit time.
      this.form_fields.forEach((field) => {
        if (field.type === "textarea" || field.type === "editor") {
          try {
            const content = $(`#${field.name}`).summernote("code");
            const el = document.getElementById(field.name);
            if (el) el.value = content;
          } catch (_) {}
        }
      });
    },
    submitHandler: async function ($event) {
      if (this.submitting) return;
      this.submitting = true;
      this.set_only_latest_data(true);
      this.syncEditors();
      try {
        if (this.param_id) {
          let response = await this.update($event);
          if ([200, 201].includes(response.status)) {
            window.s_alert("Data successfully updated");
            this.$router.push({ name: `Details${this.setup.route_prefix}` });
          }
        } else {
          let response = await this.create($event);
          if ([200, 201].includes(response.status)) {
            window.s_alert("Data Successfully Created");
            this.$router.push({ name: `All${this.setup.route_prefix}` });
          }
        }
      } finally {
        this.submitting = false;
      }
    },
  },

  computed: {
    ...mapState(store, {
      item: "item",
    }),
    ...mapState(auth_store, ["auth_info", "has_permission"]),
    package_key() {
      return this.auth_info?.package?.key;
    },
    visible_fields() {
      return this.form_fields.filter((field) => !field.packages || field.packages.includes(this.package_key));
    },
    has_lookups() {
      return this.visible_fields.some((f) => f.lookup);
    },
    quick_links() {
      return [
        { route: "CreateBrand", label: "brand" },
        { route: "CreateProductModel", label: "model" },
        { route: "CreateUnit", label: "unit" },
        { route: "CreateProductWarranty", label: "warranty" },
        { route: "CreateFlag", label: "flag" },
        { route: "CreateProductCategory", label: "category" },
      ];
    },
    has_attributes() {
      return this.has_permission("attribute-view");
    },
    singular() {
      return humanize(this.setup.prefix);
    },
    singularLower() {
      return this.singular.toLowerCase();
    },
    pageTitle() {
      return humanizeWords(this.param_id ? this.setup.edit_page_title : this.setup.create_page_title);
    },
    pageSubtitle() {
      return this.param_id
        ? `Update the ${this.singularLower} and save your changes.`
        : `Fill in the details to create a new ${this.singularLower}.`;
    },
  },
};
</script>

<style scoped></style>
