<template>

    <Head title="Uploads" />
    <div class="dynamic-page">
        <BCard>
            <BRow class="g-3">
                <BCol md="12">
                    <BLink :href="route('back-office.upload-manager.uploads.create')" rel="noopener" class="btn btn-primary">
                        <FontAwesomeIcon icon="plus" class="me-2" /> Create
                    </BLink>
                </BCol>

                <BCol md="12">
                    <BForm @submit.prevent="applyFilter" class="filter-form">
                        <BRow class="g-3">
                            <BCol md="4">
                                <VSelect v-model="filterForm.per_page" label="label" placeholder="Select per Page"
                                    :options="perPageOptions" :reduce="option => option.value" :loading="perPageLoading"
                                    @search="loadPerPages" clearable />
                            </BCol>

                            <BCol md="4">
                                <VSelect v-model="filterForm.created_by_id" label="label" placeholder="Select user"
                                    :options="userOptions" :reduce="opt => opt.value" :loading="userLoading"
                                    @search="loadUsers" clearable />
                            </BCol>

                            <BCol md="4">
                                <VSelect v-model="filterForm.upload_category_id" label="label" placeholder="Select upload category"
                                    :options="uploadCategoryOptions" :reduce="opt => opt.value"
                                    :loading="uploadCategoryLoading" @search="loadUploadCategories" clearable />
                            </BCol>

                            <BCol md="4">
                                <BInputGroup prepend="Date">
                                    <BFormInput type="date" v-model="filterForm.date" />
                                </BInputGroup>
                            </BCol>

                            <BCol md="4">
                                <BFormInput type="search" v-model="filterForm.search" placeholder="Search logs..." />
                            </BCol>

                            <BCol md="4">
                                <div class="d-flex gap-3">
                                    <BFormRadio v-model="filterForm.is_active" :value="true">
                                        Active
                                    </BFormRadio>
                                    <BFormRadio v-model="filterForm.is_inactive" :value="true">
                                        Inactive
                                    </BFormRadio>
                                </div>
                            </BCol>

                            <BCol md="12">
                                <div class="d-flex justify-content-center">
                                    <BButton type="submit" variant="primary" :disabled="filterForm.processing">
                                        <BSpinner small class="me-2" v-if="filterForm.processing" />
                                        <FontAwesomeIcon icon="filter" class="me-2" />
                                        Filter
                                    </BButton>
                                </div>
                            </BCol>
                        </BRow>
                    </BForm>
                </BCol>

                <BCol md="12">
                    <div class="table-container">
                        <BTable :items="props.records?.data" :fields="tableFields" bordered responsive hover small>
                            <template #cell(sl)="data">
                                {{ data.index + 1 }}
                            </template>

                            <template #cell(created_at)="data">
                                {{ formatDateTime(data.item.created_at) }}
                            </template>

                            <template #cell(uploadCategory)="data">
                                {{ data.item?.uploadCategory?.name || "Not added." }}
                            </template>

                            <template #cell(is_active)="data">
                                {{ data.item.is_active ? 'Yes' : "No" }}
                            </template>

                            <template #cell(actions)="data">
                                <BDropdown variant="secondary" size="sm" right text="Actions">
                                    <BDropdownItem>
                                        <BButton size="sm" variant="info"
                                            :href="route('back-office.upload-manager.uploads.details', { slug: data.item.slug })"
                                            class="m-1">
                                            <FontAwesomeIcon icon="info" class="me-1" /> Details
                                        </BButton>
                                    </BDropdownItem>

                                    <BDropdownItem>
                                        <BButton size="sm" variant="primary"
                                            :href="route('back-office.upload-manager.uploads.edit', { slug: data.item.slug })"
                                            class="m-1">
                                            <FontAwesomeIcon icon="pen" class="me-1" /> Edit
                                        </BButton>
                                    </BDropdownItem>

                                    <BDropdownItem>
                                        <BForm v-if="data.item.is_active" @submit.prevent="handleInactive(data.item)">
                                            <BButton type="submit" variant="outline-secondary" size="sm"
                                                :disabled="inactiveProcessing === data.item.slug">
                                                <BSpinner small v-if="inactiveProcessing === data.item.slug"
                                                    class="me-1" />
                                                <FontAwesomeIcon icon="eye-slash" /> Inactive
                                            </BButton>
                                        </BForm>

                                        <BForm v-else @submit.prevent="handleActive(data.item)">
                                            <BButton type="submit" variant="outline-secondary" size="sm"
                                                :disabled="activeProcessing === data.item.slug">
                                                <BSpinner small v-if="activeProcessing === data.item.slug"
                                                    class="me-1" />
                                                <FontAwesomeIcon icon="eye" /> Active
                                            </BButton>
                                        </BForm>
                                    </BDropdownItem>

                                    <BDropdownItem>
                                        <BButton size="sm" variant="danger" @click="confirmDelete(data.item)"
                                            :disabled="deleteProcessing">
                                            <BSpinner small
                                                v-if="deleteProcessing && deletingRow?.slug === data.item.slug"
                                                class="me-1" />
                                            <FontAwesomeIcon icon="trash" /> Delete
                                        </BButton>
                                    </BDropdownItem>
                                </BDropdown>
                            </template>
                        </BTable>
                        <Pagination :pagination="paginationOnly" />
                    </div>
                </BCol>
            </BRow>

            <BModal v-model="showDeleteModal" title="Delete Confirmation" @ok="() => handleDelete(deletingRow)"
                ok-title="Yes, Delete" ok-variant="danger" :ok-disabled="deleteProcessing">
                <p><strong>{{ deletingRow?.name }}</strong></p>
                <p>You are about to delete this category. This action cannot be undone.</p>
                <BListGroup flush>
                    <BListGroupItem>Sync medias will be deleted.</BListGroupItem>
                    <BListGroupItem>Sync activity logs will be deleted.</BListGroupItem>
                </BListGroup>
                <p><strong>Are you sure you want to proceed?</strong></p>
            </BModal>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import Pagination from '@/Components/Common/Model/Pagination.vue'

import { ref, computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import VSelect from 'vue-select'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import {
    faTrash, faFilter, faInfo,
    faPlus, faPen, faEye, faEyeSlash
} from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/Composables/useDateTime'
import { itemListFilterParameters } from '@/Composables/useUtil'
import {
    fetchPerPages,
    fetchUsers,
    fetchUploadCategoryTree as fetchUploadCategories,
} from '@/Composables/useSystemApi'

import 'vue-select/dist/vue-select.css'

FontAwesomeLibrary.add(faTrash, faFilter, faInfo, faPlus, faPen, faEye, faEyeSlash)

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const userOptions = ref([])
const userLoading = ref(false)
const perPageOptions = ref([])
const perPageLoading = ref(false)
const uploadCategoryOptions = ref([])
const uploadCategoryLoading = ref(false)

const deletingRow = ref(null)
const showDeleteModal = ref(false)
const deleteProcessing = ref(false)

const activeProcessing = ref(null)
const inactiveProcessing = ref(null)

const props = defineProps({
    records: Object,
})

const tableFields = [
    { key: 'sl', label: 'SL' },
    { key: 'name', label: 'Name' },
    { key: 'uploadCategory', label: 'Upload caegory' },
    { key: 'created_at', label: 'Created At' },
    { key: 'is_active', label: 'Active' },
    { key: 'actions', label: '' },
]

const paginationOnly = computed(() => {
    if (!props.records) return {}
    const { data, ...rest } = props.records
    return rest
})

const filterForm = useForm({
    per_page: '',
    created_by_id: '',
    upload_category_id: '',
    date: '',
    search: '',
    is_active: null,
    is_inactive: null,
})

const loadUsers = async (search = '') => {
    userLoading.value = true
    userOptions.value = await fetchUsers({ labelKey: 'name', valueKey: 'id', search })
    userLoading.value = false
}

const loadUploadCategories = async (search = '') => {
    uploadCategoryLoading.value = true
    uploadCategoryOptions.value = await fetchUploadCategories({ labelKey: 'name', valueKey: 'id', search })
    uploadCategoryLoading.value = false
}

const loadPerPages = async (search = '') => {
    perPageLoading.value = true
    perPageOptions.value = await fetchPerPages({ labelKey: 'name', valueKey: 'id', search })
    perPageLoading.value = false
}

const applyFilter = () => {
    if (filterForm.processing) return

    const cleanParams = itemListFilterParameters(window.location.search, filterForm.data())
    intertiaJsRoute.get(route('back-office.upload-manager.uploads.index'), cleanParams, {
        replace: true,
        preserveScroll: true,
        preserveState: true,
        onFinish: () => {
            filterForm.processing = false
        },
    })
}

const confirmDelete = (record) => {
    deletingRow.value = record
    showDeleteModal.value = true
}

const handleDelete = (record) => {
    if (!record || deleteProcessing.value) return

    deleteProcessing.value = true
    intertiaJsRoute.delete(route('back-office.upload-manager.uploads.delete', { slug: record?.slug }), {
        onFinish: () => {
            showDeleteModal.value = false
            deletingRow.value = null
            deleteProcessing.value = false
        }
    })
}

const handleInactive = (record) => {
    if (inactiveProcessing.value) return
    inactiveProcessing.value = true

    intertiaJsRoute.patch(route('back-office.upload-manager.uploads.inactive', { slug: record?.slug }), {
        onFinish: () => {
            inactiveProcessing.value = false
        },
    })
}

const handleActive = (record) => {
    if (activeProcessing.value) return
    activeProcessing.value = true

    intertiaJsRoute.patch(route('back-office.upload-manager.uploads.active', { slug: record?.slug }), {
        onFinish: () => {
            activeProcessing.value = false
        },
    })
}

onMounted(async () => {
    const urlParams = new URLSearchParams(window.location.search)

    filterForm.per_page = urlParams.get('per_page') || ''
    filterForm.created_by_id = urlParams.get('created_by_id') || ''
    filterForm.upload_category_id = urlParams.get('upload_category_id') || ''
    filterForm.date = urlParams.get('date') || ''
    filterForm.search = urlParams.get('search') || ''
    filterForm.is_active = urlParams.get('is_active') === 'true' ? true : null
    filterForm.is_inactive = urlParams.get('is_inactive') === 'true' ? true : null

    await Promise.all([
        loadUsers(),
        loadPerPages(),
        loadUploadCategories()
    ])

    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Upload manager', href: route('back-office.upload-manager.index') },
                { text: 'Uploads', active: true },
            ],
        })
    )
    pageReady.value = true
})
</script>
