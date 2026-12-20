<template>
  <Teleport to="body">
    <Transition name="fade">
      <div v-if="show_details_canvas" class="ui-drawer-backdrop" @click="close"></div>
    </Transition>
    <Transition name="drawer">
      <aside
        v-if="show_details_canvas"
        class="ui-drawer is-wide quick_view"
        role="dialog"
        aria-modal="true"
        aria-labelledby="quick-view-title"
      >
        <header class="ui-drawer-header">
          <div>
            <h2 id="quick-view-title" class="ui-drawer-title">{{ title }}</h2>
            <p class="ui-drawer-subtitle">Quick view</p>
          </div>
          <button type="button" class="btn btn-ghost btn-sm btn-icon" aria-label="Close" @click="close">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
          </button>
        </header>

        <div class="ui-drawer-body">
          <img v-if="image" :src="image" alt="" class="quick-view-image" />
          <div class="kv-list">
            <div v-for="row in rows" :key="row.key" class="kv-row">
              <span class="kv-key">{{ row.label }}</span>
              <span class="kv-value">{{ row.value }}</span>
            </div>
          </div>
        </div>
      </aside>
    </Transition>
  </Teleport>
</template>

<script>
import { inject, computed, watch, onBeforeUnmount } from "vue";
import { humanize } from "../../helpers/humanize";

/** Read-only drawer for one record; fields follow the module's table_row_data. */
export default {
  setup() {
    const dataStoreConstructor = inject("dataStoreConstructor");
    const moduleSetup = inject("moduleSetup", {});
    const store = dataStoreConstructor();

    const show_details_canvas = computed(() => store.show_details_canvas);
    const item = computed(() => store.item || {});
    const close = () => store.set_show_details_canvas(false);

    const onKeydown = (event) => {
      if (event.key === "Escape") close();
    };
    watch(show_details_canvas, (open) => {
      if (open) document.addEventListener("keydown", onKeydown);
      else document.removeEventListener("keydown", onKeydown);
    });
    onBeforeUnmount(() => document.removeEventListener("keydown", onKeydown));

    const format = (value) => {
      if (value === null || value === undefined || value === "") return "—";
      if (typeof value === "object") return value.title || value.name || value.label || "—";
      return String(value).replace(/<[^>]*>/g, " ").trim() || "—";
    };

    return {
      show_details_canvas,
      close,
      title: computed(() => item.value.title || item.value.name || humanize(moduleSetup.prefix || "Record")),
      image: computed(() => item.value.image || item.value.thumbnail_image || ""),
      rows: computed(() =>
        (moduleSetup.table_row_data || Object.keys(item.value))
          .filter((key) => !/image|thumbnail/i.test(key))
          .map((key) => ({ key, label: key === "id" ? "ID" : humanize(key), value: format(item.value[key]) }))
      ),
    };
  },
};
</script>
