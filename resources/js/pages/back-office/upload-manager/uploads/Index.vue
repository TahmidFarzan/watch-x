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
    faPlus, faPen, faEye, faEyeSlash,
    faList
} from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'
import { itemListFilterParameters } from '@/composables/useUtil'
import {
    fetchFromApi,
} from '@/composables/useSystemApi'

import { canCreateUpload, canUpdateUpload, canDeleteUpload, canAccessUploadDownloadLink } from '@/composables/useUserPermissions'

FontAwesomeLibrary.add(faTrash, faFilter, faInfo, faPlus, faPen, faEye, faEyeSlash, faList)

defineOptions({ layout: Layout })

const deletingRow = ref(null)
const showDeleteModal = ref(false)
const deleteProcessing = ref(false)

const activeProcessing = ref(null)
const inactiveProcessing = ref(null)

const authUser = inject("authUser")

const { uploads } = defineProps({
    uploads: Object,
})

const paginationOnly = computed(() => {
    if (!uploads) return {}
    const { data, ...rest } = uploads
    return rest
})

const filterForm = useForm({
    per_page: null,
    created_by_id: null,
    upload_category_id: null,
    date: null,
    search: null,
    is_active: null,
    is_trending: null,
    is_populer: null,
    is_latest_release: null,
})

const applyFilter = () => {
    if (filterForm.processing) return

    const cleanParams = itemListFilterParameters(filterForm.data())
    intertiaJsRoute.get(route('back-office.upload-manager.uploads.index'), cleanParams, {
        replace: true,
        preserveScroll: true,
        preserveState: true,
        onFinish: () => {
            filterForm.processing = false
        },
    })
}

const confirmDelete = (upload) => {
    deletingRow.value = upload
    showDeleteModal.value = true
}

const handleDelete = (upload) => {
    if (!upload || deleteProcessing.value) return

    deleteProcessing.value = true
    intertiaJsRoute.delete(route('back-office.upload-manager.uploads.delete', { slug: upload?.slug }), {
        onFinish: () => {
            showDeleteModal.value = false
            deletingRow.value = null
            deleteProcessing.value = false
        }
    })
}

const handleInactive = (upload) => {
    if (inactiveProcessing.value) return
    inactiveProcessing.value = true

    intertiaJsRoute.patch(route('back-office.upload-manager.uploads.inactive', { slug: upload?.slug }), {}, {
        onFinish: () => {
            inactiveProcessing.value = false
        },
    })
}

const handleActive = (upload) => {
    if (activeProcessing.value) return
    activeProcessing.value = true

    intertiaJsRoute.patch(route('back-office.upload-manager.uploads.active', { slug: upload?.slug }), {}, {
        onFinish: () => {
            activeProcessing.value = false
        },
    })
}

onMounted(async () => {
    const urlParams = new URLSearchParams(window.location.search)

    filterForm.per_page = urlParams.get('per_page') || null
    filterForm.created_by_id = urlParams.get('created_by_id') || null
    filterForm.upload_category_id = urlParams.get('upload_category_id') || null
    filterForm.date = urlParams.get('date') || null
    filterForm.search = urlParams.get('search') || null
    filterForm.is_active = urlParams.get('is_active') === 'true' ? true : null
    filterForm.is_active = urlParams.get('is_active') === 'false' ? false : null
    filterForm.is_trending = urlParams.get('is_trending') === 'true' ? true : null
    filterForm.is_populer = urlParams.get('is_populer') === 'true' ? true : null
    filterForm.is_latest_release = urlParams.get('is_latest_release') === 'true' ? true : null

    if (filterForm.parent_id) {
        const rParent = await fetchFromApi(
            route('search.upload-category', { slugOrId: filterForm.parent_id })
        )

        filterForm.parent_id = rParent || null
    }

    if (filterForm.created_by_id) {
        const rCreatedBy = await fetchFromApi(
            route('search.user', { slugOrId: filterForm.created_by_id })
        )
        filterForm.created_by_id = rCreatedBy || null
    }

    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Upload manager', href: route('back-office.upload-manager.index') },
                { text: 'Uploads', active: true },
            ],
        })
    )
})
</script>

<template>

    <Head title="Uploads" />
    <div class="dynamic-page back-office-upload-manager-uploads-index-page">
        <div class="border border-1 rounded-2 p-2">
            <a v-if="canCreateUpload(authUser)" :href="route('back-office.upload-manager.uploads.create')"
                rel="noopener" class="btn btn-primary mb-2">
                <FontAwesomeIcon icon="plus" class="me-2" /> Create
            </a>

            <form @submit.prevent="applyFilter" class="filter-form mb-2">
                <div class="row g-3">
                    <div class="col-md-4">
                        <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.per-pages')"
                            :multiple="false" fieldName="per_page" :selectedItem="filterForm.per_page"
                            selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                            placeholder="Par page" error="" />
                    </div>

                    <div class="col-md-4">
                        <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.users')" :multiple="false"
                            fieldName="created_by_id" selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name"
                            apiValueKey="id" placeholder="Created by" selectedItem="" error="" />
                    </div>

                    <div class="col-md-4">
                        <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.upload-category-tree')"
                            :multiple="false" fieldName="upload_category_id" selectedLabelKey="indentation_name"
                            selectedValueKey="id" apiLabelKey="indentation_name" apiValueKey="id"
                            placeholder="Select upload category" :selectedItem="filterForm.upload_category_id"
                            error="" />
                    </div>

                    <div class="col-md-4">
                        <div class="input-group"><span class="input-group-text">Date</span>
                            <input type="date" v-model="filterForm.date" class="form-control">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <input type="search" v-model="filterForm.search" placeholder="Search logs..."
                            class="form-control">
                    </div>

                    <div class="col-md-4">
                        <div class="d-flex gap-3">
                            <div class="form-check text-muted">
                                <input class="form-check-input" type="radio"
                                    v-model="filterForm.is_trending" :value="true">
                                <label class="form-check-label">Trending</label>
                            </div>

                            <div class="form-check text-muted">
                                <input class="form-check-input" type="radio"
                                    v-model="filterForm.is_populer" :value="true">
                                <label class="form-check-label text-muted">Populer</label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="radio"
                                    v-model="filterForm.is_latest_release" :value="true">
                                <label class="form-check-label text-muted">New released</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" v-model="filterForm.is_active"
                                    :value="null">
                                    <label class="form-check-label text-muted">All</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio"
                                    v-model="filterForm.is_active" :value="true">
                                <label class="form-check-label text-muted">Active</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio"
                                    v-model="filterForm.is_active" :value="false">
                                <label class="form-check-label text-muted">Inactive</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="d-flex justify-content-center">
                            <button type="submit" :disabled="filterForm.processing" class="btn btn-primary">
                                <span class="spinner-border spinner-border-sm me-2" v-if="filterForm.processing"
                                    role="status" aria-hidden="true"></span>
                                <FontAwesomeIcon icon="filter" class="me-2" />
                                Filter
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            <div class="table-container">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-sm">
                        <thead>
                            <tr>
                                <th scope="col">SL</th>
                                <th scope="col">Name</th>
                                <th scope="col">Upload category</th>
                                <th scope="col">Created At</th>
                                <th scope="col">Active</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, index) in uploads?.data || []" :key="item?.id || item?.slug || index">
                                <td>{{ index + 1 }}</td>
                                <td>{{ item?.name }}</td>
                                <td>{{ item?.upload_category?.name_tree || "N/A" }}</td>
                                <td>{{ formatDateTime(item.created_at) }}</td>
                                <td>{{ item.is_active ? 'Yes' : "No" }}</td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1 align-items-center">
                                        <a :href="route('back-office.upload-manager.uploads.details', { slug: item.slug })"
                                            class="btn btn-info btn-sm">
                                            <FontAwesomeIcon icon="info" class="me-1" /> Details
                                        </a>
                                        <a v-if="canUpdateUpload(authUser, item)"
                                            :href="route('back-office.upload-manager.uploads.edit', { slug: item.slug })"
                                            class="btn btn-primary btn-sm">
                                            <FontAwesomeIcon icon="pen" class="me-1" /> Edit
                                        </a>
                                        <a v-if="canAccessUploadDownloadLink(authUser)"
                                            :href="route('back-office.upload-manager.uploads.download-links.index', { uploadSlug: item.slug })"
                                            class="btn btn-primary btn-sm">
                                            <FontAwesomeIcon icon="list" class="me-0" /> Links
                                        </a>
                                        <form v-if="item.is_active && canUpdateUpload(authUser, item)"
                                            @submit.prevent="handleInactive(item)">
                                            <button type="submit" :disabled="inactiveProcessing === item.slug"
                                                class="btn btn-warning btn-sm">
                                                <span v-if="inactiveProcessing === item.slug"
                                                    class="spinner-border spinner-border-sm me-1" role="status"
                                                    aria-hidden="true"></span>
                                                <FontAwesomeIcon icon="eye-slash" /> Trash
                                            </button>
                                        </form>
                                        <form v-if="!item.is_active && canUpdateUpload(authUser, item)"
                                            @submit.prevent="handleActive(item)">
                                            <button type="submit" :disabled="activeProcessing === item.slug"
                                                class="btn btn-primary btn-sm">
                                                <span v-if="activeProcessing === item.slug"
                                                    class="spinner-border spinner-border-sm me-1" role="status"
                                                    aria-hidden="true"></span>
                                                <FontAwesomeIcon icon="eye" /> Restore
                                            </button>
                                        </form>
                                        <button v-if="canDeleteUpload(authUser, item)" @click="confirmDelete(item)"
                                            :disabled="deleteProcessing" class="btn btn-danger btn-sm" type="button">
                                            <span v-if="deleteProcessing && deletingRow?.slug === item.slug"
                                                class="spinner-border spinner-border-sm me-1" role="status"
                                                aria-hidden="true"></span>
                                            <FontAwesomeIcon icon="trash" /> Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="!(uploads?.data || []).length">
                                <td colspan="6" class="text-center text-muted py-4">No records found.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <ModelPagination :pagination="paginationOnly" />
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
                        <p><strong>{{ deletingRow?.name }}</strong></p>
                        <p>You are about to delete this category. This action cannot be undone.</p>
                        <ul class="list-group list-group-flush">

                            <li class="list-group-item">Sync activity logs will be deleted.</li>
                        </ul>
                        <p><strong>Are you sure you want to proceed?</strong></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary"
                            @click="showDeleteModal = false">Cancel</button>
                        <button type="button" class="btn btn-danger" :disabled="deleteProcessing"
                            @click="() => handleDelete(deletingRow)">Yes, Delete</button>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="showDeleteModal" class="modal-backdrop fade show"></div>
    </Teleport>
</template>
