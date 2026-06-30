<template>

    <Head title="Themes" />
    <div class="dynamic-page back-office-themes-index-page">
        <div class="card shadow-sm"><div class="card-body">
            <div class="row g-3">

                <div class="col-md-12">
                    <form @submit.prevent="applyFilter" class="filter-form">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.per-pages')"
                                    :multiple="false" fieldName="per_page" :selectedItem="filterForm.per_page"
                                    selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                    placeholder="Par page" error="" />
                            </div>

                            <div class="col-md-4">
                                <SelectInfinityLoadingApi :form="filterForm" :apiUrl="route('search.users')"
                                    :multiple="false" fieldName="created_by_id" selectedLabelKey="name"
                                    selectedValueKey="id" apiLabelKey="name" apiValueKey="id" placeholder="Created by"
                                    selectedItem="" error="" />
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
                                    <th scope="col">Group</th>
                                    <th scope="col">Label</th>
                                    <th scope="col">Created At</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in themes?.data || []" :key="item?.id || item?.slug || index">
                                    <td>{{ index + 1 }}</td>
                                    <td>{{ item?.group }}</td>
                                    <td>{{ item?.label }}</td>
                                    <td>{{ formatDateTime(item.created_at) }}</td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1 align-items-center">
                                            <a :href="route('back-office.themes.details', { slug: item?.slug })" class="btn btn-info btn-sm">
                                                <FontAwesomeIcon icon="info" class="me-1" /> Details
                                            </a>
                                            <a v-if="canUpdateTheme(authUser,item)" :href="route('back-office.themes.edit', { slug: item?.slug })" class="btn btn-primary btn-sm">
                                                <FontAwesomeIcon icon="pen" class="me-1" /> Edit
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="!(themes?.data || []).length">
                                    <td colspan="5" class="text-center text-muted py-4">No records found.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                        <ModelPagination :pagination="paginationOnly" />
                    </div>
                </div>

            </div>

        </div></div>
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

import { canUpdateTheme, } from '@/composables/useUserPermissions'

FontAwesomeLibrary.add(faTrash, faFilter, faInfo, faPlus, faPen, faEye, faEyeSlash, faBars)

defineOptions({ layout: Layout })

const { themes } = defineProps({
    themes: Object,
})

const authUser = inject("authUser")

const filterForm = useForm({
    per_page: '',
    date: '',
    search: '',
    created_by_id: '',
    status: ''
})

const paginationOnly = computed(() => {
    if (!themes) return {}
    const { data, ...rest } = themes
    return rest
})

const applyFilter = () => {
    if (filterForm.processing) return

    const cleanParams = itemListFilterParameters(filterForm.data())
    intertiaJsRoute.get(route('back-office.themes.index'), cleanParams, {
        replace: true,
        preserveScroll: true,
        preserveState: true,
        onFinish: () => {
            filterForm.processing = false
        },
    })
}


onMounted(async () => {
    const urlParams = new URLSearchParams(window.location.search)

    filterForm.per_page = urlParams.get('per_page') || ''
    filterForm.created_by_id = urlParams.get('created_by_id') || ''
    filterForm.date = urlParams.get('date') || ''
    filterForm.search = urlParams.get('search') || ''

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
                { text: 'Themes', active: true },
            ],
        })
    )
})

</script>
