<template>

    <Head :title="`${upload?.name}` + ' details'" />
    <div class="dynamic-page back-office-upload-manager-uploads-details-page">
        <div class="card shadow-sm"><div class="card-body">
            <div class="row g-3">

                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-header fw-semibold">Basic Information</div><div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="card shadow-sm"><div class="card-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <strong>Name</strong>:
                                            {{ upload?.name || 'N/A' }}
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Released date</strong>:
                                            {{ upload?.released_date ? formatDate(upload.released_date) : 'N/A' }}
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Active</strong>:
                                            {{ upload?.is_active ? 'Yes' : 'No' }}
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Trending</strong>:
                                            {{ upload?.is_trending ? 'Yes' : 'No' }}
                                        </li>

                                        <li class="list-group-item">
                                            <strong>New released</strong>:
                                            {{ upload?.is_latest_release ? 'Yes' : 'No' }}
                                        </li>
                                    </ul>
                                </div></div>
                            </div>

                            <div class="col-md-6">
                                <div class="card shadow-sm"><div class="card-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <strong>Upload category</strong>:
                                            {{ upload?.upload_category?.name_tree || 'N/A' }}
                                        </li>

                                        <li class="list-group-item">
                                            <strong>Upload Tags</strong>:
                                            <div v-for="uploadTag in upload?.upload_tags || []" :key="uploadTag.id"
                                                class="badge bg-primary p-2 m-2">
                                                {{ uploadTag.name }}
                                            </div>
                                        </li>

                                    </ul>
                                </div></div>
                            </div>

                            <div class="col-md-12">
                                <span v-if="upload?.is_trending == true" class="badge text-white bg-danger m-1">
                                    Trending
                                </span>
                                <span v-if="upload?.is_latest_release == true" class="badge text-white bg-primary m-1">
                                    Latest release
                                </span>
                                <span v-if="upload?.is_populer" class="badge text-white bg-info m-1">
                                    Populer
                                </span>
                                <span v-if="upload?.is_latest_added" class="badge text-white bg-secondary m-1">
                                    Latest Added
                                </span>
                            </div>

                            <div class="col-md-12">
                                <div class="card shadow-sm"><div class="card-body">
                                    <h5>Brief</h5>
                                    {{ upload?.brief || 'N/A' }}
                                </div></div>
                            </div>

                            <div class="col-md-12">
                                <div class="card shadow-sm"><div class="card-body">
                                    <h5>Description</h5>
                                    <div v-html="upload?.description || 'N/A'"></div>
                                </div></div>
                            </div>

                            <div class="col-md-12">
                                <div class="row g-3">
                                    <div v-if="upload?.feature_image_url" class="col-md-6">
                                        <div class="card shadow-sm"><div class="card-body">
                                            <h3>Feature image</h3>

                                            <div class="d-flex justify-content-center">
                                                <figure class="figure">
                                                    <MediaBlurImage :src="upload?.feature_image_url" :alt="upload?.name" />

                                                    <figcaption class="figure-caption text-center">
                                                        {{ upload?.name }}
                                                    </figcaption>
                                                </figure>
                                            </div>
                                        </div></div>
                                    </div>

                                    <div v-if="upload?.social_thumbnail_url" class="col-md-6">
                                        <div class="card shadow-sm"><div class="card-body">
                                            <h3>Social thumbnail</h3>
                                            <div class="d-flex justify-content-center">
                                                <figure class="figure">
                                                    <MediaBlurImage :src="upload?.social_thumbnail_url"
                                                        :poster="upload?.social_thumbnail_url" :alt="upload?.name" />
                                                    <figcaption class="figure-caption text-center">
                                                        {{ upload?.name }}
                                                    </figcaption>
                                                </figure>
                                            </div>
                                        </div></div>
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card shadow-sm"><div class="card-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <strong>SEO Title</strong>:
                                            {{ upload?.seo_title || 'N/A' }}
                                        </li>
                                        <li class="list-group-item">
                                            <strong>SEO Brief</strong>:
                                            {{ upload?.seo_brief || 'N/A' }}
                                        </li>
                                        <li class="list-group-item">
                                            <strong>SEO Keywords</strong>:
                                            {{ upload?.seo_keywords || 'N/A' }}
                                        </li>
                                    </ul>
                                </div></div>
                            </div>
                        </div>
                    </div></div>
                </div>

                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-header fw-semibold">Upload Download Link</div><div class="card-body">
                        <UploadRecentUploadDownloadLinks :upload="upload" />
                    </div></div>
                </div>

                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-header fw-semibold">System Information</div><div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-2 border border-1 rounded-2">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <strong>Created At</strong>:
                                            {{ upload?.created_at ? formatDateTime(upload.created_at) : 'N/A' }}
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Created By</strong>:
                                            {{ upload?.created_by?.name || 'N/A' }}
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-2 border border-1 rounded-2">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <strong>Updated At</strong>:
                                            {{ upload?.updated_at ? formatDateTime(upload.updated_at) : 'N/A' }}
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Updated By</strong>:
                                            {{ upload?.updated_by?.name || 'N/A' }}
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div></div>
                </div>

                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-header fw-semibold">Activity Logs</div><div class="card-body">
                        <RecentActivities :model-type="'upload'" :model="upload" />
                    </div></div>
                </div>

                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-body">
                        <div class="btn-group">
                            <a v-if="canUpdateUpload(authUser,upload)" :href="route('back-office.upload-manager.uploads.edit', { slug: upload?.slug })" class="btn btn-outline-primary">
                                <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                            </a>

                            <button v-if="upload?.is_active && canUpdateUpload(authUser,upload)" @click="handleInactive" :disabled="inactiveProcessing" class="btn btn-outline-secondary" type="button">
                                <FontAwesomeIcon icon="eye-slash" class="me-2" />
                                <span v-if="inactiveProcessing" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Inactive
                            </button>
                            <button v-if="!upload?.is_active && canUpdateUpload(authUser,upload)" @click="handleActive" :disabled="activeProcessing" class="btn btn-outline-success" type="button">
                                <FontAwesomeIcon icon="eye" class="me-2" />
                                <span v-if="activeProcessing" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Active
                            </button>

                            <button v-if="canDeleteUpload(authUser,upload)" @click="showDeleteModal = true" class="btn btn-outline-danger" type="button">
                                <FontAwesomeIcon icon="trash" class="me-2" /> Delete
                            </button>

                            <a v-if="canAccessUploadDownloadLink(authUser)" :href="route('back-office.upload-manager.uploads.download-links.index', { uploadSlug: upload?.slug })" class="btn btn-outline-primary">
                                <FontAwesomeIcon icon="list" class="me-2" /> Download Link
                            </a>
                        </div>

                        <div v-if="showDeleteModal" class="modal fade show d-block" tabindex="-1" role="dialog" aria-modal="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow">
                    <div class="modal-header">
                        <h5 class="modal-title">Delete Confirmation</h5>
                        <button type="button" class="btn-close" aria-label="Close" @click="showDeleteModal = false"></button>
                    </div>
                    <div class="modal-body">
<p>You are about to delete this category. This action cannot be undone.</p>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Sync upload download links will be deleted.</li>
                                <li class="list-group-item">Sync activity logs will be deleted.</li>
                            </ul>
                            <p><strong>Are you sure you want to proceed?</strong></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" @click="showDeleteModal = false">Cancel</button>
                        <button type="button" class="btn btn-danger" :disabled="deleteProcessing" @click="handleDelete"><span v-if="deleteProcessing" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Delete</button>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="showDeleteModal" class="modal-backdrop fade show"></div>
                    </div></div>
                </div>
            </div>
        </div></div>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import MediaBlurImage from '@/components/common/media/BlurImage.vue'

import UploadRecentUploadDownloadLinks from '@/components/back-office/upload/RecentUploadDownloadLinks.vue'
import RecentActivities from '@/components/back-office/activity-log/RecentModelActivities.vue'

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faTrash, faPen, faEye, faEyeSlash, faList } from '@fortawesome/free-solid-svg-icons'

import { formatDate, formatDateTime } from '@/composables/useDateTime'

import { canUpdateUpload, canDeleteUpload, canAccessUploadDownloadLink } from '@/composables/useUserPermissions'

FontAwesomeLibrary.add(faTrash, faPen, faEye, faEyeSlash, faList)

defineOptions({ layout: Layout })

const showDeleteModal = ref(false)
const deleteProcessing = ref(false)
const activeProcessing = ref(false)
const inactiveProcessing = ref(false)

const authUser = inject("authUser")

const { upload } = defineProps({
    upload: Object,
})

const handleDelete = () => {
    deleteProcessing.value = true
    intertiaJsRoute.delete(route('back-office.upload-manager.uploads.delete', { slug: upload?.slug }), {
        onFinish: () => {
            deleteProcessing.value = false
        }
    })
}

const handleActive = () => {
    activeProcessing.value = true
    intertiaJsRoute.patch(route('back-office.upload-manager.uploads.active', { slug: upload?.slug }), {
        onFinish: () => {
            activeProcessing.value = false
        }
    })
}

const handleInactive = () => {
    inactiveProcessing.value = true
    intertiaJsRoute.patch(route('back-office.upload-manager.uploads.inactive', { slug: upload?.slug }), {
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
                { text: 'Uploads', href: route('back-office.upload-manager.uploads.index') },
                { text: `${upload?.name}` + " details", active: true }
            ],
        })
    )
})
</script>

<style scoped>
.dynamic-page figure.figure {
    width: 100%;
    aspect-ratio: 16 / 9;
    background: #f4f4f4;
    overflow: hidden;
    border-radius: 10px;
}
</style>
