<template>

    <Head title="Activity logs" />
    <div class="dynamic-page">
        <BCard>
            <BRow class="g-3">
                <BCol md="12">
                    <BForm @submit.prevent="applyFilter" class="filter-form">
                        <BRow class="g-3">
                            <BCol md="4">
                                <VSelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.per-pages')"
                                    :multiple="false" fieldName="per_page" :selectedItem="filterForm.per_page"
                                    selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name"
                                    apiValueKey="id" placeholder="Par page"
                                    error="" v-if="pageReady"/>
                            </BCol>

                            <BCol md="4" v-if="showSubjectType && pageReady" >
                                <VSelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.activity-log-subject-types')"
                                    :multiple="false" fieldName="subject_type" :selectedItem="filterForm.subject_type"
                                    selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name"
                                    apiValueKey="id" placeholder="Select subject"
                                    error="" v-if="pageReady"/>
                            </BCol>

                            <BCol md="4">
                                <VSelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.users')"
                                    :multiple="false"  fieldName="causer_id" selectedLabelKey="name"
                                    selectedValueKey="id" apiLabelKey="name" apiValueKey="id" placeholder="Select causer"
                                    selectedItem="" error="" v-if="pageReady"/>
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
                        <BTable :items="activityLogs?.data" :fields="tableFields" bordered responsive hover>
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

                        <ModelPagination :pagination="paginationOnly" />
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
import Layout from '@/pages/layouts/AuthLayout.vue'
import ModelPagination from '@/components/common/model/ModelPagination.vue'
import VSelectInfinityLoadingApi from '@/components/common/v-select/VSelectInfinityLoadingApi.vue'

import { ref, computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm ,router as intertiaJsRoute } from '@inertiajs/vue3'

import { library } from '@fortawesome/fontawesome-svg-core'
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import {
    faTrash, faFilter, faInfo
} from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'
import { itemListFilterParameters } from '@/composables/useUtil'
import {
    fetchFromApi,
} from '@/composables/useSystemApi'

library.add(faTrash, faFilter, faInfo)

defineOptions({ layout: Layout })

const { activityLogs,showSubjectType } = defineProps({
    activityLogs: Object,
    showSubjectType: Boolean,
})

const pageReady = inject("pageReady")

const deletingRow = ref(null)
const showDeleteModal = ref(false)
const deleteProcessing = ref(false)

const filterForm = useForm({
    per_page: null,
    causer_id: null,
    subject_type: null,
    date: null,
    search: null
})

const tableFields = [
    { key: 'sl', label: 'SL' },
    { key: 'log_name', label: 'Log Name' },
    { key: 'event', label: 'Event' },
    { key: 'created_at', label: 'Created At' },
    { key: 'actions', label: '', class: 'text-end' },
]

const paginationOnly = computed(() => {
    if (!activityLogs) return {}
    const { data, ...rest } = activityLogs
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

const confirmDelete = (activityLog) => {
    deletingRow.value = activityLog
    showDeleteModal.value = true
}

const handleDelete = (activityLog) => {
    if (!activityLog || deleteProcessing.value) return

    deleteProcessing.value = true
    intertiaJsRoute.delete(route('back-office.activity-logs.delete', { slug : activityLog?.slug }), {
        onFinish: () => {
            deleteProcessing.value = false
            showDeleteModal.value = false
            deletingRow.value = null
        },
    })
}

onMounted(async () => {
    const urlParams = new URLSearchParams(window.location.search)

    filterForm.causer_id = urlParams.get('causer_id') || null
    filterForm.date = urlParams.get('date') || null
    filterForm.search = urlParams.get('search') || null
    filterForm.per_page = urlParams.get('per_page') || null
    filterForm.subject_type = urlParams.get('subject_type') || null

    if (filterForm.causer_id) {
        const rCauserBy = await fetchFromApi(
            route('search.user', { slugOrId: filterForm.causer_id })
        )
        filterForm.causer_id = rCauserBy || null
    }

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
