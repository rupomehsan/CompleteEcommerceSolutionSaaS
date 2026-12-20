<template>
  <div class="pager">
    <div class="pager-info">
      <template v-if="total">
        Showing <strong>{{ formatNumber(data.from || 0) }}–{{ formatNumber(data.to || 0) }}</strong>
        of <strong>{{ formatNumber(total) }}</strong>
      </template>
      <template v-else>No records</template>
    </div>

    <div class="pager-controls">
      <label class="pager-size">
        Rows per page
        <select class="form-select form-select-sm" :value="perPage" @change="set_per_page_limit">
          <option v-for="size in sizeOptions" :key="size" :value="size">{{ size }}</option>
        </select>
      </label>

      <nav v-if="pages.length" class="pager-pages" aria-label="Pagination">
        <button
          type="button"
          class="pager-btn is-nav"
          :disabled="!prevLink?.url"
          aria-label="Previous page"
          @click="set_page_data(prevLink)"
        >
          <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
        </button>
        <template v-for="(link, index) in pages" :key="index">
          <span v-if="!link.url && !link.active" class="pager-btn is-gap" aria-hidden="true">…</span>
          <button
            v-else
            type="button"
            class="pager-btn"
            :class="{ 'is-active': link.active }"
            :aria-current="link.active ? 'page' : undefined"
            @click="!link.active && set_page_data(link)"
          >
            {{ link.label }}
          </button>
        </template>
        <button
          type="button"
          class="pager-btn is-nav"
          :disabled="!nextLink?.url"
          aria-label="Next page"
          @click="set_page_data(nextLink)"
        >
          <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        </button>
      </nav>
    </div>
  </div>
</template>

<script>
/**
 * Pagination for Laravel paginator payloads.
 * Props (unchanged API): data, set_page, get_data, set_paginate.
 */
const numberFormat = new Intl.NumberFormat();

export default {
  props: {
    data: { type: Object, default: () => ({}) },
    set_page: Function,
    get_data: Function,
    set_paginate: Function,
  },
  data: () => ({
    sizes: [5, 10, 15, 30, 50, 100],
  }),
  computed: {
    links() {
      return Array.isArray(this.data?.links) ? this.data.links : [];
    },
    // Laravel puts "Previous" first and "Next" last; the rest are page numbers.
    prevLink() {
      return this.links[0] || null;
    },
    nextLink() {
      return this.links.length > 1 ? this.links[this.links.length - 1] : null;
    },
    pages() {
      return this.links.slice(1, -1).map((link) => ({ ...link, label: this.cleanLabel(link.label) }));
    },
    total() {
      return Number(this.data?.total || 0);
    },
    perPage() {
      return Number(this.data?.per_page) || 10;
    },
    sizeOptions() {
      return [...new Set([...this.sizes, this.perPage])].sort((a, b) => a - b);
    },
  },
  methods: {
    formatNumber(value) {
      return numberFormat.format(Number(value) || 0);
    },
    cleanLabel(label) {
      const div = document.createElement("div");
      div.innerHTML = String(label ?? "");
      return div.textContent.trim();
    },
    set_page_data(link) {
      if (!link?.url) return;
      try {
        const page = new URL(link.url).searchParams.get("page");
        if (page) this.set_page(parseInt(page, 10));
        this.get_data();
      } catch (error) {
        /* malformed paginator url */
      }
    },
    set_per_page_limit(event) {
      this.set_paginate(Number(event.target.value));
      this.set_page(1);
      this.get_data();
    },
  },
};
</script>
