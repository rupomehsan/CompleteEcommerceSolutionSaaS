<template>
  <component
    :is="to ? 'router-link' : 'div'"
    :to="to || undefined"
    class="stat-card"
    :class="`tone-${tone}`"
  >
    <div class="stat-card-head">
      <span class="stat-card-label">{{ label }}</span>
      <span class="icon-tile is-sm" :class="`tone-${tone}`">
        <i :class="icon" aria-hidden="true"></i>
      </span>
    </div>

    <div class="stat-card-body">
      <span v-if="loading" class="skeleton" style="width: 96px; height: 28px"></span>
      <span v-else class="stat-card-value">{{ displayValue }}</span>
      <spark-line v-if="!loading && spark && spark.length > 1" :data="spark" class="stat-card-spark" />
    </div>

    <div class="stat-card-foot">
      <span v-if="loading" class="skeleton" style="width: 140px"></span>
      <template v-else>
        <span v-if="trend" class="trend" :class="trend.className">
          <i :class="trend.icon" aria-hidden="true"></i>{{ trend.text }}
        </span>
        <span v-if="hint">{{ hint }}</span>
      </template>
    </div>
  </component>
</template>

<script>
import SparkLine from "./SparkLine.vue";

/**
 * KPI card.
 *   <stat-card label="Users" :value="1280" icon="fa-solid fa-users" tone="primary"
 *              :change="12.4" hint="vs previous 30 days" :spark="[3,5,4,8]" :to="{ name: 'AllUser' }" />
 * `change` is a percentage (number) or null. `changeText` overrides the badge text.
 */
export default {
  name: "StatCard",
  components: { SparkLine },
  props: {
    label: { type: String, required: true },
    value: { type: [Number, String], default: 0 },
    icon: { type: String, default: "fa-solid fa-chart-simple" },
    tone: { type: String, default: "primary" },
    change: { type: Number, default: null },
    changeText: { type: String, default: "" },
    hint: { type: String, default: "" },
    spark: { type: Array, default: () => [] },
    to: { type: [Object, String], default: null },
    loading: { type: Boolean, default: false },
    format: { type: String, default: "number" },
  },
  computed: {
    displayValue() {
      const n = Number(this.value);
      if (this.value === null || this.value === "" || Number.isNaN(n)) return this.value ?? "—";
      if (this.format === "compact") {
        return new Intl.NumberFormat(undefined, { notation: "compact", maximumFractionDigits: 1 }).format(n);
      }
      if (this.format === "percent") return `${n.toFixed(1)}%`;
      return new Intl.NumberFormat().format(n);
    },
    trend() {
      if (this.changeText) {
        const up = this.changeText.trim().startsWith("+");
        return {
          className: up ? "is-up" : "is-flat",
          icon: up ? "fa-solid fa-arrow-trend-up" : "fa-solid fa-minus",
          text: this.changeText,
        };
      }
      if (this.change === null || Number.isNaN(this.change)) return null;
      const rounded = Math.round(this.change * 10) / 10;
      if (rounded > 0) return { className: "is-up", icon: "fa-solid fa-arrow-trend-up", text: `${rounded}%` };
      if (rounded < 0) return { className: "is-down", icon: "fa-solid fa-arrow-trend-down", text: `${Math.abs(rounded)}%` };
      return { className: "is-flat", icon: "fa-solid fa-minus", text: "0%" };
    },
  },
};
</script>

<style scoped>
.stat-card-spark {
  color: var(--tone-fg);
  margin-bottom: 2px;
}
</style>
