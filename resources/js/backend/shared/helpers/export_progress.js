import { reactive } from "vue";

/**
 * Progress of a running CSV export, rendered by shared/components/canvas/ExportLoader.vue.
 * The export helpers call the window.* hooks below (kept for backwards compatibility).
 */
export const exportProgress = reactive({
  active: false,
  value: 0,
});

export function startExportProgress() {
  exportProgress.active = true;
  exportProgress.value = 5;
}

export function updateExportProgress(progress) {
  const value = Math.round(Number(progress) || 0);
  exportProgress.value = Math.max(0, Math.min(100, value));
}

export function stopExportProgress() {
  exportProgress.active = false;
  exportProgress.value = 0;
}

window.start_loader = startExportProgress;
window.update_loader = updateExportProgress;
window.remove_loader = stopExportProgress;
