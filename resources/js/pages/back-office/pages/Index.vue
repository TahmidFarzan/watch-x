<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import ModelPagination from '@/components/common/model/Pagination.vue'

import { ref, computed, onMounted, inject } from 'vue'
import { Head, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library } from '@fortawesome/fontawesome-svg-core'
import { faTrash, faInfo, faPen, faPlus, faEyeSlash, faEye } from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'
import { itemListFilterParameters } from '@/composables/useUtil'
import {
    canCreatePage,
    canUpdatePage,
    canTrashPage,
    canRestorePage,
    canDeletePage
} from '@/composables/useUserPermissions'

library.add(faTrash, faInfo, faPen, faPlus, faEyeSlash, faEye)

defineOptions({ layout: Layout })

const authUser = inject("authUser")

const { pages } = defineProps({
    pages: Object
})

const deletingRow = ref(null)
const showDeleteModal = ref(false)
const deleteProcessing = ref(false)

const trashingRow = ref(null)
const trashProcessing = ref(false)

const restoringRow = ref(null)
const restoreProcessing = ref(false)

const filterForm = ref({
    per_page: '',
    created_by_id: '',
    date: '',
    search: '',
    parent_id: ''
})

const paginationOnly = computed(() => {
    if (!pages) return {}
    const { data, ...rest } = pages
    return rest
})

const applyFilter = () => {
    const cleanParams = itemListFilterParameters(filterForm.value)

    intertiaJsRoute.get(route('back-office.pages.index'), cleanParams, {
        replace: true,
        preserveScroll: true,
        preserveState: true
    })
}

const confirmDelete = (page) => {
    deletingRow.value = page
    showDeleteModal.value = true
}

const handleDelete = (page) => {
    deleteProcessing.value = true

    intertiaJsRoute.delete(route('back-office.pages.delete', { slug: page.slug }), {
        onFinish: () => {
            deleteProcessing.value = false
            showDeleteModal.value = false
            deletingRow.value = null
        }
    })
}

const handleTrash = (page) => {
    if (!page || trashProcessing.value) return

    trashProcessing.value = true

    intertiaJsRoute.patch(route('back-office.pages.trash', { slug: page?.slug }), {}, {
        preserveScroll: true,
        onFinish: () => {
            trashProcessing.value = false
        }
    })
}

const handleRestore = (page) => {
    if (!page || restoreProcessing.value) return

    restoreProcessing.value = true

    intertiaJsRoute.patch(route('back-office.pages.restore', { slug: page?.slug }), {}, {
        preserveScroll: true,
        onFinish: () => {
            restoreProcessing.value = false
        }
    })
}

</script>

<template>

    <Head title="Pages" />

    <div class="dynamic-page back-office-pages-index-page">

        <div class="card shadow-sm">
            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-12 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Pages</h5>

                        <a v-if="canCreatePage(authUser)" :href="route('back-office.pages.create')"
                            class="btn btn-primary">
                            <FontAwesomeIcon icon="plus" class="me-2" />
                            Create
                        </a>
                    </div>

                    <div class="col-md-12">
                        <form @submit.prevent="applyFilter" class="filter-form">

                            <div class="row g-3">

                                <div class="col-md-4">
                                    <input v-model="filterForm.per_page" placeholder="Per Page" class="form-control">
                                </div>

                                <div class="col-md-4">
                                    <input v-model="filterForm.created_by_id" placeholder="Created By"
                                        class="form-control">
                                </div>

                                <div class="col-md-4">
                                    <input type="date" v-model="filterForm.date" class="form-control">
                                </div>

                                <div class="col-md-4">
                                    <input type="search" v-model="filterForm.search" placeholder="Search..."
                                        class="form-control">
                                </div>

                                <div class="col-md-4">
                                    <input v-model="filterForm.parent_id" placeholder="Parent" class="form-control">
                                </div>

                                <div class="col-md-12 d-flex justify-content-center">
                                    <button type="submit" class="btn btn-primary">
                                        Filter
                                    </button>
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
                                            <th scope="col">Title</th>
                                            <th scope="col">Created At</th>
                                            <th scope="col">Default</th>
                                            <th scope="col">Published</th>
                                            <th scope="col">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, index) in pages?.data || []"
                                            :key="item?.id || item?.slug || index">
                                            <td>{{ index + 1 }}</td>
                                            <td>{{ item?.title }}</td>
                                            <td>{{ formatDateTime(item.created_at) }}</td>
                                            <td>{{ item.is_default ? 'Yes' : 'No' }}</td>
                                            <td>{{ item.is_published ? 'Yes' : 'No' }}</td>
                                            <td>
                                                <div class="d-flex flex-wrap gap-1 align-items-center">
                                                    <a :href="route('back-office.pages.details', { slug: item.slug })"
                                                        class="btn btn-info btn-sm">
                                                        <FontAwesomeIcon icon="info" class="me-1" /> Details
                                                    </a>
                                                    <a v-if="canUpdatePage(authUser, item)"
                                                        :href="route('back-office.pages.edit', { slug: item.slug })"
                                                        class="btn btn-primary btn-sm">
                                                        <FontAwesomeIcon icon="pen" class="me-1" /> Edit
                                                    </a>
                                                    <button v-if="item.is_published && canTrashPage(authUser, item)"
                                                        @click="handleTrash(item)" class="btn btn-warning btn-sm"
                                                        type="button">
                                                        <FontAwesomeIcon icon="eye-slash" class="me-1" /> Trash
                                                    </button>
                                                    <button
                                                        v-if="!item.is_published && canRestorePage(authUser, item)"
                                                        @click="handleRestore(item)" class="btn btn-primary btn-sm"
                                                        type="button">
                                                        <FontAwesomeIcon icon="eye" class="me-1" /> Restore
                                                    </button>
                                                    <button
                                                        v-if="!item.is_published && canDeletePage(authUser, item)"
                                                        @click="confirmDelete(item)" class="btn btn-danger btn-sm"
                                                        type="button">
                                                        <FontAwesomeIcon icon="trash" class="me-1" /> Delete
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr v-if="!(pages?.data || []).length">
                                            <td colspan="6" class="text-center text-muted py-4">No
                                                records found.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <ModelPagination :pagination="paginationOnly" />

                        </div>

                    </div>

                </div>

            </div>
        </div>

    </div>

    <div v-if="showDeleteModal" class="modal fade show d-block" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Page</h5>
                    <button type="button" class="btn-close" aria-label="Close"
                        @click="showDeleteModal = false"></button>
                </div>
                <div class="modal-body">
                    <ul class="list-group list-group-flush">

                        <li class="list-group-item">
                            <strong>{{ deletingRow?.title }}</strong>
                        </li>

                        <li class="list-group-item">
                            Are you sure you want to delete this page?
                        </li>

                        <li class="list-group-item">
                            This action cannot be undone.
                        </li>

                    </ul>

                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <button @click="showDeleteModal = false" class="btn btn-secondary" type="button">Cancel</button>
                        <button @click="handleDelete(deletingRow)" :disabled="deleteProcessing" class="btn btn-danger"
                            type="button">
                            Delete
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary"
                        @click="showDeleteModal = false">Cancel</button>
                    <button type="button" class="btn btn-primary" @click="showDeleteModal = false">OK</button>
                </div>
            </div>
        </div>
    </div>
    <div v-if="showDeleteModal" class="modal-backdrop fade show"></div>

</template>
