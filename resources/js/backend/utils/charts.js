/**
 * Chart.js setup for the admin panel.
 * - Registers only the pieces we use (smaller bundle than "chart.js/auto").
 * - Reads colours from the CSS design tokens, so charts follow the active
 *   theme and accent. ChartCanvas.vue re-reads the palette on theme change
 *   and updates charts in place (no destroy/re-create).
 */
import {
  Chart,
  ArcElement,
  BarController,
  BarElement,
  CategoryScale,
  DoughnutController,
  Filler,
  Legend,
  LinearScale,
  LineController,
  LineElement,
  PointElement,
  Tooltip,
} from "chart.js";

Chart.register(
  ArcElement,
  BarController,
  BarElement,
  CategoryScale,
  DoughnutController,
  Filler,
  Legend,
  LinearScale,
  LineController,
  LineElement,
  PointElement,
  Tooltip
);

const TONE_VARS = {
  primary: "--primary-chart-rgb",
  success: "--success-rgb",
  warning: "--warning-rgb",
  danger: "--danger-rgb",
  info: "--info-rgb",
  violet: "--violet-rgb",
  neutral: "--neutral-rgb",
};

/** Snapshot of the current theme colours, shaped for Chart.js. */
export function readPalette() {
  const styles = getComputedStyle(document.documentElement);
  const read = (name) => styles.getPropertyValue(name).trim();
  const channels = (name) => read(name).split(/[\s,/]+/).filter(Boolean).slice(0, 3).join(", ");

  const tone = (key = "primary", alpha = 1) => {
    const rgb = channels(TONE_VARS[key] || TONE_VARS.primary) || "79, 70, 229";
    return alpha >= 1 ? `rgb(${rgb})` : `rgba(${rgb}, ${alpha})`;
  };

  return {
    tone,
    text: read("--text") || "#101828",
    muted: read("--text-3") || "#667085",
    subtle: read("--text-4") || "#98a2b3",
    grid: read("--border-soft") || "#eff1f5",
    border: read("--border") || "#e5e7ed",
    surface: read("--surface") || "#ffffff",
    elevated: read("--surface-elevated") || "#ffffff",
    font: read("--font-sans") || "Inter, system-ui, sans-serif",
  };
}

/** Vertical gradient fill for area charts (scriptable backgroundColor). */
export function areaGradient(palette, toneKey = "primary", strength = 0.22) {
  return (context) => {
    const { chart } = context;
    const { ctx, chartArea } = chart;
    if (!chartArea) return palette.tone(toneKey, strength / 2);
    const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
    gradient.addColorStop(0, palette.tone(toneKey, strength));
    gradient.addColorStop(1, palette.tone(toneKey, 0));
    return gradient;
  };
}

/** Shared options: typography, tooltip and (optionally) cartesian axes. */
export function baseOptions(palette, { axes = true } = {}) {
  const options = {
    responsive: true,
    maintainAspectRatio: false,
    animation: { duration: 500, easing: "easeOutQuart" },
    interaction: { mode: "index", intersect: false },
    plugins: {
      legend: { display: false },
      tooltip: {
        backgroundColor: palette.elevated,
        titleColor: palette.text,
        bodyColor: palette.muted,
        borderColor: palette.border,
        borderWidth: 1,
        padding: 10,
        cornerRadius: 8,
        boxPadding: 4,
        usePointStyle: true,
        titleFont: { family: palette.font, size: 12, weight: "600" },
        bodyFont: { family: palette.font, size: 12 },
      },
    },
  };

  if (axes) {
    options.scales = {
      x: {
        grid: { display: false },
        border: { display: false },
        ticks: { color: palette.subtle, font: { family: palette.font, size: 11 } },
      },
      y: {
        beginAtZero: true,
        grid: { color: palette.grid, drawTicks: false },
        border: { display: false },
        ticks: {
          color: palette.subtle,
          padding: 8,
          precision: 0,
          font: { family: palette.font, size: 11 },
        },
      },
    };
  }

  return options;
}

/** Keep Chart.js global defaults in step with the theme. */
export function applyChartDefaults(palette) {
  Chart.defaults.color = palette.muted;
  Chart.defaults.borderColor = palette.grid;
  Chart.defaults.font.family = palette.font;
}

export { Chart };
