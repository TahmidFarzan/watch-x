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
                                            {{ upload?.name || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Released date</strong>:
                                            {{ upload?.released_date ? formatDate(upload.released_date) : 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Active</strong>:
                                            {{ upload?.is_active ? 'Yes' : 'No' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Trending</strong>:
                                            {{ upload?.is_trending ? 'Yes' : 'No' }}
                                        </BListGroupItem>

                                        <BListGroupItem>
                                            <strong>New released</strong>:
                                            {{ upload?.is_latest_release ? 'Yes' : 'No' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </BCard>
                            </BCol>

                            <BCol md="6">
                                <BCard>
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Upload category</strong>:
                                            {{ upload?.upload_category?.name_tree || 'N/A' }}
                                        </BListGroupItem>

                                        <BListGroupItem>
                                            <strong>Upload Tags</strong>:
                                            <div v-for="uploadTag in upload?.upload_tags || []" :key="uploadTag.id"
                                                class="badge bg-primary p-2 m-2">
                                                {{ uploadTag.name }}
                                            </div>
                                        </BListGroupItem>

                                    </BListGroup>
                                </BCard>
                            </BCol>

                            <BCol md="12">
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
                            </BCol>

                            <BCol md="12">
                                <BCard>
                                    <h5>Brief</h5>
                                    {{ upload?.brief || 'N/A' }}
                                </BCard>
                            </BCol>

                            <BCol md="12">
                                <BCard>
                                    <h5>Description</h5>
                                    <div v-html="upload?.description || 'N/A'"></div>
                                </BCard>
                            </BCol>

                            <BCol md="12">
                                <BRow class="g-3">
                                    <BCol md="6" v-if="upload?.feature_image_url">
                                        <BCard>
                                            <h3>Feature image</h3>

                                            <div class="d-flex justify-content-center">
                                                <figure class="figure">
                                                    <MediaBlurImage :src="upload?.feature_image_url" :alt="upload?.name" />

                                                    <figcaption class="figure-caption text-center">
                                                        {{ upload?.name }}
                                                    </figcaption>
                                                </figure>
                                            </div>
                                        </BCard>
                                    </BCol>

                                    <BCol md="6" v-if="upload?.social_thumbnail_url">
                                        <BCard>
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
                                        </BCard>
                                    </BCol>

                                </BRow>
                            </BCol>

                            <BCol md="6">
                                <BCard>
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>SEO Title</strong>:
                                            {{ upload?.seo_title || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>SEO Brief</strong>:
                                            {{ upload?.seo_brief || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>SEO Keywords</strong>:
                                            {{ upload?.seo_keywords || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </BCard>
                            </BCol>
                        </BRow>
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="Upload Download Link" header-tag="header">
                        <UploadRecentUploadDownloadLinks :upload="upload" />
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
                                            {{ upload?.created_at ? formatDateTime(upload.created_at) : 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Created By</strong>:
                                            {{ upload?.created_by?.name || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>

                            <BCol md="6">
                                <div class="p-2 border border-1 rounded-2">
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Updated At</strong>:
                                            {{ upload?.updated_at ? formatDateTime(upload.updated_at) : 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Updated By</strong>:
                                            {{ upload?.updated_by?.name || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>
                        </BRow>
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="Activity Logs" header-tag="header">
                        <RecentActivities :model-type="'upload'" :model="upload" />
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard>
                        <BButtonGroup>
                            <BButton v-if="canUpdateUpload(authUser,upload)" variant="outline-primary"
                                :href="route('back-office.upload-manager.uploads.edit', { slug: upload?.slug })">
                                <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                            </BButton>

                            <BButton v-if="upload?.is_active && canUpdateUpload(authUser,upload)" variant="outline-secondary" @click="handleInactive"
                                :disabled="inactiveProcessing">
                                <FontAwesomeIcon icon="eye-slash" class="me-2" />
                                <BSpinner small v-if="inactiveProcessing" class="me-2" /> Inactive
                            </BButton>
                            <BButton v-if="!upload?.is_active && canUpdateUpload(authUser,upload)" variant="outline-success" @click="handleActive"
                                :disabled="activeProcessing">
                                <FontAwesomeIcon icon="eye" class="me-2" />
                                <BSpinner small v-if="activeProcessing" class="me-2" /> Active
                            </BButton>

                            <BButton v-if="canDeleteUpload(authUser,upload)" variant="outline-danger" @click="showDeleteModal = true">
                                <FontAwesomeIcon icon="trash" class="me-2" /> Delete
                            </BButton>

                            <BButton v-if="canAccessUploadDownloadLink(authUser)" variant="outline-primary"
                                :href="route('back-office.upload-manager.uploads.download-links.index', { uploadSlug: upload?.slug })">
                                <FontAwesomeIcon icon="list" class="me-2" /> Download Link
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
                                <BListGroupItem>Sync upload download links will be deleted.</BListGroupItem>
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
