<template>

    <Head title="Medias" />
    <div class="dynamic-page">
        <BCard>
            <BRow class="g-3">
                <BCol md="12">
                    <BLink :href="route('back-office.medias.add')" rel="noopener" class="btn btn-primary">
                        <FontAwesomeIcon icon="plus" class="me-2" /> Add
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
                                <VSelect v-model="filterForm.media_model" label="label" placeholder="Select media model"
                                    :options="mediaModelOptions" :reduce="option => option.value"
                                    :loading="mediaModelLoading" @search="loadMediaModels" clearable />
                            </BCol>

                            <BCol md="4">
                                <VSelect v-model="filterForm.media_collection" label="label"
                                    placeholder="Select media collection" :options="mediaCollectionOptions"
                                    :reduce="option => option.value" :loading="mediaCollectionLoading"
                                    @search="loadMediaCollections" clearable />
                            </BCol>

                            <BCol md="4">
                                <VSelect v-model="filterForm.media_role" label="label" placeholder="Select media role"
                                    :options="mediaRoleOptions" :reduce="option => option.value"
                                    :loading="mediaRoleLoading" @search="loadMediaRoles" clearable />
                            </BCol>

                            <BCol md="4">
                                <VSelect v-model="filterForm.user" label="label" placeholder="Select user"
                                    :options="userOptions" :reduce="opt => opt.value" :loading="userLoading"
                                    @search="loadUsers" clearable />
                            </BCol>

                            <BCol md="4">
                                <BInputGroup prepend="Date">
                                    <BFormInput type="date" v-model="filterForm.date"/>
                                </BInputGroup>
                            </BCol>

                            <BCol md="4">
                                <BFormInput type="search" v-model="filterForm.search" placeholder="Search logs..." />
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
                        <BTable :items="props.records?.data" :fields="tableFields" bordered responsive hover>
                            <template #cell(sl)="data">
                                {{ data.index + 1 }}
                            </template>

                            <template #cell(created_at)="data">
                                {{ formatDateTime(data.item.created_at) }}
                            </template>

                            <template #cell(actions)="data">
                                <div class="d-flex gap-2">
                                    <BButton size="sm" variant="info"
                                        :href="route('back-office.medias.details', { slug: data.item.slug })">
                                        <FontAwesomeIcon icon="info" /> Detils
                                    </BButton>
                                    <BButton size="sm" variant="danger" @click="confirmDelete(data.item)">
                                        <FontAwesomeIcon icon="trash" /> Delete
                                    </BButton>
                                </div>
                            </template>
                        </BTable>
                        <Pagination :pagination="paginationOnly" />
                    </div>
                </BCol>
            </BRow>

            <BModal v-model="showDeleteModal" title="Delete Confirmation" @ok="() => handleDelete(deletingRow)"
                ok-title="Yes, Delete" ok-variant="danger" :ok-disabled="deleteProcessing">
                <p><strong>{{ deletingRow?.log_name }}</strong></p>
                <p>Are you sure you want to delete this media? This action cannot be undone.</p>
            </BModal>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import Pagination from '@/components/common/model/Pagination.vue'

import { ref, computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm ,router as intertiaJsRoute } from '@inertiajs/vue3'

import VSelect from 'vue-select'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faTrash, faFilter, faInfo, faPlus } from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/Composables/useDateTime'
import { itemListFilterParameters } from '@/Composables/useUtil'
import {
    fetchPerPages,
    fetchUsers,
    fetchMediaRoles,
    fetchMediaModels,
    fetchMediaCollections
} from '@/Composables/useSystemApi'

import 'vue-select/dist/vue-select.css'

FontAwesomeLibrary.add(faTrash, faFilter, faInfo, faPlus)

defineOptions({ layout: Layout })

const props = defineProps({
    records: Object,
})

const pageReady = inject("pageReady")

const userOptions = ref([])
const userLoading = ref(false)
const perPageOptions = ref([])
const perPageLoading = ref(false)
const mediaRoleOptions = ref([])
const mediaRoleLoading = ref(false)
const mediaModelOptions = ref([])
const mediaModelLoading = ref(false)
const mediaCollectionOptions = ref([])
const mediaCollectionLoading = ref(false)

const deletingRow = ref(null)
const showDeleteModal = ref(false)
const deleteProcessing = ref(false)

const filterForm = useForm({
    per_page: '',
    user: '',
    media_model: '',
    media_collection: '',
    media_role: '',
    date: '',
    search: ''
})

const tableFields = [
    { key: 'sl', label: 'SL' },
    { key: 'name', label: 'Name' },
    { key: 'collection_name', label: 'Collection Name' },
    { key: 'media_type', label: 'Media Type' },
    { key: 'created_at', label: 'Created At' },
    { key: 'actions', label: '', class: 'text-end' },
]

const paginationOnly = computed(() => {
    if (!props.records) return {}
    const { data, ...rest } = props.records
    return rest
})

const loadUsers = async (search = '') => {
    userLoading.value = true
    userOptions.value = await fetchUsers({ labelKey: 'name', valueKey: 'id', search })
    userLoading.value = false
}

const loadPerPages = async (search = '') => {
    perPageLoading.value = true
    perPageOptions.value = await fetchPerPages({ labelKey: 'name', valueKey: 'id', search })
    perPageLoading.value = false
}

const loadMediaModels = async (search = '') => {
    mediaModelLoading.value = true
    mediaModelOptions.value = await fetchMediaModels({ labelKey: 'name', valueKey: 'id', search })
    mediaModelLoading.value = false
}

const loadMediaCollections = async (search = '') => {
    mediaCollectionLoading.value = true
    mediaCollectionOptions.value = await fetchMediaCollections({ labelKey: 'name', valueKey: 'id', search })
    mediaCollectionLoading.value = false
}

const loadMediaRoles = async (search = '') => {
    mediaRoleLoading.value = true
    mediaRoleOptions.value = await fetchMediaRoles({ labelKey: 'name', valueKey: 'id', search })
    mediaRoleLoading.value = false
}

const applyFilter = () => {
    if (filterForm.processing) return

    const cleanParams = itemListFilterParameters(window.location.search, filterForm.data())
    intertiaJsRoute.get(route('back-office.medias.index'), cleanParams, {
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
    intertiaJsRoute.delete(route('back-office.medias.delete', { slug: record?.slug }), {
        onFinish: () => {
            deleteProcessing.value = false
            showDeleteModal.value = false
            deletingRow.value = null
        },
    })
}

onMounted(async () => {
    const urlParams = new URLSearchParams(window.location.search)

    filterForm.per_page = urlParams.get('per_page') || ''
    filterForm.user = urlParams.get('user') || ''
    filterForm.date = urlParams.get('date') || ''
    filterForm.search = urlParams.get('search') || ''
    filterForm.media_model = urlParams.get('media_model') || ''
    filterForm.media_collection = urlParams.get('media_collection') || ''
    filterForm.media_role = urlParams.get('media_role') || ''

    await Promise.all([
        loadUsers(),
        loadPerPages(),
        loadMediaRoles(),
        loadMediaModels(),
        loadMediaCollections()
    ])

    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Medias', active: true }
            ]
        })
    )

    pageReady.value = true
})


</script>
