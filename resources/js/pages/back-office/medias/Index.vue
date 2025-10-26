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
                                <VSelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.per-pages')"
                                    :multiple="false" fieldName="per_page" :selectedItem="filterForm.per_page"
                                    selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                    placeholder="Select par page" error="" v-if="pageReady" />
                            </BCol>

                            <BCol md="4">
                                <VSelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.media-models')"
                                    :multiple="false" :selectedItem="filterForm.media_model"
                                    fieldName="media_model" selectedLabelKey="name"
                                    selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                    placeholder="Select media model"  error=""
                                    v-if="pageReady" />
                            </BCol>

                            <BCol md="4">
                                <VSelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.media-collections')"
                                    :multiple="false" :selectedItem="filterForm.media_collection"
                                    fieldName="media_collection" selectedLabelKey="name"
                                    selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                    placeholder="Select media collection" error="" v-if="pageReady" />
                            </BCol>

                            <BCol md="4">
                                <VSelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.media-roles')"
                                    :multiple="false" :selectedItem="filterForm.media_role"
                                    fieldName="media_role" selectedLabelKey="name"
                                    selectedValueKey="id" apiLabelKey="name" apiValueKey="id" placeholder="Media role"
                                    error="" v-if="pageReady" />
                            </BCol>

                            <BCol md="4">
                                <VSelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.users')"
                                    :multiple="false" :selectedItem="filterForm.created_by_id"
                                    fieldName="created_by_id" selectedLabelKey="name"
                                    selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                    placeholder="Select created by" error=""
                                    v-if="pageReady" />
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
import VSelectInfinityLoadingApi from '@/components/common/v-select/VSelectInfinityLoadingApi.vue'

import { ref, computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faTrash, faFilter, faInfo, faPlus } from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'
import { itemListFilterParameters } from '@/composables/useUtil'
import {
    fetchFromApi,
} from '@/composables/useSystemApi'

FontAwesomeLibrary.add(faTrash, faFilter, faInfo, faPlus)

defineOptions({ layout: Layout })

const props = defineProps({
    records: Object,
})

const pageReady = inject("pageReady")

const deletingRow = ref(null)
const showDeleteModal = ref(false)
const deleteProcessing = ref(false)

const filterForm = useForm({
    per_page: null,
    created_by_id: null,
    media_model: null,
    media_collection: null,
    media_role: null,
    date: null,
    search: null,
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

    filterForm.per_page = urlParams.get('per_page') || null
    filterForm.created_by_id = urlParams.get('created_by_id') || null
    filterForm.date = urlParams.get('date') || null
    filterForm.search = urlParams.get('search') || null
    filterForm.media_model = urlParams.get('media_model') || null
    filterForm.media_collection = urlParams.get('media_collection') || null
    filterForm.media_role = urlParams.get('media_role') || null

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
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Medias', active: true }
            ]
        })
    )

    pageReady.value = true
})


</script>
