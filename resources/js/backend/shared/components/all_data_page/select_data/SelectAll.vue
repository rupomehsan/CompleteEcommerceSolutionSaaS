<template>
  <input
    ref="box"
    class="form-check-input select_all_checkbox"
    type="checkbox"
    :checked="allSelected"
    :disabled="!rows.length"
    aria-label="Select all rows on this page"
    @change="selectAllItems"
  />
</template>

<script>
import { inject } from "vue";

export default {
  setup() {
    const dataStoreConstructor = inject("dataStoreConstructor");
    return { dataStoreConstructor };
  },
  computed: {
    store() {
      return this.dataStoreConstructor();
    },
    rows() {
      return Array.isArray(this.store.all?.data) ? this.store.all.data : [];
    },
    selectedOnPage() {
      const selected = this.store.selected || [];
      return this.rows.filter((row) => selected.some((s) => s.id === row.id)).length;
    },
    allSelected() {
      return this.rows.length > 0 && this.selectedOnPage === this.rows.length;
    },
    someSelected() {
      return this.selectedOnPage > 0 && !this.allSelected;
    },
  },
  watch: {
    someSelected: {
      immediate: true,
      handler(value) {
        this.$nextTick(() => {
          if (this.$refs.box) this.$refs.box.indeterminate = value;
        });
      },
    },
  },
  methods: {
    selectAllItems(event) {
      const store = this.store;
      if (event.target.checked) {
        const fresh = this.rows.filter((row) => !store.selected.some((s) => s.id === row.id));
        store.selected.push(...fresh);
      } else {
        const ids = new Set(this.rows.map((row) => row.id));
        const keep = store.selected.filter((s) => !ids.has(s.id));
        store.selected.splice(0, store.selected.length, ...keep);
      }
    },
  },
};
</script>
