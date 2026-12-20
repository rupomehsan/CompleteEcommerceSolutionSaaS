<template>
  <div class="dashboard">
    <page-header :title="greeting" subtitle="Here's what's happening across your workspace.">
      <template #actions>
        <span class="chip"><i class="fa-regular fa-calendar" aria-hidden="true"></i>{{ today }}</span>
        <button type="button" class="btn btn-light btn-sm" :disabled="loading" @click="load">
          <i class="fa-solid fa-rotate-right" :class="{ 'fa-spin': loading }" aria-hidden="true"></i>
          Refresh
        </button>
        <router-link v-if="canSee('user-create', 'CreateUser')" :to="{ name: 'CreateUser' }" class="btn btn-primary btn-sm">
          <i class="fa-solid fa-plus" aria-hidden="true"></i> New user
        </router-link>
      </template>
    </page-header>

    <div v-if="error" class="alert alert-danger">
      <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
      <span>Dashboard data couldn't be loaded.</span>
      <button type="button" class="btn btn-link btn-xs ms-auto" @click="load">Try again</button>
    </div>

    <!-- KPIs -->
    <section class="dash-kpis" aria-label="Key metrics">
      <stat-card
        v-for="card in statCards"
        :key="card.key"
        :label="card.label"
        :icon="card.icon"
        :tone="card.tone"
        :value="card.value"
        :change="card.change"
        :change-text="card.changeText"
        hint="vs previous 30 days"
        :spark="card.spark"
        :to="card.to"
        :loading="loading && !loaded"
      />
    </section>

    <!-- Growth + status -->
    <div class="dash-row">
      <div class="card">
        <div class="card-header">
          <div>
            <h5 class="card-title">Growth</h5>
            <p class="card-subtitle">New records per month, last 12 months</p>
          </div>
          <div class="dash-legend">
            <span v-for="series in trendSeries" :key="series.key" class="dash-legend-item" :class="`tone-${series.tone}`">
              <span class="dash-legend-dot"></span>{{ series.label }}
              <strong>{{ formatNumber(series.total) }}</strong>
            </span>
          </div>
        </div>
        <div class="card-body">
          <div v-if="loading && !loaded" class="skeleton" style="height: 300px"></div>
          <empty-state
            v-else-if="!trendSeries.length"
            icon="fa-solid fa-chart-line"
            title="No trend data yet"
            text="Monthly activity appears here once records are created."
          />
          <chart-canvas v-else :config="trendChart" :deps="trendDeps" height="300px" label="New records per month" />
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <div>
            <h5 class="card-title">User status</h5>
            <p class="card-subtitle">Accounts by state</p>
          </div>
          <router-link v-if="canSee('user-view', 'AllUser')" :to="{ name: 'AllUser' }" class="btn btn-ghost btn-xs">
            View users
          </router-link>
        </div>
        <div class="card-body">
          <div v-if="loading && !loaded" class="skeleton" style="height: 220px"></div>
          <template v-else>
            <div class="dash-donut">
              <chart-canvas :config="statusChart" :deps="userStatus" height="210px" label="Users by status" />
              <div class="dash-donut-center">
                <strong>{{ formatNumber(userStatusTotal) }}</strong>
                <span>Users</span>
              </div>
            </div>
            <ul class="dash-status-list">
              <li v-for="row in userStatusRows" :key="row.key" :class="`tone-${row.tone}`">
                <span class="dash-legend-dot"></span>
                <span class="dash-status-label">{{ row.label }}</span>
                <span class="dash-status-value">{{ formatNumber(row.value) }}</span>
                <span class="dash-status-share">{{ row.share }}%</span>
              </li>
            </ul>
          </template>
        </div>
      </div>
    </div>

    <!-- Recent users + side panels -->
    <div class="dash-row">
      <div class="card">
        <div class="card-header">
          <div>
            <h5 class="card-title">Recent users</h5>
            <p class="card-subtitle">Latest accounts created</p>
          </div>
          <router-link v-if="canSee('user-view', 'AllUser')" :to="{ name: 'AllUser' }" class="btn btn-ghost btn-xs">
            View all <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
          </router-link>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover dash-table">
              <thead>
                <tr>
                  <th>User</th>
                  <th>Role</th>
                  <th>Status</th>
                  <th class="text-end">Joined</th>
                </tr>
              </thead>
              <tbody v-if="loading && !loaded">
                <tr v-for="n in 5" :key="n">
                  <td><span class="skeleton" style="width: 180px"></span></td>
                  <td><span class="skeleton" style="width: 80px"></span></td>
                  <td><span class="skeleton" style="width: 64px"></span></td>
                  <td><span class="skeleton ms-auto" style="width: 70px"></span></td>
                </tr>
              </tbody>
              <tbody v-else-if="recentUsers.length">
                <tr v-for="user in recentUsers" :key="user.id">
                  <td>
                    <div class="dash-user">
                      <user-avatar :src="user.image" :name="user.name" :size="34" />
                      <div class="min-w-0">
                        <router-link
                          v-if="user.slug && canSee('user-details', 'DetailsUser')"
                          :to="{ name: 'DetailsUser', params: { id: user.slug } }"
                          class="dash-user-name"
                        >{{ user.name || "Unnamed" }}</router-link>
                        <span v-else class="dash-user-name">{{ user.name || "Unnamed" }}</span>
                        <span class="dash-user-mail">{{ user.email }}</span>
                      </div>
                    </div>
                  </td>
                  <td class="cell-muted">{{ user.role || "—" }}</td>
                  <td>
                    <span class="status-badge" :class="user.status === 'active' ? 'is-success' : 'is-warning'">
                      {{ user.status || "unknown" }}
                    </span>
                  </td>
                  <td class="text-end cell-muted" :title="formatDate(user.created_at)">{{ timeAgo(user.created_at) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
          <empty-state
            v-if="loaded && !recentUsers.length"
            icon="fa-regular fa-user"
            title="No users yet"
            text="New accounts will be listed here."
          />
        </div>
      </div>

      <div class="dash-stack">
        <div v-if="shortcuts.length" class="card">
          <div class="card-header">
            <h5 class="card-title">Quick actions</h5>
          </div>
          <div class="card-body">
            <div class="dash-shortcuts">
              <router-link
                v-for="item in shortcuts"
                :key="item.route"
                :to="{ name: item.route }"
                class="dash-shortcut"
              >
                <span class="icon-tile" :class="`tone-${item.tone}`"><i :class="item.icon" aria-hidden="true"></i></span>
                <span class="min-w-0">
                  <span class="dash-shortcut-title">{{ item.label }}</span>
                  <span class="dash-shortcut-text">{{ item.description }}</span>
                </span>
              </router-link>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <h5 class="card-title">System</h5>
            <span v-if="system.environment" class="status-badge" :class="system.environment === 'production' ? 'is-success' : 'is-warning'">
              {{ system.environment }}
            </span>
          </div>
          <div class="card-body pt-2 pb-2">
            <div class="kv-list">
              <div class="kv-row">
                <span class="kv-key">Application</span>
                <span class="kv-value">{{ system.app_name || "—" }}</span>
              </div>
              <div class="kv-row">
                <span class="kv-key">Laravel</span>
                <span class="kv-value">{{ system.laravel || "—" }}</span>
              </div>
              <div class="kv-row">
                <span class="kv-key">PHP</span>
                <span class="kv-value">{{ system.php || "—" }}</span>
              </div>
              <div class="kv-row">
                <span class="kv-key">Debug mode</span>
                <span class="kv-value">
                  <span v-if="system.debug === undefined">—</span>
                  <span v-else class="status-badge" :class="system.debug ? 'is-warning' : 'is-success'">{{ system.debug ? "On" : "Off" }}</span>
                </span>
              </div>
              <div class="kv-row">
                <span class="kv-key">Timezone</span>
                <span class="kv-value">{{ system.timezone || "—" }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { mapState } from "pinia";
import { auth_store } from "../../../GlobalStore/auth_store";
import ChartCanvas from "../../../GlobalComponents/UI/ChartCanvas.vue";
import { areaGradient, baseOptions } from "../../../utils/charts";
import config from "./dashboard_config";

const numberFormat = new Intl.NumberFormat();
const relativeFormat = new Intl.RelativeTimeFormat(undefined, { numeric: "auto" });
const dateFormat = new Intl.DateTimeFormat(undefined, { dateStyle: "medium", timeStyle: "short" });

export default {
  name: "Dashboard",
  components: { ChartCanvas },

  data: () => ({
    loading: true,
    loaded: false,
    error: false,
    payload: {},
  }),

  computed: {
    ...mapState(auth_store, { auth_info: "auth_info", has_permission: "has_permission", package_info: "package_info" }),

    greeting() {
      const hour = new Date().getHours();
      const part = hour < 12 ? "Good morning" : hour < 18 ? "Good afternoon" : "Good evening";
      const first = String(this.auth_info?.name || "").trim().split(/\s+/)[0];
      return first ? `${part}, ${first}` : part;
    },
    today() {
      return new Date().toLocaleDateString(undefined, { weekday: "long", month: "long", day: "numeric" });
    },
    stats() {
      return this.payload.stats || {};
    },
    trend() {
      return this.payload.trend || { labels: [], series: {} };
    },
    system() {
      return this.payload.system || {};
    },

    statCards() {
      return config.stats
        .filter((card) => !card.permission || this.has_permission(card.permission))
        .filter((card) => this.inPackage(card))
        .filter((card) => !this.loaded || this.stats[card.key])
        .map((card) => {
          const stat = this.stats[card.key] || {};
          const current = Number(stat.current_period || 0);
          const previous = Number(stat.previous_period || 0);
          let change = null;
          let changeText = "";
          if (this.loaded) {
            if (previous > 0) change = ((current - previous) / previous) * 100;
            else if (current > 0) changeText = `+${numberFormat.format(current)} new`;
            else change = 0;
          }
          return {
            ...card,
            value: stat.total ?? 0,
            change,
            changeText,
            spark: this.trend.series?.[card.key] || [],
            to: card.route && this.$router.hasRoute(card.route) ? { name: card.route } : null,
          };
        });
    },

    trendSeries() {
      return config.trend
        .filter((series) => Array.isArray(this.trend.series?.[series.key]))
        .map((series) => {
          const data = this.trend.series[series.key].map((v) => Number(v) || 0);
          return { ...series, data, total: data.reduce((sum, v) => sum + v, 0) };
        });
    },
    trendDeps() {
      return { labels: this.trend.labels, series: this.trendSeries.map((s) => s.data) };
    },

    userStatus() {
      const status = this.payload.user_status || {};
      return {
        active: Number(status.active || 0),
        inactive: Number(status.inactive || 0),
        trashed: Number(status.trashed || 0),
      };
    },
    userStatusTotal() {
      const { active, inactive, trashed } = this.userStatus;
      return active + inactive + trashed;
    },
    userStatusRows() {
      const total = this.userStatusTotal || 1;
      return [
        { key: "active", label: "Active", tone: "success", value: this.userStatus.active },
        { key: "inactive", label: "Inactive", tone: "warning", value: this.userStatus.inactive },
        { key: "trashed", label: "Trashed", tone: "danger", value: this.userStatus.trashed },
      ].map((row) => ({ ...row, share: Math.round((row.value / total) * 100) }));
    },

    recentUsers() {
      return Array.isArray(this.payload.recent_users) ? this.payload.recent_users : [];
    },
    shortcuts() {
      return config.shortcuts.filter((item) => this.inPackage(item) && this.canSee(item.permission, item.route));
    },
  },

  created() {
    this.load();
  },

  methods: {
    async load() {
      this.loading = true;
      this.error = false;
      try {
        const response = await axios.get("get-all-dashboard-data");
        this.payload = response.data?.data || {};
        this.loaded = true;
      } catch (error) {
        this.error = true;
        console.error("Dashboard data failed to load", error);
      } finally {
        this.loading = false;
      }
    },

    /** Optional `packages: ["basic"]` on a card or shortcut limits it to those packages. */
    inPackage(item) {
      if (!Array.isArray(item.packages) || !this.package_info) return true;
      return item.packages.includes(this.package_info.key);
    },

    canSee(permission, routeName) {
      if (routeName && !this.$router.hasRoute(routeName)) return false;
      return !permission || this.has_permission(permission);
    },

    trendChart(palette) {
      return {
        type: "line",
        data: {
          labels: this.trend.labels || [],
          datasets: this.trendSeries.map((series) => ({
            label: series.label,
            data: series.data,
            borderColor: palette.tone(series.tone),
            backgroundColor: series.fill ? areaGradient(palette, series.tone) : palette.tone(series.tone),
            fill: series.fill ? "origin" : false,
            // Monotone keeps the curve from overshooting below zero between counts.
            cubicInterpolationMode: "monotone",
            borderWidth: 2,
            pointRadius: 0,
            pointHoverRadius: 4,
            pointHoverBorderWidth: 2,
            pointHoverBackgroundColor: palette.surface,
            pointHoverBorderColor: palette.tone(series.tone),
          })),
        },
        options: baseOptions(palette),
      };
    },

    statusChart(palette) {
      const { active, inactive, trashed } = this.userStatus;
      const empty = this.userStatusTotal === 0;
      const options = baseOptions(palette, { axes: false });
      options.cutout = "74%";
      options.interaction = { mode: "nearest", intersect: true };
      options.plugins.tooltip.enabled = !empty;
      return {
        type: "doughnut",
        data: {
          labels: empty ? ["No users"] : ["Active", "Inactive", "Trashed"],
          datasets: [
            {
              data: empty ? [1] : [active, inactive, trashed],
              backgroundColor: empty
                ? [palette.tone("neutral", 0.18)]
                : [palette.tone("success"), palette.tone("warning"), palette.tone("danger")],
              borderColor: palette.surface,
              borderWidth: 3,
              hoverOffset: empty ? 0 : 4,
            },
          ],
        },
        options,
      };
    },

    formatNumber(value) {
      return numberFormat.format(Number(value) || 0);
    },

    formatDate(value) {
      const date = value ? new Date(value) : null;
      return date && !Number.isNaN(date.getTime()) ? dateFormat.format(date) : "";
    },

    timeAgo(value) {
      const date = value ? new Date(value) : null;
      if (!date || Number.isNaN(date.getTime())) return "—";
      const seconds = Math.round((date.getTime() - Date.now()) / 1000);
      const units = [
        ["year", 31536000],
        ["month", 2592000],
        ["week", 604800],
        ["day", 86400],
        ["hour", 3600],
        ["minute", 60],
      ];
      for (const [unit, size] of units) {
        if (Math.abs(seconds) >= size) return relativeFormat.format(Math.round(seconds / size), unit);
      }
      return "just now";
    },
  },
};
</script>

<style scoped>
.dash-kpis {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  gap: 16px;
  margin-bottom: 20px;
}

.dash-row {
  display: grid;
  grid-template-columns: minmax(0, 2fr) minmax(0, 1fr);
  gap: 20px;
  margin-bottom: 20px;
}

.dash-row > .card,
.dash-stack > .card {
  margin-bottom: 0;
}

.dash-stack {
  display: flex;
  flex-direction: column;
  gap: 20px;
  min-width: 0;
}

.dash-legend {
  display: flex;
  flex-wrap: wrap;
  gap: 6px 16px;
}

.dash-legend-item {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  font-size: 12.5px;
  font-weight: 500;
  color: var(--text-3);
}

.dash-legend-item strong {
  font-weight: 600;
  color: var(--text);
}

.dash-legend-dot {
  width: 8px;
  height: 8px;
  flex-shrink: 0;
  border-radius: 50%;
  background: var(--tone-fg);
}

.dash-donut {
  position: relative;
}

.dash-donut-center {
  position: absolute;
  inset: 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  pointer-events: none;
}

.dash-donut-center strong {
  font-size: 1.6rem;
  font-weight: 650;
  line-height: 1.1;
  letter-spacing: -0.02em;
  color: var(--text);
}

.dash-donut-center span {
  font-size: 12px;
  color: var(--text-3);
}

.dash-status-list {
  display: flex;
  flex-direction: column;
  gap: 2px;
  margin-top: 16px;
}

.dash-status-list li {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 7px 0;
  font-size: 13px;
  border-top: 1px dashed var(--border);
}

.dash-status-label {
  flex: 1;
  color: var(--text-2);
}

.dash-status-value {
  font-weight: 600;
  color: var(--text);
  font-variant-numeric: tabular-nums;
}

.dash-status-share {
  min-width: 42px;
  text-align: right;
  color: var(--text-3);
  font-variant-numeric: tabular-nums;
}

.dash-table td {
  padding-top: 10px;
  padding-bottom: 10px;
}

.dash-table td:first-child,
.dash-table th:first-child {
  padding-left: 20px;
}

.dash-table td:last-child,
.dash-table th:last-child {
  padding-right: 20px;
}

.dash-user {
  display: flex;
  align-items: center;
  gap: 12px;
}

.dash-user-name {
  display: block;
  max-width: 240px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  font-weight: 500;
  color: var(--text);
}

a.dash-user-name:hover {
  color: var(--primary-fg);
}

.dash-user-mail {
  display: block;
  max-width: 240px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  font-size: 12px;
  color: var(--text-3);
}

.dash-shortcuts {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 10px;
}

.dash-shortcut {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px;
  color: inherit;
  border: 1px solid var(--border);
  border-radius: var(--radius-md);
  transition:
    border-color var(--dur-fast) var(--ease),
    background-color var(--dur-fast) var(--ease);
}

.dash-shortcut:hover {
  color: inherit;
  background: var(--surface-2);
  border-color: var(--border-strong);
}

.dash-shortcut-title {
  display: block;
  font-size: 13px;
  font-weight: 600;
  color: var(--text);
}

.dash-shortcut-text {
  display: block;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  font-size: 12px;
  color: var(--text-3);
}

@media (max-width: 1199.98px) {
  .dash-row {
    grid-template-columns: minmax(0, 1fr);
  }
}

@media (max-width: 575.98px) {
  .dash-shortcuts {
    grid-template-columns: minmax(0, 1fr);
  }

  /* Compact two-up KPIs on phones */
  .dash-kpis {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
  }

  .dash-kpis :deep(.stat-card) {
    gap: 10px;
    padding: 14px;
  }

  .dash-kpis :deep(.stat-card-value) {
    font-size: 1.4rem;
  }

  .dash-kpis :deep(.sparkline),
  .dash-kpis :deep(.stat-card-foot > span:not(.trend)) {
    display: none;
  }
}
</style>
