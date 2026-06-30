<template>

    <Head title="Menus" />
    <div class="dynamic-page back-office-menus-index-page">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-12">
                        <a v-if="canCreateMenu(authUser)" :href="route('back-office.menus.create')" rel="noopener"
                            class="btn btn-primary">
                            <FontAwesomeIcon icon="plus" class="me-2" /> Create
                        </a>
                    </div>

                    <div class="col-md-12">
                        <form @submit.prevent="applyFilter" class="filter-form">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.per-pages')"
                                        :multiple="false" fieldName="per_page" :selectedItem="filterForm.per_page"
                                        selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name"
                                        apiValueKey="id" placeholder="Par page" error="" />
                                </div>

                                <div class="col-md-4">
                                    <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.users')"
                                        :multiple="false" fieldName="created_by_id" selectedLabelKey="name"
                                        selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                        placeholder="Created by" selectedItem="" error="" />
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
                                        <div class="form-check"><input class="form-check-input" type="radio"
                                                v-model="filterForm.is_active" :value="null"><label
                                                class="form-check-label">All</label></div>
                                        <div class="form-check"><input class="form-check-input" type="radio"
                                                v-model="filterForm.is_active" :value="true"><label
                                                class="form-check-label">Active</label></div>
                                        <div class="form-check"><input class="form-check-input" type="radio"
                                                v-model="filterForm.is_active" :value="false"><label
                                                class="form-check-label">Inactive</label></div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="d-flex justify-content-center">
                                        <button type="submit" :disabled="filterForm.processing" class="btn btn-primary">
                                            <span class="spinner-border spinner-border-sm me-2"
                                                v-if="filterForm.processing" role="status" aria-hidden="true"></span>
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
                                            <th scope="col">Created At</th>
                                            <th scope="col">Active</th>
                                            <th scope="col">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, index) in menus?.data || []"
                                            :key="item?.id || item?.slug || index">
                                            <td>{{ index + 1 }}</td>
                                            <td>{{ item?.name }}</td>
                                            <td>{{ formatDateTime(item.created_at) }}</td>
                                            <td>{{ item.is_active ? 'Yes' : "No" }}</td>
                                            <td>
                                                <div class="d-flex flex-wrap gap-1 align-items-center">
                                                    <a :href="route('back-office.menus.details', { slug: item?.slug })"
                                                        class="btn btn-info btn-sm">
                                                        <FontAwesomeIcon icon="info" class="me-1" /> Details
                                                    </a>
                                                    <a v-if="canUpdateMenu(authUser, item)"
                                                        :href="route('back-office.menus.edit', { slug: item?.slug })"
                                                        class="btn btn-primary btn-sm">
                                                        <FontAwesomeIcon icon="pen" class="me-1" /> Edit
                                                    </a>
                                                    <a v-if="canAccessMenuItem(authUser)"
                                                        :href="route('back-office.menus.menu-items.index', { menuSlug: item?.slug })"
                                                        class="btn btn-primary btn-sm">
                                                        <FontAwesomeIcon icon="bars" class="me-1" /> Menu Items
                                                    </a>
                                                    <form v-if="item.is_active && canUpdateMenu(authUser, item)"
                                                        @submit.prevent="handleInactive(item)">
                                                        <button type="submit"
                                                            :disabled="inactiveProcessing === item?.slug"
                                                            class="btn btn-warning btn-sm">
                                                            <span v-if="inactiveProcessing === item?.slug"
                                                                class="spinner-border spinner-border-sm me-1"
                                                                role="status" aria-hidden="true"></span>
                                                            <FontAwesomeIcon icon="eye-slash" /> Trash
                                                        </button>
                                                    </form>
                                                    <form v-if="!item.is_active && canUpdateMenu(authUser, item)"
                                                        @submit.prevent="handleActive(item)">
                                                        <button type="submit"
                                                            :disabled="activeProcessing === item?.slug"
                                                            class="btn btn-primary btn-sm">
                                                            <span v-if="activeProcessing === item?.slug"
                                                                class="spinner-border spinner-border-sm me-1"
                                                                role="status" aria-hidden="true"></span>
                                                            <FontAwesomeIcon icon="eye" /> Restore
                                                        </button>
                                                    </form>
                                                    <button v-if="!item.is_active && canDeleteMenu(authUser, item)"
                                                        @click="confirmDelete(item)" :disabled="deleteProcessing"
                                                        class="btn btn-danger btn-sm" type="button">
                                                        <span
                                                            v-if="deleteProcessing && deletingRow?.slug === item?.slug"
                                                            class="spinner-border spinner-border-sm me-1"
                                                            role="status" aria-hidden="true"></span>
                                                        <FontAwesomeIcon icon="trash" /> Delete
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr v-if="!(menus?.data || []).length">
                                            <td colspan="5" class="text-center text-muted py-4">No
                                                records found.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <ModelPagination :pagination="paginationOnly" />
                        </div>
                    </div>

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
                                <p><strong>{{ deletingRow?.name }}</strong></p>
                                <p>You are about to delete this menus. This action cannot be undone.</p>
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
            </div>
        </div>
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
    faTrash, faFilter, faInfo, faPlus,
    faPen, faEye, faEyeSlash, faBars
} from '@fortawesome/free-solid-svg-icons'


import { formatDateTime } from '@/composables/useDateTime'
import { itemListFilterParameters } from '@/composables/useUtil'
import {
    fetchFromApi,
} from '@/composables/useSystemApi'
import { canCreateMenu, canUpdateMenu, canDeleteMenu, canAccessMenuItem, } from '@/composables/useUserPermissions'

FontAwesomeLibrary.add(faTrash, faFilter, faInfo, faPlus, faPen, faEye, faEyeSlash, faBars)


defineOptions({ layout: Layout })

const authUser = inject("authUser")

const deletingRow = ref(null)
const showDeleteModal = ref(false)
const deleteProcessing = ref(false)

const activeProcessing = ref(null)
const inactiveProcessing = ref(null)

const { menus } = defineProps({
    menus: Object,
})

const filterForm = useForm({
    per_page: '',
    date: '',
    search: '',
    created_by_id: '',
    is_active: ''
})

const paginationOnly = computed(() => {
    if (!menus) return {}
    const { data, ...rest } = menus
    return rest
})

const applyFilter = () => {
    if (filterForm.processing) return

    const cleanParams = itemListFilterParameters(filterForm.data())
    intertiaJsRoute.get(route('back-office.menus.index'), cleanParams, {
        replace: true,
        preserveScroll: true,
        preserveState: true,
        onFinish: () => {
            filterForm.processing = false
        },
    })
}

const confirmDelete = (menu) => {
    deletingRow.value = menu
    showDeleteModal.value = true
}

const handleDelete = (menu) => {
    if (!menu || deleteProcessing.value) return

    deleteProcessing.value = true
    intertiaJsRoute.delete(route('back-office.menus.delete', { slug: menu?.slug }), {
        onFinish: () => {
            deleteProcessing.value = false
            showDeleteModal.value = false
            deletingRow.value = null
        },
    })
}

const handleInactive = (menu) => {
    if (inactiveProcessing.value) return
    inactiveProcessing.value = menu?.slug

    intertiaJsRoute.patch(
        route('back-office.menus.inactive', { slug: menu?.slug }),
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                inactiveProcessing.value = null
            },
        }
    )
}

const handleActive = (menu) => {
    if (activeProcessing.value) return
    activeProcessing.value = menu?.slug

    intertiaJsRoute.patch(
        route('back-office.menus.active', { slug: menu?.slug }),
        {},
        {
            preserveScroll: true,
            onFinish: () => {
                activeProcessing.value = null
            },
        }
    )
}

onMounted(async () => {
    const urlParams = new URLSearchParams(window.location.search)

    filterForm.per_page = urlParams.get('per_page') || ''
    filterForm.created_by_id = urlParams.get('created_by_id') || ''
    filterForm.date = urlParams.get('date') || ''
    filterForm.search = urlParams.get('search') || ''
    filterForm.is_active = urlParams.get('is_active') || ''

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
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Menus', active: true },
            ],
        })
    )
})

</script>
