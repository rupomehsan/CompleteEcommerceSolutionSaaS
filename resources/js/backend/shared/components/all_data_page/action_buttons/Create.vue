<template>
  <router-link v-if="canCreate" :to="{ name: routeName }" class="btn btn-primary btn-sm">
    <i class="fa-solid fa-plus" aria-hidden="true"></i>
    New {{ label }}
  </router-link>
</template>

<script setup>
import { inject, computed } from "vue";
import { useRouter } from "vue-router";
import { auth_store } from "@/GlobalStore/auth_store";
import { humanize } from "../../../helpers/humanize";

const moduleSetup = inject("moduleSetup");
const authStore = auth_store();
const router = useRouter();

const routeName = computed(() => `Create${moduleSetup.route_prefix}`);
const label = computed(() => humanize(moduleSetup.prefix || moduleSetup.route_prefix || "record").toLowerCase());

const canCreate = computed(() => {
  if (!router.hasRoute(routeName.value)) return false;
  const slug = moduleSetup?.permission_slugs?.create;
  if (!slug) return true;
  return authStore.has_permission(slug);
});
</script>
