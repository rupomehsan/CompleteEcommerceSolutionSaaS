<template>
  <input
    class="form-check-input"
    type="checkbox"
    :checked="isSelected"
    aria-label="Select row"
    @change="toggleSelect(data, $event)"
  />
</template>

<script>
import { inject } from "vue";

export default {
  props: ["data"],
  setup() {
    const dataStoreConstructor = inject("dataStoreConstructor");
    return { dataStoreConstructor };
  },
  computed: {
    isSelected() {
      if (!this.dataStoreConstructor) return false;
      const store = this.dataStoreConstructor();
      return Array.isArray(store.selected) && store.selected.some((i) => i.id === this.data.id);
    },
  },
  methods: {
    toggleSelect(data, event) {
      const store = this.dataStoreConstructor();
      if (event.target.checked) {
        if (!store.selected.find((i) => i.id === data.id)) store.selected.push(data);
      } else {
        const index = store.selected.findIndex((i) => i.id === data.id);
        if (index > -1) store.selected.splice(index, 1);
      }
    },
  },
};
</script>
