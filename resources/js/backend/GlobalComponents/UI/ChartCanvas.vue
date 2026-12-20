<template>
  <div class="chart-canvas" :style="{ height }">
    <canvas ref="canvas" role="img" :aria-label="label"></canvas>
  </div>
</template>

<script>
import { Chart, applyChartDefaults, readPalette } from "@/utils/charts";
import { resolvedTheme, theme } from "@/utils/theme";

/**
 * Theme-aware Chart.js wrapper.
 *
 *   <chart-canvas :config="buildChart" :deps="trend" height="300px" label="Signups per month" />
 *
 * `config(palette)` returns a Chart.js config ({ type, data, options }).
 * It is called again when `deps` change (animated) and when the theme or
 * accent changes (instant, in place — the chart is never re-created).
 */
export default {
  name: "ChartCanvas",
  props: {
    config: { type: Function, required: true },
    deps: { type: [Object, Array, String, Number, Boolean], default: null },
    height: { type: String, default: "300px" },
    label: { type: String, default: "Chart" },
  },
  watch: {
    deps: {
      deep: true,
      handler() {
        this.refresh(true);
      },
    },
  },
  mounted() {
    this.render();
    this.stopThemeWatch = this.$watch(
      () => [resolvedTheme.value, theme.accent],
      () => this.refresh(false)
    );
  },
  beforeUnmount() {
    this.stopThemeWatch?.();
    this.chart?.destroy();
    this.chart = null;
  },
  methods: {
    build() {
      const palette = readPalette();
      applyChartDefaults(palette);
      const config = this.config(palette) || {};
      const data = config.data || {};
      // Plain copies: Chart.js must never receive Vue reactive proxies.
      return {
        ...config,
        data: {
          ...data,
          labels: Array.from(data.labels || []),
          datasets: (data.datasets || []).map((set) => ({ ...set, data: Array.from(set.data || []) })),
        },
      };
    },

    render() {
      if (!this.$refs.canvas) return;
      this.chart = new Chart(this.$refs.canvas, this.build());
    },

    refresh(animate) {
      if (!this.chart) {
        this.render();
        return;
      }
      const next = this.build();
      const chart = this.chart;
      chart.options = next.options || {};
      chart.data.labels = next.data.labels;
      next.data.datasets.forEach((set, index) => {
        if (chart.data.datasets[index]) Object.assign(chart.data.datasets[index], set);
        else chart.data.datasets.push(set);
      });
      chart.data.datasets.length = next.data.datasets.length;
      chart.update(animate ? undefined : "none");
    },
  },
};
</script>

<style scoped>
.chart-canvas {
  position: relative;
  width: 100%;
}
</style>
