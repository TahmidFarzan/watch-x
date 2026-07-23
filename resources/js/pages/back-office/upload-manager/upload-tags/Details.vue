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

import { canUpdateUploadTag, canDeleteUploadTag } from '@/composables/useUserPermissions'

FontAwesomeLibrary.add(faTrash, faPen, faEye, faEyeSlash)

defineOptions({ layout: Layout })

const showDeleteModal = ref(false)
const deleteProcessing = ref(false)
const activeProcessing = ref(false)
const inactiveProcessing = ref(false)

const authUser = inject("authUser")

const { uploadTag } = defineProps({
    uploadTag: Object,
})

const handleDelete = () => {
    deleteProcessing.value = true
    intertiaJsRoute.delete(route('back-office.upload-manager.tags.delete', { slug: uploadTag?.slug }), {
        onFinish: () => {
            deleteProcessing.value = false
        }
    })
}

const handleActive = () => {
    activeProcessing.value = true
    intertiaJsRoute.patch(route('back-office.upload-manager.tags.active', { slug: uploadTag?.slug }), {}, {
        onFinish: () => {
            activeProcessing.value = false
        }
    })
}

const handleInactive = () => {
    inactiveProcessing.value = true
    intertiaJsRoute.patch(route('back-office.upload-manager.tags.inactive', { slug: uploadTag?.slug }), {}, {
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
                { text: 'Upload manager', href: route('back-office.upload-manager.index') },
                { text: 'Tags', href: route('back-office.upload-manager.tags.index') },
                { text: `${uploadTag?.name}` + " details", active: true }
            ],
        })
    )
})
</script>

<template>

    <Head :title="`${uploadTag?.name}` + ' details'" />
    <div class="dynamic-page back-office-upload-manager-upload-tags-details-page">
        <div class="border border-1 rounded-1 p-2">
            <div class="card mb-2">
                <div class="card-header fw-semibold">Basic Information</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="border border-1 rounded-1 p-2">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <strong>Name</strong>:
                                        {{ uploadTag?.name || 'N/A' }}
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Active</strong>:
                                        {{ uploadTag?.is_active ? 'Yes' : 'No' }}
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border border-1 rounded-1 p-2">
                                <h5>Brief</h5>
                                {{ uploadTag?.brief || 'N/A' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border border-1 rounded-1 p-2">
                                <h5>Description</h5>
                                {{ uploadTag?.description || 'N/A' }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border border-1 rounded-1 p-2">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <strong>SEO Title</strong>:
                                        {{ uploadTag?.seo_title || 'N/A' }}
                                    </li>
                                    <li class="list-group-item">
                                        <strong>SEO Brief</strong>:
                                        {{ uploadTag?.seo_brief || 'N/A' }}
                                    </li>
                                    <li class="list-group-item">
                                        <strong>SEO Keywords</strong>:
                                        {{ uploadTag?.seo_keywords || 'N/A' }}
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-2">
                <div class="card-header fw-semibold">System Information</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-2 border border-1 rounded-2">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <strong>Created At</strong>:
                                        {{
                                            uploadTag?.created_at ?
                                                formatDateTime(uploadTag?.created_at) : 'N/A'
                                        }}
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Created By</strong>:
                                        {{ uploadTag?.created_by?.name || 'N/A' }}
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-2 border border-1 rounded-2">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <strong>Updated At</strong>:
                                        {{
                                            uploadTag?.updated_at ? formatDateTime(uploadTag?.updated_at) : 'N/A'
                                        }}
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Updated By</strong>:
                                        {{
                                            uploadTag?.latest_activity_log?.causer?.name || 'N/A'
                                        }}
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card  mb-2">
                <div class="card-header fw-semibold">Activity Logs</div>
                <div class="card-body">
                    <RecentActivities :model-type="'upload-tag'" :model="uploadTag" />
                </div>
            </div>

            <div class="p-2 border border-1 rounded-2">
                <div class="btn-group">
                    <a v-if="canUpdateUploadTag(authUser, uploadTag)"
                        :href="route('back-office.upload-manager.tags.edit', { slug: uploadTag?.slug })"
                        class="btn btn-outline-primary">
                        <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                    </a>

                    <button v-if="uploadTag?.is_active && canUpdateUploadTag(authUser, uploadTag)"
                        @click="handleInactive" :disabled="inactiveProcessing" class="btn btn-outline-secondary"
                        type="button">
                        <FontAwesomeIcon icon="eye-slash" class="me-2" />
                        <span v-if="inactiveProcessing" class="spinner-border spinner-border-sm me-2" role="status"
                            aria-hidden="true"></span> Inactive
                    </button>
                    <button v-if="!uploadTag?.is_active && canUpdateUploadTag(authUser, uploadTag)"
                        @click="handleActive" :disabled="activeProcessing" class="btn btn-outline-success"
                        type="button">
                        <FontAwesomeIcon icon="eye" class="me-2" />
                        <span v-if="activeProcessing" class="spinner-border spinner-border-sm me-2" role="status"
                            aria-hidden="true"></span> Active
                    </button>

                    <button v-if="canDeleteUploadTag(authUser, uploadTag)" @click="showDeleteModal = true"
                        class="btn btn-outline-danger" type="button">
                        <FontAwesomeIcon icon="trash" class="me-2" /> Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <Teleport to="body">
        <div v-if="showDeleteModal" class="modal fade show d-block" tabindex="-1" role="dialog" aria-modal="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow">
                    <div class="modal-header">
                        <h5 class="modal-title">Delete Confirmation</h5>
                        <button type="button" class="btn-close" aria-label="Close"
                            @click="showDeleteModal = false"></button>
                    </div>
                    <div class="modal-body">
                        <p>You are about to delete this tag. This action cannot be undone.</p>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">Sync activity logs will be deleted.</li>
                        </ul>
                        <p><strong>Are you sure you want to proceed?</strong></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary"
                            @click="showDeleteModal = false">Cancel</button>
                        <button type="button" class="btn btn-danger" :disabled="deleteProcessing"
                            @click="handleDelete"><span v-if="deleteProcessing"
                                class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                            Delete</button>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="showDeleteModal" class="modal-backdrop fade show"></div>
    </Teleport>
</template>
