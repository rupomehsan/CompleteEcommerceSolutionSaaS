<template>
  <svg
    class="sparkline"
    :width="width"
    :height="height"
    :viewBox="`0 0 ${width} ${height}`"
    aria-hidden="true"
    focusable="false"
  >
    <defs>
      <linearGradient :id="gradientId" x1="0" x2="0" y1="0" y2="1">
        <stop offset="0%" stop-color="currentColor" stop-opacity="0.22" />
        <stop offset="100%" stop-color="currentColor" stop-opacity="0" />
      </linearGradient>
    </defs>
    <path v-if="paths.area" :d="paths.area" :fill="`url(#${gradientId})`" />
    <path
      v-if="paths.line"
      :d="paths.line"
      fill="none"
      stroke="currentColor"
      stroke-width="1.75"
      stroke-linecap="round"
      stroke-linejoin="round"
    />
  </svg>
</template>

<script>
/**
 * Tiny dependency-free trend line. Colour comes from `currentColor`, so wrap
 * it in an element with a colour (e.g. a .tone-* class).
 */
let uid = 0;

// Catmull-Rom smoothing with control points clamped to each segment's range,
// so the line never overshoots (no dips below a zero baseline).
function smooth(points) {
  let d = `M${points[0][0]},${points[0][1]}`;
  for (let i = 0; i < points.length - 1; i += 1) {
    const [x0, y0] = points[Math.max(0, i - 1)];
    const [x1, y1] = points[i];
    const [x2, y2] = points[i + 1];
    const [x3, y3] = points[Math.min(points.length - 1, i + 2)];
    const t = 0.18;
    const lo = Math.min(y1, y2);
    const hi = Math.max(y1, y2);
    const clamp = (v) => Math.min(hi, Math.max(lo, v));
    const c1x = x1 + (x2 - x0) * t;
    const c1y = clamp(y1 + (y2 - y0) * t);
    const c2x = x2 - (x3 - x1) * t;
    const c2y = clamp(y2 - (y3 - y1) * t);
    d += ` C${c1x.toFixed(2)},${c1y.toFixed(2)} ${c2x.toFixed(2)},${c2y.toFixed(2)} ${x2.toFixed(2)},${y2.toFixed(2)}`;
  }
  return d;
}

export default {
  name: "SparkLine",
  props: {
    data: { type: Array, default: () => [] },
    width: { type: Number, default: 96 },
    height: { type: Number, default: 34 },
  },
  data: () => ({ gradientId: `spark-${++uid}` }),
  computed: {
    paths() {
      const values = this.data.map((v) => Number(v) || 0);
      if (values.length < 2) return { line: "", area: "" };
      const pad = 3;
      const min = Math.min(...values);
      const max = Math.max(...values);
      const range = max - min || 1;
      const stepX = (this.width - pad * 2) / (values.length - 1);
      const points = values.map((v, i) => [
        pad + i * stepX,
        max === min ? this.height / 2 : this.height - pad - ((v - min) / range) * (this.height - pad * 2),
      ]);
      const line = smooth(points);
      const last = points[points.length - 1];
      const area = `${line} L${last[0].toFixed(2)},${this.height} L${points[0][0].toFixed(2)},${this.height} Z`;
      return { line, area };
    },
  },
};
</script>
