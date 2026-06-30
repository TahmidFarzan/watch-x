<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import ModelPagination from '@/components/common/model/Pagination.vue'

import { ref, computed, onMounted, inject } from 'vue'
import { Head, router as intertiaJsRoute  } from '@inertiajs/vue3'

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

library.add(faTrash, faInfo, faPen, faPlus, faEyeSlash,faEye)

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

const tableFields = [
    { key: 'sl', label: 'SL' },
    { key: 'title', label: 'Title' },
    { key: 'created_at', label: 'Created At' },
    { key: 'is_default', label: 'Default' },
    { key: 'is_published', label: 'Published' },
    { key: 'actions', label: '' }
]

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

    <div class="dynamic-page">

        <BCard>

            <BRow class="g-3">

                <BCol md="12" class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Pages</h5>

                    <BLink v-if="canCreatePage(authUser)" :href="route('back-office.pages.create')" class="btn btn-primary">
                        <FontAwesomeIcon icon="plus" class="me-2" />
                        Create
                    </BLink>
                </BCol>

                <BCol md="12">
                    <BForm @submit.prevent="applyFilter" class="filter-form">

                        <BRow class="g-3">

                            <BCol md="4">
                                <BFormInput v-model="filterForm.per_page" placeholder="Per Page" />
                            </BCol>

                            <BCol md="4">
                                <BFormInput v-model="filterForm.created_by_id" placeholder="Created By" />
                            </BCol>

                            <BCol md="4">
                                <BFormInput type="date" v-model="filterForm.date" />
                            </BCol>

                            <BCol md="4">
                                <BFormInput type="search" v-model="filterForm.search" placeholder="Search..." />
                            </BCol>

                            <BCol md="4">
                                <BFormInput v-model="filterForm.parent_id" placeholder="Parent" />
                            </BCol>

                            <BCol md="12" class="d-flex justify-content-center">
                                <BButton type="submit" variant="primary">
                                    Filter
                                </BButton>
                            </BCol>

                        </BRow>

                    </BForm>
                </BCol>

                <BCol md="12">

                    <div class="table-container">

                        <BTable :items="pages?.data" :fields="tableFields" bordered responsive hover small>

                            <template #cell(sl)="data">
                                {{ data.index + 1 }}
                            </template>

                            <template #cell(created_at)="data">
                                {{ formatDateTime(data.item.created_at) }}
                            </template>

                            <template #cell(is_default)="data">
                                {{ data.item.is_default ? 'Yes' : 'No' }}
                            </template>

                            <template #cell(is_published)="data">
                                {{ data.item.is_published ? 'Yes' : 'No' }}
                            </template>

                            <template #cell(actions)="data">

                                <BDropdown text="Actions" size="sm">

                                    <BDropdownItem>
                                        <BButton size="sm" variant="info"
                                            :href="route('back-office.pages.details', { slug: data.item.slug })">
                                            <FontAwesomeIcon icon="info" class="me-1" />
                                            Details
                                        </BButton>
                                    </BDropdownItem>

                                    <BDropdownItem v-if="canUpdatePage(authUser, data.item)">
                                        <BButton size="sm" variant="primary"
                                            :href="route('back-office.pages.edit', { slug: data.item.slug })">
                                            <FontAwesomeIcon icon="pen" class="me-1" />
                                            Edit
                                        </BButton>
                                    </BDropdownItem>

                                    <BDropdownItem v-if="data.item.is_published && canTrashPage(authUser, data.item)">
                                        <BButton size="sm" variant="warning" @click="handleTrash(data.item)">
                                            <FontAwesomeIcon icon="eye-slash" class="me-1" />
                                            Trash
                                        </BButton>
                                    </BDropdownItem>

                                    <BDropdownItem v-if="!data.item.is_published && canRestorePage(authUser, data.item)">
                                        <BButton size="sm" variant="primary" @click="handleRestore(data.item)">
                                            <FontAwesomeIcon icon="eye" class="me-1" />
                                            Restory
                                        </BButton>
                                    </BDropdownItem>

                                    <BDropdownItem v-if="!data.item.is_published && canDeletePage(authUser, data.item)">
                                        <BButton size="sm" variant="danger" @click="confirmDelete(data.item)">
                                            <FontAwesomeIcon icon="trash" class="me-1" />
                                            Delete
                                        </BButton>
                                    </BDropdownItem>

                                </BDropdown>

                            </template>

                        </BTable>

                        <ModelPagination :pagination="paginationOnly" />

                    </div>

                </BCol>

            </BRow>

        </BCard>

    </div>

    <BModal v-model="showDeleteModal" title="Delete Page">

        <BListGroup flush>

            <BListGroupItem>
                <strong>{{ deletingRow?.title }}</strong>
            </BListGroupItem>

            <BListGroupItem>
                Are you sure you want to delete this page?
            </BListGroupItem>

            <BListGroupItem>
                This action cannot be undone.
            </BListGroupItem>

        </BListGroup>

        <div class="d-flex justify-content-end gap-2 mt-3">
            <BButton variant="secondary" @click="showDeleteModal = false">Cancel</BButton>
            <BButton variant="danger" @click="handleDelete(deletingRow)" :disabled="deleteProcessing">
                Delete
            </BButton>
        </div>

    </BModal>

</template>
