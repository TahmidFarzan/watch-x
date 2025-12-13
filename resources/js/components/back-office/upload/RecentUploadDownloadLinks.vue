<template>
    <div>
        <div v-if="upload?.upload_download_links && upload?.upload_download_links?.length">
            <BTable :items="upload.upload_download_links" :fields="tableFields" striped hover responsive bordered>
                <template #cell(sl)="{ index }">
                    {{ index + 1 }}
                </template>

                <template #cell(created_at)="{ item }">
                    {{ formatDateTime(item.created_at) }}
                </template>

                <template #cell(resolution)="data">
                    {{ data.item?.upload_download_resolution?.name || "N/A" }}
                </template>

                <template #cell(link)="{ item }">
                    <BButton
                        :href="route('back-office.upload-manager.uploads.download-links.details', { uploadSlug: upload?.slug, slug: item.slug })"
                        variant="outline-info" size="sm" class="m-1">
                        <FontAwesomeIcon icon="info" /> Details
                    </BButton>
                </template>
            </BTable>

            <div class="d-flex justify-content-center">
                <BButton
                    :href="route('back-office.upload-manager.uploads.download-links.index', { uploadSlug: upload?.slug })"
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

const { upload } = defineProps({
    upload: { type: Object, required: true },
})

const tableFields = [
    { key: 'sl', label: 'SL' },
    { key: 'name', label: 'Name' },
    { key: 'resolution', label: 'Resolution' },
    { key: 'created_at', label: 'Date' },
    { key: 'link', label: 'Action' },
]

</script>
