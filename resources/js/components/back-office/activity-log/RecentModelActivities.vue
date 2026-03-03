<template>
    <div>
        <div v-if="model?.activities && model?.activities?.length">
            <BTable :items="model.activities" :fields="tableFields" striped hover responsive bordered>
                <template #cell(sl)="{ index }">
                    {{ index + 1 }}
                </template>
                <template #cell(causer)="{ item }">
                    {{ item.causer ? item.causer.name : 'System' }}
                </template>
                <template #cell(created_at)="{ item }">
                    {{ formatDateTime(item.created_at) }}
                </template>
                <template #cell(link)="{ item }">
                    <BButton :href="route('back-office.activity-logs.details', { slug: item.slug })"
                        variant="outline-info" size="sm" class="m-1">
                        <FontAwesomeIcon icon="info" /> Details
                    </BButton>
                </template>
            </BTable>

            <div class="d-flex justify-content-center">
                <BButton
                    :href="route('back-office.activity-logs.show-all', { modelSlug: modelSlug, recordSlug: model?.slug })"
                    variant="outline-secondary" class="d-flex justify-content-center">
                    Show all
                </BButton>
            </div>
        </div>
        <div v-else>
            <BAlert variant="warning" :show="true">Activity log is empty</BAlert>
        </div>
    </div>
</template>

<script setup>

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faInfo } from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'

FontAwesomeLibrary.add(faInfo)

const { model, modelSlug } = defineProps({
    model: { type: Object, required: true },
    modelSlug: {
        type: String,
        required: true,
    },
})

const tableFields = [
    { key: 'sl', label: 'SL' },
    { key: 'description', label: 'Description' },
    { key: 'causer', label: 'Causer' },
    { key: 'created_at', label: 'Date' },
    { key: 'link', label: 'Action' },
]

</script>
