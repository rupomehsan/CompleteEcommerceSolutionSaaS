<template>
    <div class="crud-details">
        <page-header :title="pageTitle" :subtitle="`Everything stored for this ${singularLower}.`">
            <template #actions>
                <router-link class="btn btn-light btn-sm" :to="{ name: `All${setup.route_prefix}` }">
                    <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to list
                </router-link>
                <router-link
                    v-if="item.slug"
                    class="btn btn-primary btn-sm"
                    :to="{ name: `Edit${setup.route_prefix}`, params: { id: item.slug } }"
                >
                    <i class="fa-regular fa-pen-to-square" aria-hidden="true"></i> Edit
                </router-link>
            </template>
        </page-header>

        <div class="card">
            <div class="card-header">
                <div>
                    <h5 class="card-title">{{ singular }} details</h5>
                    <p v-if="item.slug" class="card-subtitle">{{ item.slug }}</p>
                </div>
            </div>
            <div class="card-body p-0">
                <div v-if="loading" class="p-4">
                    <div v-for="n in 5" :key="n" class="d-flex gap-4 mb-3">
                        <span class="skeleton" style="width: 140px"></span>
                        <span class="skeleton" style="flex: 1"></span>
                    </div>
                </div>
                <table v-else class="details-table">
                    <tbody>
                        <data-detials-table-body :item="item" />
                    </tbody>
                </table>
            </div>
            <div v-if="item.prev_slug || item.next_slug" class="card-footer details-nav">
                <button
                    v-if="item.prev_slug"
                    type="button"
                    class="btn btn-light btn-sm"
                    @click="get_data(item.prev_slug)"
                >
                    <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                    Previous <span class="text-muted">({{ item.prev_count }})</span>
                </button>
                <span v-else></span>
                <button
                    v-if="item.next_slug"
                    type="button"
                    class="btn btn-light btn-sm"
                    @click="get_data(item.next_slug)"
                >
                    Next <span class="text-muted">({{ item.next_count }})</span>
                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>
</template>

<script>
import { mapActions, mapWritableState } from "pinia";
import { store } from "../store";
import setup from "../setup";
import DataDetialsTableBody from '@/shared/components/all_data_page/DataDetialsTableBody.vue';
import { humanize, humanizeWords } from "@/shared/helpers/humanize";

export default {
    components: {
        DataDetialsTableBody
    },

    // Provide setup to child components
    provide() {
        return {
            moduleSetup: this.setup
        };
    },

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
            // Keep the URL in step when moving to the previous / next record.
            if (slug && this.$route.params.id !== slug) {
                this.$router.replace({ params: { id: slug } }).catch(() => {});
            }
        },
    },
    computed: {
        ...mapWritableState(store, {
            item: "item",
        }),
        singular() {
            return humanize(this.setup.prefix);
        },
        singularLower() {
            return this.singular.toLowerCase();
        },
        pageTitle() {
            return this.item.title || this.item.name || humanizeWords(this.setup.details_page_title);
        },
    },
};
</script>
