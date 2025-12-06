<template>

    <Head :title="`${upload?.name}` + ' details'" />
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
                                            {{ uploadServer?.name || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Upload</strong>:
                                            {{ uploadServer?.upload?.name ||  'N/A'}}
                                        </BListGroupItem>

                                        <BListGroupItem>
                                            <strong>Url</strong>:
                                            {{ uploadServer?.url || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Sort url</strong>:
                                            {{ uploadServer?.sort_url || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </BCard>
                            </BCol>

                            <BCol md="6">
                                <Preview :uploadServer="uploadServer" />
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
                                            {{ uploadServer?.created_at ? formatDateTime(uploadServer.created_at) : 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Created By</strong>: {{ uploadServer?.created_by?.name || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>

                            <BCol md="6">
                                <div class="p-2 border border-1 rounded-2">
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Updated At</strong>:
                                            {{ uploadServer?.updated_at ? formatDateTime(uploadServer.updated_at) : 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Updated By</strong>: {{ uploadServer?.updated_by?.name || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>
                        </BRow>
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="Activity Logs" header-tag="header">
                        <RecentActivities :model-slug="'upload-server'" :model="uploadServer" />
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard>
                        <BButtonGroup>
                            <BButton variant="outline-primary"
                                :href="route('back-office.upload-manager.uploads.servers.edit', { uploadSlug: upload?.slug ,slug: uploadServer?.slug })">
                                <FontAwesomeIcon icon="pen" class="me-2" /> Edit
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
                            <p>You are about to delete this category. This action cannot be undone.</p>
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
import Preview from '@/components/common/upload-server/Preview.vue'
import RecentActivities from '@/components/back-office/activity-log/RecentModelActivities.vue'

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faTrash, faPen, faEye, faEyeSlash } from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'

FontAwesomeLibrary.add(faTrash, faPen, faEye, faEyeSlash)

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const showDeleteModal = ref(false)
const deleteProcessing = ref(false)

const { upload, uploadServer} = defineProps({
    upload: Object,
    uploadServer: Object,
})

const handleDelete = () => {
    deleteProcessing.value = true
    intertiaJsRoute.delete(route('back-office.upload-manager.uploads.servers.delete', { uploadSlug: upload?.slug,slug: uploadServer?.slug }), {
        onFinish: () => {
            deleteProcessing.value = false
        }
    })
}

onMounted(async () => {

    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Upload manager', href: route('back-office.upload-manager.index') },
                { text: 'Uploads', href: route('back-office.upload-manager.uploads.index') },
                { text:  upload?.name, href: route('back-office.upload-manager.uploads.details',{slug:upload?.slug}) },
                { text: 'Upload servers', href: route('back-office.upload-manager.uploads.servers.index',{uploadSlug:upload?.slug}) },
                { text: `${uploadServer?.name}` + " details", active: true }
            ],
        })
    )
    pageReady.value = true
})
</script>
