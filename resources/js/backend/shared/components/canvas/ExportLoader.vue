<template>
  <Teleport to="body">
    <Transition name="fade">
      <div v-if="active" class="loader-card" role="status" aria-live="polite">
        <div class="loader-card-head">
          <span><i class="fa-solid fa-file-csv" aria-hidden="true"></i> Preparing export…</span>
          <span>{{ value }}%</span>
        </div>
        <div class="progress">
          <div
            class="progress-bar"
            role="progressbar"
            :style="{ width: value + '%' }"
            :aria-valuenow="value"
            aria-valuemin="0"
            aria-valuemax="100"
          ></div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script>
import { inject, computed } from "vue";
import { exportProgress } from "../../helpers/export_progress";

/** CSV export progress (driven by shared/helpers/export_progress.js or store.is_exporting). */
export default {
  setup() {
    const dataStoreConstructor = inject("dataStoreConstructor", null);
    const store = dataStoreConstructor ? dataStoreConstructor() : null;

    return {
      active: computed(() => exportProgress.active || Boolean(store?.is_exporting)),
      value: computed(() => (exportProgress.active ? exportProgress.value : Number(store?.export_progress || 0))),
    };
  },
};
</script>
