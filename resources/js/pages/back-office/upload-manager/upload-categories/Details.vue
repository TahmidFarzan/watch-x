<template>

    <Head :title="`${uploadCategory?.name}` + ' details'" />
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
                                            {{ uploadCategory?.name || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Parent</strong>:
                                            {{ uploadCategory?.parent?.name || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Active</strong>:
                                            {{ uploadCategory?.is_active ? 'Yes' : 'No' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </BCard>
                            </BCol>

                            <BCol md="6" v-if="uploadCategory?.thumbnail_url">
                                <BCard>
                                    <div class="d-flex justify-content-center">
                                        <figure class="figure">
                                            <MediaBlurImage :src="uploadCategory.thumbnail_url" :alt="uploadCategory?.name" />
                                            <figcaption class="figure-caption text-center">
                                                {{ uploadCategory?.name }}
                                            </figcaption>
                                        </figure>
                                    </div>
                                </BCard>
                            </BCol>

                            <BCol md="6">
                                <BCard>
                                    <h5>Brief</h5>
                                    {{ uploadCategory?.brief || 'N/A' }}
                                </BCard>
                            </BCol>

                            <BCol md="6">
                                <BCard>
                                    <h5>Description</h5>
                                    {{ uploadCategory?.description || 'N/A' }}
                                </BCard>
                            </BCol>

                            <BCol md="6">
                                <BCard>
                                    <h5>Tree</h5>
                                    <div v-for="node in uploadCategory?.bloodline || []" :key="node.id"
                                        class="badge bg-primary p-2 m-2">
                                        {{ node.name }}
                                    </div>
                                </BCard>
                            </BCol>

                            <BCol md="6">
                                <BCard>
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>SEO Title</strong>:
                                            {{ uploadCategory?.seo_title || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>SEO Brief</strong>:
                                            {{ uploadCategory?.seo_brief || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>SEO Keywords</strong>:
                                            {{ uploadCategory?.seo_keywords || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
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
                                            {{ uploadCategory?.created_at ? formatDateTime(uploadCategory.created_at) : 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Created By</strong>:
                                            {{ uploadCategory?.created_by?.name || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>

                            <BCol md="6">
                                <div class="p-2 border border-1 rounded-2">
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Updated At</strong>:
                                            {{ uploadCategory?.updated_at ? formatDateTime(uploadCategory.updated_at) : 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Updated By</strong>:
                                            {{ uploadCategory?.updated_by?.name || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>
                        </BRow>
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="Activity Logs" header-tag="header">
                        <RecentActivities :model-type="'upload-category'" :model="uploadCategory" />
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard>
                        <BButtonGroup>
                            <BButton v-if="canUpdateUploadCategory(authUser,uploadCategory)" variant="outline-primary"
                                :href="route('back-office.upload-manager.categories.edit', { slug: uploadCategory?.slug })">
                                <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                            </BButton>

                            <BButton v-if="uploadCategory?.is_active && canUpdateUploadCategory(authUser,uploadCategory)" variant="outline-secondary"
                                @click="handleInactive" :disabled="inactiveProcessing">
                                <FontAwesomeIcon icon="eye-slash" class="me-2" />
                                <BSpinner small v-if="inactiveProcessing" class="me-2" /> Inactive
                            </BButton>
                            <BButton v-if="!uploadCategory?.is_active && canUpdateUploadCategory(authUser,uploadCategory)" variant="outline-success" @click="handleActive"
                                :disabled="activeProcessing">
                                <FontAwesomeIcon icon="eye" class="me-2" />
                                <BSpinner small v-if="activeProcessing" class="me-2" /> Active
                            </BButton>

                            <BButton v-if="canDeleteUploadCategory(authUser,uploadCategory)" variant="outline-danger" @click="showDeleteModal = true">
                                <FontAwesomeIcon icon="trash" class="me-2" /> Delete
                            </BButton>
                        </BButtonGroup>

                        <BModal v-if="canDeleteUploadCategory(authUser,uploadCategory)" v-model="showDeleteModal" title="Delete Confirmation" @ok="handleDelete"
                            :ok-disabled="deleteProcessing" ok-title="Delete" cancel-title="Cancel" ok-variant="danger"
                            cancel-variant="secondary">
                            <template #ok-content>
                                <BSpinner v-if="deleteProcessing" small class="me-2" /> Delete
                            </template>
                            <p>You are about to delete this category. This action cannot be undone.</p>
                            <BListGroup flush>
                                <BListGroupItem>Sync activity logs will be deleted.</BListGroupItem>
                                <BListGroupItem>Sync descendants will be deleted.</BListGroupItem>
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
