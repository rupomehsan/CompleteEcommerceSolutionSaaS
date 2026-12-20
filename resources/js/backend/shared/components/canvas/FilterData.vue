<template>
  <Teleport to="body">
    <Transition name="fade">
      <div v-if="show_filter_canvas" class="ui-drawer-backdrop" @click="close"></div>
    </Transition>
    <Transition name="drawer">
      <aside
        v-if="show_filter_canvas"
        class="ui-drawer data_filter"
        role="dialog"
        aria-modal="true"
        aria-labelledby="filter-drawer-title"
      >
        <header class="ui-drawer-header">
          <div>
            <h2 id="filter-drawer-title" class="ui-drawer-title">Filters</h2>
            <p class="ui-drawer-subtitle">Narrow down and sort the list.</p>
          </div>
          <button type="button" class="btn btn-ghost btn-sm btn-icon" aria-label="Close filters" @click="close">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
          </button>
        </header>

        <div class="ui-drawer-body">
          <div class="filter-fields">
            <div>
              <span class="ui-drawer-label">Created between</span>
              <div class="filter-grid">
                <div class="form-group">
                  <label for="filter_start_date">From</label>
                  <input id="filter_start_date" v-model="start_date" type="date" name="start_date" class="form-control" />
                </div>
                <div class="form-group">
                  <label for="filter_end_date">To</label>
                  <input id="filter_end_date" v-model="end_date" type="date" name="end_date" class="form-control" />
                </div>
              </div>
            </div>

            <div>
              <span class="ui-drawer-label">Sorting</span>
              <div class="filter-grid">
                <div class="form-group">
                  <label for="filter_sort_col">Sort by</label>
                  <select id="filter_sort_col" v-model="sort_by_col" class="form-select">
                    <option v-for="col in sort_by_cols" :key="col" :value="col">{{ label(col) }}</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="filter_sort_type">Order</label>
                  <select id="filter_sort_type" v-model="sort_type" class="form-select">
                    <option value="DESC">Descending</option>
                    <option value="ASC">Ascending</option>
                  </select>
                </div>
              </div>
            </div>
          </div>
        </div>

        <footer class="ui-drawer-footer">
          <button type="button" class="btn btn-light" @click="reset_filters">
            <i class="fa-solid fa-rotate-left" aria-hidden="true"></i> Reset
          </button>
          <button type="button" class="btn btn-primary" @click="applyFilters">
            <i class="fa-solid fa-check" aria-hidden="true"></i> Apply filters
          </button>
        </footer>
      </aside>
    </Transition>
  </Teleport>
</template>

<script>
import { inject, computed, watch, onBeforeUnmount } from "vue";
import { humanize } from "../../helpers/humanize";

export default {
  setup() {
    const dataStoreConstructor = inject("dataStoreConstructor");
    const store = dataStoreConstructor();

    const show_filter_canvas = computed(() => store.show_filter_canvas);
    const close = () => store.set_show_filter_canvas(false);

    const onKeydown = (event) => {
      if (event.key === "Escape") close();
    };
    watch(show_filter_canvas, (open) => {
      if (open) document.addEventListener("keydown", onKeydown);
      else document.removeEventListener("keydown", onKeydown);
    });
    onBeforeUnmount(() => document.removeEventListener("keydown", onKeydown));

    const fetchFirstPage = async () => {
      store.set_page(1);
      await store.get_all();
    };

    return {
      show_filter_canvas,
      close,
      label: (col) => (col === "id" ? "ID" : humanize(col)),
      start_date: computed({
        get: () => store.start_date,
        set: (val) => (store.start_date = val),
      }),
      end_date: computed({
        get: () => store.end_date,
        set: (val) => (store.end_date = val),
      }),
      sort_by_col: computed({
        get: () => store.sort_by_col,
        set: (val) => (store.sort_by_col = val),
      }),
      sort_type: computed({
        get: () => store.sort_type,
        set: (val) => (store.sort_type = val),
      }),
      sort_by_cols: computed(() => store.sort_by_cols || []),
      async applyFilters() {
        await fetchFirstPage();
        close();
      },
      async reset_filters() {
        store.start_date = "";
        store.end_date = "";
        store.sort_by_col = "id";
        store.sort_type = "DESC";
        await fetchFirstPage();
      },
    };
  },
};
</script>
