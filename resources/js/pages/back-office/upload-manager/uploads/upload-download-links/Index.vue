<template>

    <Head title="uploadDownloadLinks" />
    <div class="dynamic-page back-office-upload-manager-uploads-upload-download-links-index-page">
        <div class="card shadow-sm"><div class="card-body">
            <div class="row g-3">
                <div class="col-md-12">
                    <a v-if="canCreateUploadDownloadLink(authUser)" :href="route('back-office.upload-manager.uploads.download-links.create', { uploadSlug: upload?.slug })" rel="noopener" class="btn btn-primary">
                        <FontAwesomeIcon icon="plus" class="me-2" /> Create
                    </a>
                </div>

                <div class="col-md-12">
                    <form @submit.prevent="applyFilter" class="filter-form">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.per-pages')"
                                    :multiple="false" fieldName="per_page" :selectedItem="filterForm.per_page"
                                    selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                    placeholder="Par page" error="" />
                            </div>

                            <div class="col-md-3">
                                <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.users')"
                                    :multiple="false" fieldName="created_by_id" selectedLabelKey="name"
                                    selectedValueKey="id" apiLabelKey="name" apiValueKey="id" placeholder="Created by"
                                    selectedItem="" error=""/>
                            </div>

                            <div class="col-md-3">
                                <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.upload-download-resolutions')"
                                    :multiple="false" fieldName="upload_download_resolution_id" selectedLabelKey="name"
                                    selectedValueKey="id" apiLabelKey="name" apiValueKey="id" placeholder="Upload download resolution"
                                    selectedItem="" error="" />
                            </div>

                            <div class="col-md-3">
                                <div class="input-group"><span class="input-group-text">Date</span>
                                    <input type="date" v-model="filterForm.date" class="form-control">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="d-flex justify-content-center">
                                    <button type="submit" :disabled="filterForm.processing" class="btn btn-primary">
                                        <span class="spinner-border spinner-border-sm me-2" v-if="filterForm.processing" role="status" aria-hidden="true"></span>
                                        <FontAwesomeIcon icon="filter" class="me-2" />
                                        Filter
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="col-md-12">
                    <div class="table-container">
                        <div class="table-responsive">
                        <table class="table align-middle mb-0 table-bordered table-hover table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">SL</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Resolution</th>
                                    <th scope="col">Created At</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in uploadDownloadLinks?.data || []" :key="item?.id || item?.slug || index">
                                    <td>{{ index + 1 }}</td>
                                    <td>{{ item?.name }}</td>
                                    <td>{{ item?.upload_download_resolution?.name || "N/A" }}</td>
                                    <td>{{ formatDateTime(item.created_at) }}</td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1 align-items-center">
                                            <a :href="route('back-office.upload-manager.uploads.download-links.details', { uploadSlug: upload?.slug, slug: item.slug })" class="btn btn-info btn-sm">
                                                <FontAwesomeIcon icon="info" class="me-1" /> Details
                                            </a>
                                            <a v-if="canUpdateUploadDownloadLink(authUser, upload)" :href="route('back-office.upload-manager.uploads.download-links.edit', { uploadSlug: upload?.slug, slug: item.slug })" class="btn btn-primary btn-sm">
                                                <FontAwesomeIcon icon="pen" class="me-1" /> Edit
                                            </a>
                                            <button v-if="canDeleteUploadDownloadLink(authUser, upload)" @click="confirmDelete(item)" :disabled="deleteProcessing" class="btn btn-danger btn-sm" type="button">
                                                <span v-if="deleteProcessing && deletingRow?.slug === item.slug" class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                                                <FontAwesomeIcon icon="trash" /> Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="!(uploadDownloadLinks?.data || []).length">
                                    <td colspan="5" class="text-center text-muted py-4">No records found.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                        <ModelPagination :pagination="paginationOnly" />
                    </div>
                </div>
            </div>

            <div v-if="showDeleteModal" class="modal fade show d-block" tabindex="-1" role="dialog" aria-modal="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow">
                    <div class="modal-header">
                        <h5 class="modal-title">Delete Confirmation</h5>
                        <button type="button" class="btn-close" aria-label="Close" @click="showDeleteModal = false"></button>
                    </div>
                    <div class="modal-body">
<p><strong>{{ deletingRow?.name }}</strong></p>
                <p>You are about to delete this category. This action cannot be undone.</p>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">Sync activity logs will be deleted.</li>
                </ul>
                <p><strong>Are you sure you want to proceed?</strong></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" @click="showDeleteModal = false">Cancel</button>
                        <button type="button" class="btn btn-danger" :disabled="deleteProcessing" @click="() => handleDelete(deletingRow)">Yes, Delete</button>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="showDeleteModal" class="modal-backdrop fade show"></div>
        </div></div>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import ModelPagination from '@/components/common/model/Pagination.vue'
import SelectInfinityLoadingApi from '@/components/common/multi-select/SelectInfinityLoadingApi.vue'

import { ref, computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import {
    faTrash, faFilter, faInfo,
    faPlus, faPen, faEye, faEyeSlash
} from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'
import { itemListFilterParameters } from '@/composables/useUtil'
import {
    fetchFromApi,
} from '@/composables/useSystemApi'

import { canCreateUploadDownloadLink, canUpdateUploadDownloadLink, canDeleteUploadDownloadLink } from '@/composables/useUserPermissions'

FontAwesomeLibrary.add(faTrash, faFilter, faInfo, faPlus, faPen, faEye, faEyeSlash)

defineOptions({ layout: Layout })

const deletingRow = ref(null)
const showDeleteModal = ref(false)
const deleteProcessing = ref(false)
const authUser = inject("authUser")

const { upload, uploadDownloadLinks } = defineProps({
    upload: Object,
    uploadDownloadLinks: Object,
})

const paginationOnly = computed(() => {
    if (!uploadDownloadLinks) return {}
    const { data, ...rest } = uploadDownloadLinks
    return rest
})

const filterForm = useForm({
    per_page: null,
    created_by_id: null,
    date: null,
    upload_download_resolution_id: null,
})

const applyFilter = () => {
    if (filterForm.processing) return

    const cleanParams = itemListFilterParameters(filterForm.data())
    intertiaJsRoute.get(route('back-office.upload-manager.uploads.download-links.index', { uploadSlug: upload?.slug }), cleanParams, {
        replace: true,
        preserveScroll: true,
        preserveState: true,
        onFinish: () => {
            filterForm.processing = false
        },
    })
}

const confirmDelete = (uploadDownloadLink) => {
    deletingRow.value = uploadDownloadLink
    showDeleteModal.value = true
}

const handleDelete = (uploadDownloadLink) => {
    if (!uploadDownloadLink || deleteProcessing.value) return

    deleteProcessing.value = true
    intertiaJsRoute.delete(route('back-office.upload-manager.uploads.download-links.delete', { uploadSlug: upload?.slug, slug: uploadDownloadLink?.slug }), {
        onFinish: () => {
            showDeleteModal.value = false
            deletingRow.value = null
            deleteProcessing.value = false
        }
    })
}

onMounted(async () => {
    const urlParams = new URLSearchParams(window.location.search)

    filterForm.per_page = urlParams.get('per_page') || null
    filterForm.created_by_id = urlParams.get('created_by_id') || null
    filterForm.date = urlParams.get('date') || null
    filterForm.upload_download_resolution_id = urlParams.get('upload_download_resolution_id') || null

    if (filterForm.created_by_id) {
        const rCreatedBy = await fetchFromApi(
            route('search.user', { slugOrId: filterForm.created_by_id })
        )
        filterForm.created_by_id = rCreatedBy || null
    }

    if (filterForm.upload_download_resolution_id) {
        const rUploadDownloadResolution = await fetchFromApi(
            route('search.upload-download-resolution', { slugOrId: filterForm.upload_download_resolution_id })
        )
        filterForm.upload_download_resolution_id = rUploadDownloadResolution || null
    }

    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Upload manager', href: route('back-office.upload-manager.index') },
                { text: 'Uploads', href: route('back-office.upload-manager.uploads.index') },
                { text: upload?.name, href: route('back-office.upload-manager.uploads.details', { slug: upload?.slug }) },
                { text: 'Upload Download Links', active: true },
            ],
        })
    )

})
</script>
