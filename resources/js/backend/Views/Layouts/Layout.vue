<template>
  <side-bar />
  <div class="app-backdrop" aria-hidden="true" @click="layout.close_mobile_sidebar()"></div>

  <div class="app-main">
    <top-header />
    <main id="main-content" class="app-content">
      <saas-banner v-if="!is_platform" />
      <router-view></router-view>
    </main>
    <app-footer />
  </div>

  <customizer />
</template>

<script>
import SideBar from "./Partials/Sidebar/Index.vue";
import TopHeader from "./Partials/Header/Index.vue";
import AppFooter from "./Partials/Footer/Index.vue";
import Customizer from "./Partials/Customizer/Index.vue";
import SaasBanner from "../Management/Saas/SaasBanner.vue";
import { layout_store } from "../../GlobalStore/layout_store";
import { is_platform } from "../../utils/context.js";

/** Admin shell: sidebar + topbar + page + footer (+ appearance drawer). */
export default {
  components: { SideBar, TopHeader, AppFooter, Customizer, SaasBanner },
  data: () => ({ is_platform }),
  computed: {
    layout() {
      return layout_store();
    },
  },
};
</script>
