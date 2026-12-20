<template>
    <button
        type="button"
        class="btn btn-light btn-sm"
        :class="{ active: isCurrent }"
        @click="change_status('inactive')"
    >
        <i class="fa-regular fa-circle-pause" aria-hidden="true"></i>
        Inactive ({{ inactive_data_count }})
    </button>
</template>
<script>
import { inject, computed } from 'vue';

export default {
    setup() {
        const dataStoreConstructor = inject('dataStoreConstructor');
        const store = dataStoreConstructor();

        return {
            isCurrent: computed(() => store.status === 'inactive'),
            inactive_data_count: computed(() => store.inactive_data_count ?? 0),
            async change_status(status = 'inactive') {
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
