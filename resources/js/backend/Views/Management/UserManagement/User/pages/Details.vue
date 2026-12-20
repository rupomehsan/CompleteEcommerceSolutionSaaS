<template>
  <div class="crud-details">
    <page-header :title="item.name || 'User details'" :subtitle="item.email || 'Account overview'">
      <template #actions>
        <router-link class="btn btn-light btn-sm" :to="{ name: `All${setup.route_prefix}` }">
          <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to list
        </router-link>
        <router-link
          v-if="item.slug"
          class="btn btn-primary btn-sm"
          :to="{ name: `Edit${setup.route_prefix}`, params: { id: item.slug } }"
        >
          <i class="fa-regular fa-pen-to-square" aria-hidden="true"></i> Edit user
        </router-link>
      </template>
    </page-header>

    <div class="user-details-grid">
      <!-- Profile summary -->
      <div class="card user-profile-card">
        <div class="card-body text-center">
          <div v-if="loading" class="d-flex flex-column align-items-center gap-3 py-3">
            <span class="skeleton" style="width: 88px; height: 88px; border-radius: 50%"></span>
            <span class="skeleton" style="width: 140px"></span>
            <span class="skeleton" style="width: 180px"></span>
          </div>
          <template v-else>
            <user-avatar :src="item.image" :name="item.name" :size="88" class="user-profile-avatar" />
            <h4 class="user-profile-name">{{ item.name || "Unnamed user" }}</h4>
            <p class="user-profile-mail">{{ item.email || "—" }}</p>
            <div class="d-flex justify-content-center flex-wrap gap-2">
              <span class="status-badge" :class="item.status === 'active' ? 'is-success' : 'is-warning'">
                {{ item.status || "unknown" }}
              </span>
              <span v-if="item.role?.name" class="badge badge-primary">
                <i class="fa-solid fa-user-shield" aria-hidden="true"></i> {{ item.role.name }}
              </span>
            </div>
          </template>
        </div>
        <div class="card-footer">
          <div class="kv-list">
            <div class="kv-row">
              <span class="kv-key">Username</span>
              <span class="kv-value">{{ item.user_name || "—" }}</span>
            </div>
            <div class="kv-row">
              <span class="kv-key">Joined</span>
              <span class="kv-value">{{ formatDate(item.created_at) }}</span>
            </div>
          </div>
        </div>
      </div>

      <div class="user-details-main">
        <!-- Account -->
        <div class="card">
          <div class="card-header">
            <h5 class="card-title">Account</h5>
          </div>
          <div class="card-body p-0">
            <table class="details-table">
              <tbody>
                <tr>
                  <th class="dd-key" scope="row">Name</th>
                  <td class="dd-val">{{ item.name || "—" }}</td>
                </tr>
                <tr>
                  <th class="dd-key" scope="row">Username</th>
                  <td class="dd-val">{{ item.user_name || "—" }}</td>
                </tr>
                <tr>
                  <th class="dd-key" scope="row">Email</th>
                  <td class="dd-val">{{ item.email || "—" }}</td>
                </tr>
                <tr>
                  <th class="dd-key" scope="row">Role</th>
                  <td class="dd-val">{{ item.role?.name || "N/A" }}</td>
                </tr>
                <tr>
                  <th class="dd-key" scope="row">Status</th>
                  <td class="dd-val">
                    <span class="status-badge" :class="item.status === 'active' ? 'is-success' : 'is-warning'">
                      {{ item.status || "unknown" }}
                    </span>
                  </td>
                </tr>
                <tr>
                  <th class="dd-key" scope="row">Created</th>
                  <td class="dd-val">{{ formatDate(item.created_at) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Address -->
        <div v-if="item.address" class="card">
          <div class="card-header">
            <h5 class="card-title">Address</h5>
          </div>
          <div class="card-body p-0">
            <table class="details-table">
              <tbody>
                <tr>
                  <th class="dd-key" scope="row">Phone numbers</th>
                  <td class="dd-val">
                    <div v-if="phoneNumbers.length" class="d-flex flex-wrap gap-2">
                      <span v-for="(phone, index) in phoneNumbers" :key="index" class="badge badge-secondary">{{ phone }}</span>
                    </div>
                    <span v-else class="text-muted">No phone numbers</span>
                  </td>
                </tr>
                <tr>
                  <th class="dd-key" scope="row">State</th>
                  <td class="dd-val">{{ item.address.state || "N/A" }}</td>
                </tr>
                <tr>
                  <th class="dd-key" scope="row">City</th>
                  <td class="dd-val">{{ item.address.city || "N/A" }}</td>
                </tr>
                <tr>
                  <th class="dd-key" scope="row">Post code</th>
                  <td class="dd-val">{{ item.address.post || "N/A" }}</td>
                </tr>
                <tr>
                  <th class="dd-key" scope="row">Country</th>
                  <td class="dd-val">{{ item.address.country || "N/A" }}</td>
                </tr>
                <tr>
                  <th class="dd-key" scope="row">Full address</th>
                  <td class="dd-val">{{ item.address.address || "N/A" }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Social links -->
        <div v-if="item.social_links && item.social_links.length" class="card">
          <div class="card-header">
            <h5 class="card-title">Social media</h5>
          </div>
          <div class="card-body p-0">
            <table class="details-table">
              <tbody>
                <tr v-for="(link, index) in item.social_links" :key="index">
                  <th class="dd-key text-capitalize" scope="row">{{ link.media_name }}</th>
                  <td class="dd-val">
                    <a v-if="link.link" :href="socialHref(link.link)" target="_blank" rel="noopener noreferrer">
                      {{ link.link }}
                    </a>
                    <span v-else class="text-muted">N/A</span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div v-if="item.prev_slug || item.next_slug" class="details-nav">
          <button v-if="item.prev_slug" type="button" class="btn btn-light btn-sm" @click="get_data(item.prev_slug)">
            <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
            Previous user <span class="text-muted">({{ item.prev_count }})</span>
          </button>
          <span v-else></span>
          <button v-if="item.next_slug" type="button" class="btn btn-light btn-sm" @click="get_data(item.next_slug)">
            Next user <span class="text-muted">({{ item.next_count }})</span>
            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { mapActions, mapWritableState } from "pinia";
import { store } from "../store";
import setup from "../setup";

const dateFormat = new Intl.DateTimeFormat(undefined, { dateStyle: "medium", timeStyle: "short" });

export default {
  data: () => ({
    setup,
    loading: true,
  }),
  created: async function () {
    let id = (this.param_id = this.$route.params.id);
    await this.get_data(id);
  },
  methods: {
    ...mapActions(store, {
      details: "details",
    }),
    get_data: async function (slug) {
      this.loading = true;
      this.item = {};
      try {
        await this.details(slug);
      } finally {
        this.loading = false;
      }
      if (slug && this.$route.params.id !== slug) {
        this.$router.replace({ params: { id: slug } }).catch(() => {});
      }
    },
    formatDate(value) {
      const date = value ? new Date(value) : null;
      return date && !Number.isNaN(date.getTime()) ? dateFormat.format(date) : "—";
    },
    socialHref(link) {
      return /^https?:\/\//i.test(link) ? link : `https://${link}`;
    },
  },
  computed: {
    ...mapWritableState(store, {
      item: "item",
    }),
    phoneNumbers() {
      if (this.item.address && this.item.address.phone_number) {
        try {
          const parsed = JSON.parse(this.item.address.phone_number);
          return Array.isArray(parsed) ? parsed.filter(Boolean) : [];
        } catch (error) {
          return [this.item.address.phone_number];
        }
      }
      return [];
    },
  },
};
</script>

<style scoped>
.user-details-grid {
  display: grid;
  grid-template-columns: 320px minmax(0, 1fr);
  gap: 20px;
  align-items: start;
}

.user-details-main {
  display: flex;
  flex-direction: column;
  gap: 20px;
  min-width: 0;
}

.user-details-grid .card {
  margin-bottom: 0;
}

.user-profile-card .card-body {
  padding: 28px 20px 22px;
}

.user-profile-avatar {
  margin-bottom: 14px;
  box-shadow: 0 0 0 4px var(--surface), 0 0 0 5px var(--border);
}

.user-profile-name {
  margin: 0 0 2px;
  font-size: 1.1rem;
}

.user-profile-mail {
  margin: 0 0 14px;
  font-size: 13px;
  color: var(--text-3);
  word-break: break-all;
}

@media (max-width: 991.98px) {
  .user-details-grid {
    grid-template-columns: minmax(0, 1fr);
  }
}
</style>
