<template>

    <Head title="Activity logs" />
    <div class="dynamic-page">
        <BCard>
            <BRow class="g-3">
                <BCol md="12">
                    <BForm @submit.prevent="applyFilter" class="filter-form">
                        <BRow class="g-3">
                            <BCol md="4">
                                <VSelect v-model="filterForm.per_page" label="label" placeholder="Select per Page"
                                    :options="perPageOptions" :reduce="option => option.value" :loading="perPageLoading"
                                    @search="loadPerPages" clearable />
                            </BCol>

                            <BCol md="4" v-if="props.showSubjectType">
                                <VSelect v-model="filterForm.subject_type" label="label" placeholder="Select subject"
                                    :options="subjectTypeOptions" :reduce="option => option.value"
                                    :loading="subjectTypeLoading" @search="loadSubjectTypes" clearable />
                            </BCol>

                            <BCol md="4">
                                <VSelect v-model="filterForm.user" label="label" placeholder="Select user"
                                    :options="userOptions" :reduce="opt => opt.value" :loading="userLoading"
                                    @search="loadUsers" clearable />
                            </BCol>

                            <BCol md="4">
                                <BInputGroup prepend="Date">
                                    <BFormInput type="date" v-model="filterForm.date" />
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

                <!-- Table -->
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
                                        :href="route('back-office.activity-logs.details', { slug: data.item.slug })">
                                        <FontAwesomeIcon icon="info" /> Details
                                    </BButton>
                                    <BButton size="sm" variant="danger" @click="confirmDelete(data.item)">
                                        <FontAwesomeIcon icon="trash" /> Trash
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
                <p>Are you sure you want to delete this activity log? This action cannot be undone.</p>
            </BModal>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/Pages/Layouts/AuthLayout.vue'
import Pagination from '@/Components/Common/Model/Pagination.vue'

import { ref, computed, onMounted, nextTick, inject } from 'vue'
import { Head, router as intertiaJsRoute } from '@inertiajs/vue3'

import VSelect from 'vue-select'

import { library } from '@fortawesome/fontawesome-svg-core'
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import {
    faTrash, faFilter, faInfo
} from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/Composables/useDateTime'
import { itemListFilterParameters } from '@/Composables/useUtil'
import {
    fetchPerPages,
    fetchUsers,
    fetchActivityLogSubjectTypes
} from '@/Composables/useSystemApi'

import 'vue-select/dist/vue-select.css'

library.add(faTrash, faFilter, faInfo)

defineOptions({ layout: Layout })

const props = defineProps({
    records: Object,
    showSubjectType: Boolean,
})

const pageReady = inject("pageReady")

const userOptions = ref([])
const userLoading = ref(false)
const perPageOptions = ref([])
const perPageLoading = ref(false)
const subjectTypeOptions = ref([])
const subjectTypeLoading = ref(false)

const deletingRow = ref(null)
const showDeleteModal = ref(false)
const deleteProcessing = ref(false)

const filterForm = ref({
    per_page: '',
    user: '',
    subject_type: '',
    date: '',
    search: ''
})

const tableFields = [
    { key: 'sl', label: 'SL' },
    { key: 'log_name', label: 'Log Name' },
    { key: 'event', label: 'Event' },
    { key: 'created_at', label: 'Created At' },
    { key: 'actions', label: '', class: 'text-end' },
]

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

const loadSubjectTypes = async (search = '') => {
    subjectTypeLoading.value = true
    subjectTypeOptions.value = await fetchActivityLogSubjectTypes({ labelKey: 'name', valueKey: 'id', search })
    subjectTypeLoading.value = false
}
const paginationOnly = computed(() => {
    if (!props.records) return {}
    const { data, ...rest } = props.records
    return rest
})

const applyFilter = () => {
    if (filterForm.processing) return

    const cleanParams = itemListFilterParameters(window.location.search, filterForm.data())
    intertiaJsRoute.get(route('back-office.activity-logs.index'), cleanParams, {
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
    intertiaJsRoute.delete(route('back-office.activity-logs.delete', { slug : record?.slug }), {
        onFinish: () => {
            deleteProcessing.value = false
            showDeleteModal.value = false
            deletingRow.value = null
        },
    })
}

onMounted(async () => {
    const urlParams = new URLSearchParams(window.location.search)

    filterForm.user = urlParams.get('user') || ''
    filterForm.date = urlParams.get('date') || ''
    filterForm.search = urlParams.get('search') || ''
    filterForm.per_page = urlParams.get('per_page') || ''
    filterForm.subject_type = urlParams.get('subject_type') || ''

    await Promise.all([
        loadUsers(),
        loadPerPages(),
        loadSubjectTypes(),
    ])

    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Activity logs', active: true }
            ],
        })
    )

    pageReady.value = true
})

</script>
