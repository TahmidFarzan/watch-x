<template>
    <Head :title="`${uploadDownloadResolution?.name}`+ ' details'" />
    <div class="dynamic-page">
        <BCard>
            <BRow class="g-3">

                <BCol md="12">
                    <BCard header="Basic Information" header-tag="header">
                        <BRow class="g-3">
                            <BCol md="6">
                                <BCard>
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Name</strong>: 
                                            {{ uploadDownloadResolution?.name || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </BCard>
                            </BCol>

                            <BCol md="6">
                                <BCard>
                                    <h5>Brief</h5>
                                    {{ uploadDownloadResolution?.brief || 'N/A' }}
                                </BCard>
                            </BCol>

                        </BRow>
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="System Information" header-tag="header">
                        <BRow class="g-3">
                            <BCol md="6">
                                <div class="p-2 border border-1 rounded-2">
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Created At</strong>: 
                                            {{ uploadDownloadResolution?.created_at ? formatDateTime(uploadDownloadResolution?.created_at) : 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Created By</strong>: 
                                            {{ uploadDownloadResolution?.created_by?.name || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>

                            <BCol md="6">
                                <div class="p-2 border border-1 rounded-2">
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Updated At</strong>: 
                                            {{ uploadDownloadResolution?.updated_at ? formatDateTime(uploadDownloadResolution?.updated_at) : 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Updated By</strong>: 
                                            {{ uploadDownloadResolution?.updated_by?.name || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>
                        </BRow>
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="Activity Logs" header-tag="header">
                        <RecentActivities :model-slug="'upload-download-resolution'" :model="uploadDownloadResolution" />
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard>
                        <BButtonGroup>
                            <BButton variant="outline-primary"
                                :href="route('back-office.upload-manager.download-resolutions.edit', { slug: uploadDownloadResolution?.slug })">
                                <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                            </BButton>

                            <BButton v-if="uploadDownloadResolution?.is_active" variant="outline-secondary"
                                @click="handleInactive" :disabled="inactiveProcessing">
                                <FontAwesomeIcon icon="eye-slash" class="me-2" />
                                <BSpinner small v-if="inactiveProcessing" class="me-2" /> Inactive
                            </BButton>
                            <BButton v-else variant="outline-success" @click="handleActive" :disabled="activeProcessing">
                                <FontAwesomeIcon icon="eye" class="me-2" />
                                <BSpinner small v-if="activeProcessing" class="me-2" /> Active
                            </BButton>

                            <BButton variant="outline-danger" @click="showDeleteModal = true">
                                <FontAwesomeIcon icon="trash" class="me-2" /> Delete
                            </BButton>
                        </BButtonGroup>

                        <BModal v-model="showDeleteModal" title="Delete Confirmation" @ok="handleDelete"
                            :ok-disabled="deleteProcessing" ok-title="Delete" cancel-title="Cancel" ok-variant="danger"
                            cancel-variant="secondary">
                            <template #ok-content>
                                <BSpinner v-if="deleteProcessing" small class="me-2" /> Delete
                            </template>
                            <p>You are about to delete this. This action cannot be undone.</p>
                            <BListGroup flush>
                                <BListGroupItem>Sync activity logs will be deleted.</BListGroupItem>
                            </BListGroup>
                            <p><strong>Are you sure you want to proceed?</strong></p>
                        </BModal>
                    </BCard>
                </BCol>
            </BRow>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import RecentActivities from '@/components/back-office/activity-log/RecentModelActivities.vue'

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, router as intertiaJsRoute } from '@inertiajs/vue3'


import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'

import {
    faTrash, faPen, faEye, faEyeSlash
} from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'

FontAwesomeLibrary.add(faTrash, faPen, faEye, faEyeSlash)

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const showDeleteModal = ref(false)
const deleteProcessing = ref(false)
const activeProcessing = ref(false)
const inactiveProcessing = ref(false)

const { uploadDownloadResolution } = defineProps({
    uploadDownloadResolution: Object,
})

const handleDelete = () => {
    deleteProcessing.value = true
    intertiaJsRoute.delete(route('back-office.upload-manager.download-resolutions.delete', { slug: uploadDownloadResolution?.slug }), {
        onFinish: () => {
            deleteProcessing.value = false
        }
    })
}

const handleActive = () => {
    activeProcessing.value = true
    intertiaJsRoute.patch(route('back-office.upload-manager.download-resolutions.active', { slug: uploadDownloadResolution?.slug }), {
        onFinish: () => {
            activeProcessing.value = false
        }
    })
}

const handleInactive = () => {
    inactiveProcessing.value = true
    intertiaJsRoute.patch(route('back-office.upload-manager.download-resolutions.inactive', { slug: uploadDownloadResolution?.slug }), {
        onFinish: () => {
            inactiveProcessing.value = false
        }
    })
}

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Upload', href: route('back-office.upload-manager.index') },
                { text: 'Upload Download Resolutions', href: route('back-office.upload-manager.download-resolutions.index') },
                { text: `${uploadDownloadResolution?.name}`+ " details" , active: true }
            ],
        })
    )

    pageReady.value = true
})
</script>
