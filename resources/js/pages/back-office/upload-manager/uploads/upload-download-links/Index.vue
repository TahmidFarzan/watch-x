<template>

    <Head title="uploadDownloadLinks" />
    <div class="dynamic-page">
        <BCard>
            <BRow class="g-3">
                <BCol md="12">
                    <BLink v-if="canCreateUploadDownloadLink(authUser)" :href="route('back-office.upload-manager.uploads.download-links.create', { uploadSlug: upload?.slug })"
                        rel="noopener" class="btn btn-primary">
                        <FontAwesomeIcon icon="plus" class="me-2" /> Create
                    </BLink>
                </BCol>

                <BCol md="12">
                    <BForm @submit.prevent="applyFilter" class="filter-form">
                        <BRow class="g-3">
                            <BCol md="3">
                                <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.per-pages')"
                                    :multiple="false" fieldName="per_page" :selectedItem="filterForm.per_page"
                                    selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                    placeholder="Par page" error="" />
                            </BCol>

                            <BCol md="3">
                                <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.users')"
                                    :multiple="false" fieldName="created_by_id" selectedLabelKey="name"
                                    selectedValueKey="id" apiLabelKey="name" apiValueKey="id" placeholder="Created by"
                                    selectedItem="" error=""/>
                            </BCol>

                            <BCol md="3">
                                <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.upload-download-resolutions')"
                                    :multiple="false" fieldName="upload_download_resolution_id" selectedLabelKey="name"
                                    selectedValueKey="id" apiLabelKey="name" apiValueKey="id" placeholder="Upload download resolution"
                                    selectedItem="" error="" />
                            </BCol>

                            <BCol md="3">
                                <BInputGroup prepend="Date">
                                    <BFormInput type="date" v-model="filterForm.date" />
                                </BInputGroup>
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
                        <BTable :items="uploadDownloadLinks?.data" :fields="tableFields" bordered responsive hover small>
                            <template #cell(sl)="data">
                                {{ data.index + 1 }}
                            </template>

                            <template #cell(created_at)="data">
                                {{ formatDateTime(data.item.created_at) }}
                            </template>

                            <template #cell(resolution)="data">
                                {{ data.item?.upload_download_resolution?.name || "N/A" }}
                            </template>

                            <template #cell(actions)="data">
                                <BDropdown variant="secondary" size="sm" right text="Actions" boundary="document">
                                    <BDropdownItem>
                                        <BButton size="sm" variant="info"
                                            :href="route('back-office.upload-manager.uploads.download-links.details', { uploadSlug: upload?.slug, slug: data.item.slug })">
                                            <FontAwesomeIcon icon="info" class="me-1" /> Details
                                        </BButton>
                                    </BDropdownItem>

                                    <BDropdownItem v-if="canUpdateUploadDownloadLink(authUser, upload)">
                                        <BButton size="sm" variant="primary"
                                            :href="route('back-office.upload-manager.uploads.download-links.edit', { uploadSlug: upload?.slug, slug: data.item.slug })">
                                            <FontAwesomeIcon icon="pen" class="me-1" /> Edit
                                        </BButton>
                                    </BDropdownItem>

                                    <BDropdownItem v-if="canDeleteUploadDownloadLink(authUser, upload)">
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
                        <ModelPagination :pagination="paginationOnly" />
                    </div>
                </BCol>
            </BRow>

            <BModal v-model="showDeleteModal" title="Delete Confirmation" @ok="() => handleDelete(deletingRow)"
                ok-title="Yes, Delete" ok-variant="danger" :ok-disabled="deleteProcessing">
                <p><strong>{{ deletingRow?.name }}</strong></p>
                <p>You are about to delete this category. This action cannot be undone.</p>
                <BListGroup flush>
                    <BListGroupItem>Sync activity logs will be deleted.</BListGroupItem>
                </BListGroup>
                <p><strong>Are you sure you want to proceed?</strong></p>
            </BModal>
        </BCard>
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

const tableFields = [
    { key: 'sl', label: 'SL' },
    { key: 'name', label: 'Name' },
    { key: 'resolution', label: 'Resolution' },
    { key: 'created_at', label: 'Created At' },
    { key: 'actions', label: '' },
]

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
