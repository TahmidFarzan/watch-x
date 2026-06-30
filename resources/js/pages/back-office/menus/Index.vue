<template>

    <Head title="Menus" />
    <div class="dynamic-page">
        <BCard>
            <BRow class="g-3">
                <BCol md="12">
                    <BLink v-if="canCreateMenu(authUser)" :href="route('back-office.menus.create')" rel="noopener" class="btn btn-primary">
                        <FontAwesomeIcon icon="plus" class="me-2" /> Create
                    </BLink>
                </BCol>

                <BCol md="12">
                    <BForm @submit.prevent="applyFilter" class="filter-form">
                        <BRow class="g-3">
                            <BCol md="4">
                                <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.per-pages')"
                                    :multiple="false" fieldName="per_page" :selectedItem="filterForm.per_page"
                                    selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                    placeholder="Par page" error="" />
                            </BCol>

                            <BCol md="4">
                                <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.users')"
                                    :multiple="false" fieldName="created_by_id" selectedLabelKey="name"
                                    selectedValueKey="id" apiLabelKey="name" apiValueKey="id" placeholder="Created by"
                                    selectedItem="" error="" />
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
                        <BTable :items="menus?.data" :fields="tableFields" bordered responsive hover small>
                            <template #cell(sl)="data">
                                {{ data.index + 1 }}
                            </template>

                            <template #cell(created_at)="data">
                                {{ formatDateTime(data.item.created_at) }}
                            </template>

                            <template #cell(is_active)="data">
                                {{ data.item.is_active ? 'Yes' : "No" }}
                            </template>

                            <template #cell(actions)="data">
                                <BDropdown variant="secondary" size="sm" right text="Actions" boundary="document">
                                    <BDropdownItem>
                                        <BButton size="sm" variant="info"
                                            :href="route('back-office.menus.details', { slug: data.item?.slug })">
                                            <FontAwesomeIcon icon="info" class="me-1" /> Details
                                        </BButton>
                                    </BDropdownItem>

                                    <BDropdownItem>
                                        <BButton v-if="canUpdateMenu(authUser,data.item)" size="sm" variant="primary"
                                            :href="route('back-office.menus.edit', { slug: data.item?.slug })">
                                            <FontAwesomeIcon icon="pen" class="me-1" /> Edit
                                        </BButton>
                                    </BDropdownItem>

                                    <BDropdownItem>
                                        <BButton v-if="canAccessMenuItem(authUser)" size="sm" variant="secondary"
                                            :href="route('back-office.menus.menu-items.index', { menuSlug: data.item?.slug })">
                                            <FontAwesomeIcon icon="bars" class="me-1" /> Menu Items
                                        </BButton>
                                    </BDropdownItem>

                                    <BDropdownItem>
                                        <BForm v-if="data.item.is_active && canUpdateMenu(authUser,data.item)" @submit.prevent="handleInactive(data.item)">
                                            <BButton type="submit" variant="outline-secondary" size="sm"
                                                :disabled="inactiveProcessing === data.item?.slug">
                                                <BSpinner small v-if="inactiveProcessing === data.item?.slug"
                                                    class="me-1" />
                                                <FontAwesomeIcon icon="eye-slash" /> Inactive
                                            </BButton>
                                        </BForm>

                                        <BForm v-if="!data.item.is_active && canUpdateMenu(authUser,data.item)" @submit.prevent="handleActive(data.item)">
                                            <BButton type="submit" variant="outline-secondary" size="sm"
                                                :disabled="activeProcessing === data.item?.slug">
                                                <BSpinner small v-if="activeProcessing === data.item?.slug"
                                                    class="me-1" />
                                                <FontAwesomeIcon icon="eye" /> Active
                                            </BButton>
                                        </BForm>
                                    </BDropdownItem>

                                    <BDropdownItem>
                                        <BButton v-if="canDeleteMenu(authUser,data.item)" size="sm" variant="danger" @click="confirmDelete(data.item)"
                                            :disabled="deleteProcessing">
                                            <BSpinner small
                                                v-if="deleteProcessing && deletingRow?.slug === data.item?.slug"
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
                <p>You are about to delete this menus. This action cannot be undone.</p>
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

const tableFields = [
    { key: 'sl', label: 'SL' },
    { key: 'name', label: 'Name' },
    { key: 'created_at', label: 'Created At' },
    { key: 'is_active', label: 'Active' },
    { key: 'actions', label: '' },
]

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

    intertiaJsRoute.patch(route('back-office.menus.inactive', { slug: menu?.slug }), {
        onFinish: () => {
            inactiveProcessing.value = null
        },
    })
}

const handleActive = (menu) => {
    if (activeProcessing.value) return
    activeProcessing.value = menu?.slug

    intertiaJsRoute.patch(route('back-office.menus.active', { slug: menu?.slug }), {
        onFinish: () => {
            activeProcessing.value = null
        },
    })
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
