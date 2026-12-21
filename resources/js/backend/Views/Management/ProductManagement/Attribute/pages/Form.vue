<template>
  <div class="crud-form">
    <form @submit.prevent="submitHandler">
      <page-header :title="param_id ? 'Edit attribute' : 'Create attribute'" subtitle="Options such as sizes or colours that customers choose from.">
        <template #actions>
          <router-link
            v-if="param_id && item?.slug"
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
        <!-- Body -->
        <div class="card-body">

          <!-- Standard fields -->
          <div class="row">
            <!-- Name -->
            <div class="col-md-8">
              <div class="form-group">
                <label>Attribute Name <span class="text-danger">*</span></label>
                <input
                  type="text"
                  name="name"
                  v-model="form.name"
                  class="form-control"
                  placeholder="e.g. Color, Size, Material"
                  required
                />
              </div>
            </div>
            <!-- Is Active -->
            <div class="col-md-4">
              <div class="form-group">
                <label>Is Active</label>
                <select name="is_active" v-model="form.is_active" class="form-control">
                  <option value="yes">Yes</option>
                  <option value="no">No</option>
                </select>
              </div>
            </div>
            <!-- Description -->
            <div class="col-md-9">
              <div class="form-group">
                <label>Description</label>
                <textarea
                  name="description"
                  v-model="form.description"
                  class="form-control"
                  rows="2"
                  placeholder="Brief description of this attribute group"
                ></textarea>
              </div>
            </div>
            <!-- Display Order -->
            <div class="col-md-3">
              <div class="form-group">
                <label>Display Order</label>
                <input
                  type="number"
                  name="display_order"
                  v-model="form.display_order"
                  class="form-control"
                  placeholder="1"
                  min="0"
                />
              </div>
            </div>
          </div>

          <!-- ── Options Repeater ── -->
          <div class="mt-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h6 class="mb-0 font-weight-bold">
                <i class="fa fa-tags mr-1 text-primary"></i>
                Attribute Options
                <span class="badge badge-secondary ml-1">{{ form.options.length }}</span>
              </h6>
              <button type="button" class="btn btn-sm btn-primary" @click="addOption">
                <i class="fa fa-plus mr-1"></i> Add Option
              </button>
            </div>

            <div class="table-responsive">
              <table class="table table-bordered table-sm mb-0">
                <thead class="thead-light">
                  <tr>
                    <th style="width:5%">#</th>
                    <th style="width:35%">Option Value <span class="text-danger">*</span></th>
                    <th style="width:22%">Color Code</th>
                    <th style="width:13%">Preview</th>
                    <th style="width:15%">Active</th>
                    <th style="width:10%"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(opt, index) in form.options" :key="index">
                    <td class="text-center align-middle text-muted small">{{ index + 1 }}</td>

                    <td>
                      <!-- hidden id for edit mode -->
                      <input v-if="opt.id" :name="`options[${index}][id]`" type="hidden" :value="opt.id" />
                      <input
                        :name="`options[${index}][option_value]`"
                        v-model="opt.option_value"
                        type="text"
                        class="form-control form-control-sm"
                        placeholder="e.g. Red, Small, Cotton"
                        required
                      />
                    </td>

                    <td>
                      <div class="input-group input-group-sm">
                        <input
                          :name="`options[${index}][color_code]`"
                          v-model="opt.color_code"
                          type="text"
                          class="form-control form-control-sm"
                          placeholder="#RRGGBB"
                          maxlength="50"
                        />
                        <div class="input-group-append">
                          <label class="input-group-text p-0" style="cursor:pointer">
                            <input
                              type="color"
                              style="width:32px;height:32px;border:none;padding:2px;cursor:pointer"
                              :value="opt.color_code || '#ffffff'"
                              @input="opt.color_code = $event.target.value"
                            />
                          </label>
                        </div>
                      </div>
                    </td>

                    <td class="text-center align-middle">
                      <span
                        v-if="opt.color_code"
                        class="d-inline-block rounded border"
                        :style="{ background: opt.color_code, width: '36px', height: '24px', display: 'inline-block' }"
                        :title="opt.color_code"
                      ></span>
                      <span v-else class="text-muted">—</span>
                    </td>

                    <td>
                      <select
                        :name="`options[${index}][is_active]`"
                        v-model="opt.is_active"
                        class="form-control form-control-sm"
                      >
                        <option value="yes">Yes</option>
                        <option value="no">No</option>
                      </select>
                    </td>

                    <td class="text-center align-middle">
                      <button
                        type="button"
                        class="btn btn-sm btn-outline-danger"
                        @click="removeOption(index)"
                        title="Remove option"
                      ><i class="fa fa-times"></i></button>
                    </td>
                  </tr>

                  <tr v-if="form.options.length === 0">
                    <td colspan="6" class="text-center text-muted py-4">
                      <i class="fa fa-info-circle mr-1"></i>
                      No options yet. Click <strong>Add Option</strong> to begin.
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="card-footer form-actions">
          <router-link class="btn btn-light" :to="{ name: `All${setup.route_prefix}` }">Cancel</router-link>
          <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-check" aria-hidden="true"></i> {{ param_id ? "Save changes" : "Create attribute" }}
          </button>
        </div>

      </div>
    </form>
  </div>
</template>

<script>
import { mapActions, mapState } from "pinia";
import { store } from "../store";
import setup from "../setup";

export default {
  data: () => ({
    setup,
    param_id: null,
    form: {
      name: "",
      description: "",
      display_order: 1,
      is_active: "yes",
      options: [],
    },
  }),

  created: async function () {
    let id = (this.param_id = this.$route.params.id);
    if (id) {
      await this.set_fields(id);
    }
  },

  methods: {
    ...mapActions(store, {
      create: "create",
      update: "update",
      details: "details",
      set_only_latest_data: "set_only_latest_data",
    }),

    addOption() {
      this.form.options.push({ id: null, option_value: "", color_code: "", is_active: "yes" });
    },

    removeOption(index) {
      this.form.options.splice(index, 1);
    },

    set_fields: async function (id) {
      await this.details(id);
      if (this.item) {
        this.form.name         = this.item.name         ?? "";
        this.form.description  = this.item.description  ?? "";
        this.form.display_order = this.item.display_order ?? 1;
        this.form.is_active    = this.item.is_active    ?? "yes";
        this.form.options = (this.item.options ?? []).map((o) => ({
          id:           o.id,
          option_value: o.option_value ?? "",
          color_code:   o.color_code   ?? "",
          is_active:    o.is_active    ?? "yes",
        }));
      }
    },

    submitHandler: async function ($event) {
      this.set_only_latest_data(true);
      if (this.param_id) {
        let response = await this.update($event);
        if ([200, 201].includes(response?.status)) {
          window.s_alert("Data successfully updated");
          this.$router.push({
            name: `Details${this.setup.route_prefix}`,
            params: { id: this.item.slug },
          });
        }
      } else {
        let response = await this.create($event);
        if ([200, 201].includes(response?.status)) {
          window.s_alert("Data Successfully Created");
          this.$router.push({ name: `All${this.setup.route_prefix}` });
        }
      }
    },
  },

  computed: {
    ...mapState(store, { item: "item" }),
  },
};
</script>

<style scoped>
.table td,
.table th {
  vertical-align: middle;
}
</style>
