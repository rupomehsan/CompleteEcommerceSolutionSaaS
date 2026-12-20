<template>
    <button
        v-if="canDelete"
        type="button"
        class="btn btn-light btn-sm"
        :class="{ active: isCurrent }"
        @click="change_status('trashed')"
    >
        <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
        Trash ({{ trashed_data_count }})
    </button>
</template>
<script>
import { inject, computed } from 'vue';
import { auth_store } from "@/GlobalStore/auth_store";

export default {
    setup() {
        const dataStoreConstructor = inject('dataStoreConstructor');
        const moduleSetup = inject('moduleSetup');
        const store = dataStoreConstructor();
        const authStore = auth_store();

        const canDelete = computed(() => {
            const slug = moduleSetup?.permission_slugs?.delete;
            if (!slug) return true;
            return authStore.has_permission(slug);
        });

        return {
            canDelete,
            isCurrent: computed(() => ['trashed', 'trased'].includes(store.status)),
            trashed_data_count: computed(() => store.trashed_data_count ?? store.trased_data_count ?? 0),
            async change_status(status = 'trashed') {
                store.set_only_latest_data(true);
                store.set_status(status);
                store.set_page(1);
                await store.get_all();
                store.set_only_latest_data(false);
            }
        };
    }
}
</script>
