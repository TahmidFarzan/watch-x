<template>

    <Head :title="`${uploadCategory?.name}` + ' details'" />
    <div class="dynamic-page back-office-upload-manager-upload-categories-details-page">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-12">
                        <div class="card shadow-sm">
                            <div class="card-header fw-semibold">Basic Information</div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="card shadow-sm">
                                            <div class="card-body">
                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item">
                                                        <strong>Name</strong>:
                                                        {{ uploadCategory?.name || 'N/A' }}
                                                    </li>
                                                    <li class="list-group-item">
                                                        <strong>Parent</strong>:
                                                        {{ uploadCategory?.parent?.name || 'N/A' }}
                                                    </li>
                                                    <li class="list-group-item">
                                                        <strong>Active</strong>:
                                                        {{ uploadCategory?.is_active ? 'Yes' : 'No' }}
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                    <div v-if="uploadCategory?.thumbnail_url" class="col-md-6">
                                        <div class="card shadow-sm">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-center">
                                                    <figure class="figure">
                                                        <MediaBlurImage :src="uploadCategory.thumbnail_url"
                                                            :alt="uploadCategory?.name" />
                                                        <figcaption class="figure-caption text-center">
                                                            {{ uploadCategory?.name }}
                                                        </figcaption>
                                                    </figure>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="card shadow-sm">
                                            <div class="card-body">
                                                <h5>Brief</h5>
                                                {{ uploadCategory?.brief || 'N/A' }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="card shadow-sm">
                                            <div class="card-body">
                                                <h5>Description</h5>
                                                {{ uploadCategory?.description || 'N/A' }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="card shadow-sm">
                                            <div class="card-body">
                                                <h5>Tree</h5>
                                                <div v-for="node in uploadCategory?.bloodline || []" :key="node.id"
                                                    class="badge bg-primary p-2 m-2">
                                                    {{ node.name }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="card shadow-sm">
                                            <div class="card-body">
                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item">
                                                        <strong>SEO Title</strong>:
                                                        {{ uploadCategory?.seo_title || 'N/A' }}
                                                    </li>
                                                    <li class="list-group-item">
                                                        <strong>SEO Brief</strong>:
                                                        {{ uploadCategory?.seo_brief || 'N/A' }}
                                                    </li>
                                                    <li class="list-group-item">
                                                        <strong>SEO Keywords</strong>:
                                                        {{ uploadCategory?.seo_keywords || 'N/A' }}
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="card shadow-sm">
                            <div class="card-header fw-semibold">System Information</div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="p-2 border border-1 rounded-2">
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item">
                                                    <strong>Created At</strong>:
                                                    {{ uploadCategory?.created_at ?
                                                    formatDateTime(uploadCategory.created_at) : 'N/A' }}
                                                </li>
                                                <li class="list-group-item">
                                                    <strong>Created By</strong>:
                                                    {{ uploadCategory?.created_by?.name || 'N/A' }}
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="p-2 border border-1 rounded-2">
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item">
                                                    <strong>Updated At</strong>:
                                                    {{ uploadCategory?.updated_at ?
                                                    formatDateTime(uploadCategory.updated_at) : 'N/A' }}
                                                </li>
                                                <li class="list-group-item">
                                                    <strong>Updated By</strong>:
                                                    {{ uploadCategory?.updated_by?.name || 'N/A' }}
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="card shadow-sm">
                            <div class="card-header fw-semibold">Activity Logs</div>
                            <div class="card-body">
                                <RecentActivities :model-type="'upload-category'" :model="uploadCategory" />
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <div class="btn-group">
                                    <a v-if="canUpdateUploadCategory(authUser, uploadCategory)"
                                        :href="route('back-office.upload-manager.categories.edit', { slug: uploadCategory?.slug })"
                                        class="btn btn-outline-primary">
                                        <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                                    </a>

                                    <button
                                        v-if="uploadCategory?.is_active && canUpdateUploadCategory(authUser, uploadCategory)"
                                        @click="handleInactive" :disabled="inactiveProcessing"
                                        class="btn btn-outline-secondary" type="button">
                                        <FontAwesomeIcon icon="eye-slash" class="me-2" />
                                        <span v-if="inactiveProcessing" class="spinner-border spinner-border-sm me-2"
                                            role="status" aria-hidden="true"></span> Inactive
                                    </button>
                                    <button
                                        v-if="!uploadCategory?.is_active && canUpdateUploadCategory(authUser, uploadCategory)"
                                        @click="handleActive" :disabled="activeProcessing"
                                        class="btn btn-outline-success" type="button">
                                        <FontAwesomeIcon icon="eye" class="me-2" />
                                        <span v-if="activeProcessing" class="spinner-border spinner-border-sm me-2"
                                            role="status" aria-hidden="true"></span> Active
                                    </button>

                                    <button v-if="canDeleteUploadCategory(authUser, uploadCategory)"
                                        @click="showDeleteModal = true" class="btn btn-outline-danger" type="button">
                                        <FontAwesomeIcon icon="trash" class="me-2" /> Delete
                                    </button>
                                </div>

                                <div v-if="showDeleteModal" class="modal fade show d-block" tabindex="-1" role="dialog"
                                    aria-modal="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content shadow">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Delete Confirmation</h5>
                                                <button type="button" class="btn-close" aria-label="Close"
                                                    @click="showDeleteModal = false"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>You are about to delete this category. This action cannot be undone.
                                                </p>
                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item">Sync activity logs will be deleted.</li>
                                                    <li class="list-group-item">Sync descendants will be deleted.</li>
                                                </ul>
                                                <p><strong>Are you sure you want to proceed?</strong></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-outline-secondary"
                                                    @click="showDeleteModal = false">Cancel</button>
                                                <button type="button" class="btn btn-danger"
                                                    :disabled="deleteProcessing" @click="handleDelete"><span
                                                        v-if="deleteProcessing"
                                                        class="spinner-border spinner-border-sm me-2" role="status"
                                                        aria-hidden="true"></span> Delete</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div v-if="showDeleteModal" class="modal-backdrop fade show"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import MediaBlurImage from '@/components/common/media/BlurImage.vue'
import RecentActivities from '@/components/back-office/activity-log/RecentModelActivities.vue'


import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faTrash, faPen, faEye, faEyeSlash } from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'

import { canUpdateUploadCategory, canDeleteUploadCategory } from '@/composables/useUserPermissions'

FontAwesomeLibrary.add(faTrash, faPen, faEye, faEyeSlash)

defineOptions({ layout: Layout })

const showDeleteModal = ref(false)
const deleteProcessing = ref(false)
const activeProcessing = ref(false)
const inactiveProcessing = ref(false)

const authUser = inject("authUser")

const { uploadCategory } = defineProps({
    uploadCategory: Object,
})

const handleDelete = () => {
    deleteProcessing.value = true
    intertiaJsRoute.delete(route('back-office.upload-manager.categories.delete', { slug: uploadCategory?.slug }), {
        onFinish: () => {
            deleteProcessing.value = false
        }
    })
}

const handleActive = () => {
    activeProcessing.value = true
    intertiaJsRoute.patch(route('back-office.upload-manager.categories.active', { slug: uploadCategory?.slug }), {
        onFinish: () => {
            activeProcessing.value = false
        }
    })
}

const handleInactive = () => {
    inactiveProcessing.value = true
    intertiaJsRoute.patch(route('back-office.upload-manager.categories.inactive', { slug: uploadCategory?.slug }), {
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
                { text: 'Upload manager', href: route('back-office.upload-manager.index') },
                { text: 'Categories', href: route('back-office.upload-manager.categories.index') },
                { text: `${uploadCategory?.name}` + " details", active: true }
            ],
        })
    )
})
</script>
