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
          <template v-for="(form_field, index) in form_fields" v-bind:key="index">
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
              :onchange="place_changed"
            />
          </template>
        </div>
        <p class="text-muted small mt-1 mb-0">
          Leave district or station empty to cover the whole division or district. At checkout the most specific area wins,
          so "Dhaka › Dhaka" is used for Dhaka city and an area with nothing chosen covers everywhere else.
          Add places under Configuration → Division / District / Station.
        </p>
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
import { humanize, humanizeWords } from "@/shared/helpers/humanize";

export default {
  data: () => ({
    setup,
    form_fields,
    param_id: null,
    submitting: false,
    places: [],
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
    // Division > district > station come from the Configuration modules; the names are what is stored
    load_places: async function () {
      try {
        this.places = (await axios.get("delivery-areas/places")).data?.data ?? [];
      } catch (e) {
        console.warn("Failed to load places", e);
      }
      this.fill_place_lists();
    },
    field_of(name) {
      return this.form_fields.find((f) => f.name === name);
    },
    fill_place_lists() {
      const list = (names) => [{ label: "— Any —", value: "" }, ...names.map((n) => ({ label: n, value: n }))];
      const division = this.places.find((d) => d.name === this.field_of("division").value);
      const district = division?.districts.find((d) => d.name === this.field_of("district").value);
      this.field_of("division").data_list = list(this.places.map((d) => d.name));
      this.field_of("district").data_list = list(division ? division.districts.map((d) => d.name) : []);
      this.field_of("thana").data_list = list(district ? district.stations.map((s) => s.name) : []);
    },
    place_changed(event) {
      const { name, value } = event.target;
      if (!["division", "district"].includes(name)) return;
      this.field_of(name).value = value;
      // a new division clears the district and station below it; a new district clears the station
      if (name === "division") this.field_of("district").value = "";
      this.field_of("thana").value = "";
      this.fill_place_lists();
    },
    loadSelectOptions: async function () {
      await this.load_places();
      for (const field of this.form_fields) {
        if (field.type === "select" && field.api_end_point) {
          try {
            const res = await axios.get(
              `${field.api_end_point}?get_all=1&status=active`
            );
            const items = res.data?.data ?? [];
            field.data_list = items.map((item) => ({
              label: item.name || item.title || item.label || String(item.id),
              value: item.id,
            }));
          } catch (e) {
            console.warn(`Failed to load options for [${field.name}]`, e);
          }
        }
      }
    },
    reset_fields: function () {
      this.form_fields.forEach((item) => {
        item.value = "";
      });
    },
    set_fields: async function (id) {
      this.param_id = id;
      await this.details(id);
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
        this.fill_place_lists();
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
