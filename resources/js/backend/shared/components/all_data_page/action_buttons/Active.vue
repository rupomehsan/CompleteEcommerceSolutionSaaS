<template>
    <button
        type="button"
        class="btn btn-light btn-sm"
        :class="{ active: isCurrent }"
        @click="change_status('active')"
    >
        <i class="fa-regular fa-circle-check" aria-hidden="true"></i>
        Active ({{ active_data_count }})
    </button>
</template>
<script>
import { inject, computed } from 'vue';

export default {
    setup() {
        const dataStoreConstructor = inject('dataStoreConstructor');
        const store = dataStoreConstructor();

        return {
            isCurrent: computed(() => store.status === 'active'),
            active_data_count: computed(() => store.active_data_count ?? 0),
            async change_status(status = 'active') {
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
