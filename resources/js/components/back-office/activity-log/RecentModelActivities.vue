<template>
    <div>
        <div v-if="model?.activities && model?.activities?.length">
            <div class="table-responsive">
                        <table class="table align-middle mb-0 table-bordered table-hover table-sm table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">SL</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Causer</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in model.activities || []" :key="item?.id || item?.slug || index">
                                    <td>{{ index + 1 }}</td>
                                    <td>{{ item?.description }}</td>
                                    <td>{{ item.causer ? item.causer.name : 'System' }}</td>
                                    <td>{{ formatDateTime(item.created_at) }}</td>
                                    <td>
                                        <a :href="route('back-office.activity-logs.details', { id: item.id })" class="btn btn-info btn-sm">
                                            <FontAwesomeIcon icon="info" /> Details
                                        </a>
                                    </td>
                                </tr>
                                <tr v-if="!(model.activities || []).length">
                                    <td colspan="5" class="text-center text-muted py-4">No records found.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

            <div class="d-flex justify-content-center">
                <a :href="route('back-office.activity-logs.show-all', { modelType: modelType, recordId: model?.id })" class="btn btn-outline-secondary d-flex justify-content-center">
                    Show all
                </a>
            </div>
        </div>
        <div v-else>
            <div class="alert alert-warning" role="alert">Activity log is empty</div>
        </div>
    </div>
</template>

<script setup>

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faInfo } from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'

FontAwesomeLibrary.add(faInfo)

const { model, modelType } = defineProps({
    model: { type: Object, required: true },
    modelType: {
        type: String,
        required: true,
    },
})

</script>
