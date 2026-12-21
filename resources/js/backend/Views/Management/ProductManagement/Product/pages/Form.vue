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

        <!-- Attribute options (size, colour …) -->
        <template v-if="has_attributes && attributes.length">
          <!-- tells the API the options were on the form, so none ticked means "remove all" -->
          <input type="hidden" name="_has_attribute_options" value="1" />
          <h6 class="mt-3 mb-2">Product attributes</h6>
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
    chosen_count(attribute) {
      return attribute.options.filter((o) => this.attribute_option_ids.includes(o.id)).length;
    },
    reset_fields: function () {
      this.form_fields.forEach((item) => {
        item.value = item.name === "is_featured" ? "0" : "";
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
              } else {
                this.form_fields[index].value = val;
              }
            }

            if (field.name == "description" && key == "description") {
              $("#description").summernote("code", val);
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
