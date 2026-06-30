<template>
    <div>
        <div v-if="upload?.upload_download_links && upload?.upload_download_links?.length">
            <div class="table-responsive">
                        <table class="table align-middle mb-0 table-bordered table-hover table-sm table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">SL</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Resolution</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in upload.upload_download_links || []" :key="item?.id || item?.slug || index">
                                    <td>{{ index + 1 }}</td>
                                    <td>{{ item?.name }}</td>
                                    <td>{{ item?.upload_download_resolution?.name || "N/A" }}</td>
                                    <td>{{ formatDateTime(item.created_at) }}</td>
                                    <td>
                                        <a :href="route('back-office.upload-manager.uploads.download-links.details', { uploadSlug: upload?.slug, slug: item.slug })" class="btn btn-info btn-sm">
                                            <FontAwesomeIcon icon="info" /> Details
                                        </a>
                                    </td>
                                </tr>
                                <tr v-if="!(upload.upload_download_links || []).length">
                                    <td colspan="5" class="text-center text-muted py-4">No records found.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

            <div class="d-flex justify-content-center">
                <a :href="route('back-office.upload-manager.uploads.download-links.index', { uploadSlug: upload?.slug })" class="btn btn-outline-secondary d-flex justify-content-center">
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

const { upload } = defineProps({
    upload: { type: Object, required: true },
})

</script>
