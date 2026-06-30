<template>

    <Head title="Activity logs" />
    <div class="dynamic-page back-office-activity-logs-index-page">
        <div class="card shadow-sm"><div class="card-body">
            <div class="row g-3">
                <div class="col-md-12">
                    <form @submit.prevent="applyFilter" class="filter-form">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.per-pages')"
                                    :multiple="false" fieldName="per_page" :selectedItem="filterForm.per_page"
                                    selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name"
                                    apiValueKey="id" placeholder="Par page"
                                    error=""/>
                            </div>

                            <div v-if="showSubjectType" class="col-md-4">
                                <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.activity-log-subject-types')"
                                    :multiple="false" fieldName="subject_type" :selectedItem="filterForm.subject_type"
                                    selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name"
                                    apiValueKey="id" placeholder="Select subject"
                                    error=""/>
                            </div>

                            <div class="col-md-4">
                                <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.users')"
                                    :multiple="false"  fieldName="causer_id" selectedLabelKey="name"
                                    selectedValueKey="id" apiLabelKey="name" apiValueKey="id" placeholder="Select causer"
                                    selectedItem="" error=""/>
                            </div>

                            <div class="col-md-4">
                                <div class="input-group"><span class="input-group-text">Date</span>
                                    <input type="date" v-model="filterForm.date" class="form-control">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <input type="search" v-model="filterForm.search" placeholder="Search logs..." class="form-control">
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
                                    <th scope="col">Log Name</th>
                                    <th scope="col">Event</th>
                                    <th scope="col">Created At</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in activityLogs?.data || []" :key="item?.id || item?.slug || index">
                                    <td>{{ index + 1 }}</td>
                                    <td>{{ item?.log_name }}</td>
                                    <td>{{ item?.event }}</td>
                                    <td>{{ formatDateTime(item.created_at) }}</td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1 align-items-center">
                                            <a :href="route('back-office.activity-logs.details', { id: item.id })" class="btn btn-info btn-sm">
                                                <FontAwesomeIcon icon="info" /> Details
                                            </a>
                                            <button @click="confirmDelete(item)" class="btn btn-danger btn-sm" type="button">
                                                <FontAwesomeIcon icon="trash" /> Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="!(activityLogs?.data || []).length">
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
<p><strong>{{ deletingRow?.log_name }}</strong></p>
                <p>Are you sure you want to delete this activity log? This action cannot be undone.</p>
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

const paginationOnly = computed(() => {
    if (!activityLogs) return {}
    const { data, ...rest } = activityLogs
    return rest
})

const applyFilter = () => {
    if (filterForm.processing) return

    const cleanParams = itemListFilterParameters(filterForm.data())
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
    intertiaJsRoute.delete(route('back-office.activity-logs.delete', { id: activityLog?.id }), {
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

})

</script>
