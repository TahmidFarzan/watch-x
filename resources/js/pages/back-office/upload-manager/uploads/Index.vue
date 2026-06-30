<template>

    <Head title="Uploads" />
    <div class="dynamic-page">
        <BCard>
            <BRow class="g-3">
                <BCol md="12">
                    <BLink v-if="canCreateUpload(authUser)" :href="route('back-office.upload-manager.uploads.create')" rel="noopener"
                        class="btn btn-primary">
                        <FontAwesomeIcon icon="plus" class="me-2" /> Create
                    </BLink>
                </BCol>

                <BCol md="12">
                    <BForm @submit.prevent="applyFilter" class="filter-form">
                        <BRow class="g-3">
                            <BCol md="4">
                                <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.per-pages')"
                                    :multiple="false" fieldName="per_page" :selectedItem="filterForm.per_page"
                                    selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name"
                                    apiValueKey="id" placeholder="Par page"
                                    error=""/>
                            </BCol>

                            <BCol md="4">
                                <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.users')"
                                    :multiple="false"  fieldName="created_by_id" selectedLabelKey="name"
                                    selectedValueKey="id" apiLabelKey="name" apiValueKey="id" placeholder="Created by"
                                    selectedItem="" error=""/>
                            </BCol>

                            <BCol md="4">
                                <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.upload-category-tree')"
                                    :multiple="false"  fieldName="upload_category_id" selectedLabelKey="indentation_name"
                                    selectedValueKey="id" apiLabelKey="indentation_name" apiValueKey="id" placeholder="Select upload category"
                                    :selectedItem="filterForm.upload_category_id" error="" />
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
                                    <BFormRadio v-model="filterForm.is_trending" :value="true">
                                        Trending
                                    </BFormRadio>

                                    <BFormRadio v-model="filterForm.is_populer" :value="true">
                                        Populer
                                    </BFormRadio>

                                    <BFormRadio v-model="filterForm.is_latest_release" :value="true">
                                        New released
                                    </BFormRadio>
                                </div>
                            </BCol>

                            <BCol md="4">
                                <div class="d-flex gap-3">
                                    <BFormRadio v-model="filterForm.is_active" :value="null">
                                        All
                                    </BFormRadio>
                                    <BFormRadio v-model="filterForm.is_active" :value="true">
                                        Active
                                    </BFormRadio>
                                    <BFormRadio v-model="filterForm.is_active" :value="false">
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
                        <BTable :items="uploads?.data" :fields="tableFields" bordered responsive hover small>
                            <template #cell(sl)="data">
                                {{ data.index + 1 }}
                            </template>

                            <template #cell(created_at)="data">
                                {{ formatDateTime(data.item.created_at) }}
                            </template>

                            <template #cell(uploadCategory)="data">
                                {{ data.item?.upload_category?.name_tree || "N/A" }}
                            </template>

                            <template #cell(is_active)="data">
                                {{ data.item.is_active ? 'Yes' : "No" }}
                            </template>

                            <template #cell(actions)="data">
                                <BDropdown variant="secondary" size="sm" right text="Actions" boundary="document">
                                    <BDropdownItem>
                                        <BButton size="sm" variant="info"
                                            :href="route('back-office.upload-manager.uploads.details', { slug: data.item.slug })">
                                            <FontAwesomeIcon icon="info" class="me-1" /> Details
                                        </BButton>
                                    </BDropdownItem>

                                    <BDropdownItem v-if="canUpdateUpload(authUser,data.item)">
                                        <BButton size="sm" variant="primary"
                                            :href="route('back-office.upload-manager.uploads.edit', { slug: data.item.slug })">
                                            <FontAwesomeIcon icon="pen" class="me-1" /> Edit
                                        </BButton>
                                    </BDropdownItem>

                                    <BDropdownItem v-if="canAccessUploadDownloadLink(authUser)">
                                        <BButton size="sm" variant="primary"
                                            :href="route('back-office.upload-manager.uploads.download-links.index', { uploadSlug: data.item.slug })">
                                            <FontAwesomeIcon icon="list" class="me-0" /> Links
                                        </BButton>
                                    </BDropdownItem>

                                    <BDropdownItem>
                                        <BForm v-if="data.item.is_active && canUpdateUpload(authUser,data.item)" @submit.prevent="handleInactive(data.item)">
                                            <BButton type="submit" variant="outline-secondary" size="sm"
                                                :disabled="inactiveProcessing === data.item.slug">
                                                <BSpinner small v-if="inactiveProcessing === data.item.slug"
                                                    class="me-1" />
                                                <FontAwesomeIcon icon="eye-slash" /> Inactive
                                            </BButton>
                                        </BForm>

                                        <BForm v-if="!data.item.is_active && canUpdateUpload(authUser,data.item)" @submit.prevent="handleActive(data.item)">
                                            <BButton type="submit" variant="outline-secondary" size="sm"
                                                :disabled="activeProcessing === data.item.slug">
                                                <BSpinner small v-if="activeProcessing === data.item.slug"
                                                    class="me-1" />
                                                <FontAwesomeIcon icon="eye" /> Active
                                            </BButton>
                                        </BForm>
                                    </BDropdownItem>

                                    <BDropdownItem v-if="canDeleteUpload(authUser,data.item)">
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

const tableFields = [
    { key: 'sl', label: 'SL' },
    { key: 'name', label: 'Name' },
    { key: 'uploadCategory', label: 'Upload category' },
    { key: 'created_at', label: 'Created At' },
    { key: 'is_active', label: 'Active' },
    { key: 'actions', label: '' },
]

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
    is_trending:null,
    is_populer:null,
    is_latest_release:null,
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

    intertiaJsRoute.patch(route('back-office.upload-manager.uploads.inactive', { slug: upload?.slug }), {
        onFinish: () => {
            inactiveProcessing.value = false
        },
    })
}

const handleActive = (upload) => {
    if (activeProcessing.value) return
    activeProcessing.value = true

    intertiaJsRoute.patch(route('back-office.upload-manager.uploads.active', { slug: upload?.slug }), {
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
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Upload manager', href: route('back-office.upload-manager.index') },
                { text: 'Uploads', active: true },
            ],
        })
    )
})
</script>
