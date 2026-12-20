<template>
    <div>
        <!-- Modal backdrop overlay -->
        <div v-if="import_csv_modal_show" class="modal-backdrop fade show"></div>

        <!-- Import Modal -->
        <div
            class="modal fade"
            :class="`${import_csv_modal_show ? 'show d-block' : 'd-none'}`"
            id="primarymodal"
            role="dialog"
            aria-modal="true"
            aria-labelledby="import-modal-title"
            @click.self="closeModal"
        >
            <div class="modal-dialog modal-dialog-centered">
                <form class="modal-content" @submit.prevent="FileUploadHandler">
                    <div class="modal-header">
                        <div class="d-flex align-items-center gap-3">
                            <span class="icon-tile tone-primary"><i class="fa-solid fa-file-arrow-up" aria-hidden="true"></i></span>
                            <div>
                                <h5 id="import-modal-title" class="modal-title">Import {{ label }}</h5>
                                <p class="card-subtitle mb-0">Upload a CSV file to add records in bulk.</p>
                            </div>
                        </div>
                        <button @click.prevent="closeModal" type="button" class="close" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="csv_file">CSV file</label>
                            <input ref="fileInput" id="csv_file" type="file" name="file" class="form-control" required accept=".csv">
                        </div>
                        <div class="alert alert-info mb-0">
                            <i class="fa-solid fa-circle-info mt-1" aria-hidden="true"></i>
                            <div>
                                Columns must match the module.
                                <button type="button" class="btn btn-link btn-xs p-0 align-baseline" @click="export_demo_csv">
                                    Download the sample CSV
                                </button>
                                to start from a template.
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button @click.prevent="closeModal" type="button" class="btn btn-light">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-upload" aria-hidden="true"></i> Import
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script>
import { inject, computed, ref } from 'vue';
import export_demo_csv from "../../helpers/export_demo_csv";
import { entityLabel } from "../../helpers/humanize";

export default {
    setup() {
        // Inject dependencies from parent
        const moduleSetup = inject('moduleSetup');
        const dataStoreConstructor = inject('dataStoreConstructor');
        const store = dataStoreConstructor();
        
        const fileInput = ref(null);

        const closeModal = () => {
            store.set_import_csv_modal(false);
            if (fileInput.value) {
                fileInput.value.value = ''; // Clear file input
            }
        };

        const handleFileUpload = async (event) => {
            event.preventDefault();
            // Get file from form
            const form = event.target;
            const formData = new FormData(form);
            
            // Call store's import_data action
            try {
                const response = await store.import_data(formData);
                if (response?.data?.status === "success") {
                    window.s_alert(response.data.message);
                    closeModal();
                    // Reload data
                    await store.get_all();
                } else {
                    window.s_warning(response?.data?.message || 'Import failed');
                }
            } catch (error) {
                console.error('Import error:', error);
                window.s_warning('Error importing file');
            }
        };

        return {
            setup: moduleSetup,
            label: entityLabel(moduleSetup?.prefix || 'record'),
            store,
            fileInput,
            import_csv_modal_show: computed({
                get: () => store.import_csv_modal_show,
                set: (val) => store.set_import_csv_modal(val)
            }),
            FileUploadHandler: handleFileUpload,
            export_demo_csv() {
                return export_demo_csv.call({ setup: moduleSetup });
            },
            closeModal
        };
    }
}
</script>

<style></style>
