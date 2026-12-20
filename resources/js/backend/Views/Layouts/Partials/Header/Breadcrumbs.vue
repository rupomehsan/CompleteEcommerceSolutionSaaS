<template>
  <nav class="tb-crumbs" aria-label="Breadcrumb">
    <template v-if="isDashboard">
      <span class="is-current">Dashboard</span>
    </template>
    <template v-else>
      <router-link :to="{ name: 'adminDashboard' }" class="tb-crumb-trail" aria-label="Dashboard" title="Dashboard">
        <i class="fa-solid fa-house" aria-hidden="true"></i>
      </router-link>
      <template v-for="(crumb, index) in crumbs" :key="index">
        <i class="fa-solid fa-chevron-right tb-crumb-sep tb-crumb-trail" aria-hidden="true"></i>
        <span v-if="index === crumbs.length - 1" class="is-current" aria-current="page">{{ crumb.label }}</span>
        <router-link v-else-if="crumb.to" :to="crumb.to" class="tb-crumb-trail">{{ crumb.label }}</router-link>
        <span v-else class="tb-crumb-trail">{{ crumb.label }}</span>
      </template>
    </template>
  </nav>
</template>

<script>
import { humanize } from "@/shared/helpers/humanize";

/**
 * Builds breadcrumbs from the URL, so generated modules get them for free:
 *   /blog-category/edit/12  ->  Blog Category › Edit
 * The module crumb links to its list page when one is registered.
 */
const ACTION_LABELS = {
  all: "List",
  create: "Create",
  edit: "Edit",
  details: "Details",
};

export default {
  computed: {
    isDashboard() {
      return this.$route.name === "adminDashboard" || this.$route.path === "/";
    },
    crumbs() {
      const segments = this.$route.path.split("/").filter(Boolean);
      const crumbs = [];
      let path = "";
      segments.forEach((segment, index) => {
        path += `/${segment}`;
        const previous = segments[index - 1];
        // Skip record ids / slugs after edit/details.
        if (previous === "edit" || previous === "details") return;
        const label = ACTION_LABELS[segment] || humanize(decodeURIComponent(segment));
        let to = null;
        if (index === 0 && segments.length > 1) {
          const list = this.$router.getRoutes().find((record) => record.path === `${path}/all` && record.name);
          if (list) to = { name: list.name };
        }
        crumbs.push({ label, to });
      });
      return crumbs;
    },
  },
};
</script>
