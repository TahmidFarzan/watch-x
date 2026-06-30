<template>

    <Head :title="isUpdate ? `${menuItem?.name}` + ' edit' : 'Menu item create'" />

    <div class="dynamic-page back-office-menus-menu-items-create-page">
        <div class="card shadow-sm"><div class="card-header fw-semibold">isUpdate ? `${menuItem?.name}` + ' edit' : 'Menu item create'</div><div class="card-body">
            <div>
                Latest Url:

                <code class="cursor-pointer bg-gray-100 px-2 py-1 rounded" @click="copyUrl('latest')">
                    {{ route('latest') }}
                </code>

                <span v-if="copiedRoute === 'latest'" class="text-green-600 ml-2">
                    Copied
                </span>
            </div>

            <div>
                Home Url:

                <code class="cursor-pointer bg-gray-100 px-2 py-1 rounded" @click="copyUrl('home')">
                    {{ route('home') }}
                </code>

                <span v-if="copiedRoute === 'home'" class="text-green-600 ml-2">
                    Copied
                </span>
            </div>


            <div>
                Search Url:

                <code class="cursor-pointer bg-gray-100 px-2 py-1 rounded" @click="copyUrl('search')">
                    {{ route('search') }}
                </code>

                <span v-if="copiedRoute === 'search'" class="text-green-600 ml-2">
                    Copied
                </span>
            </div>

            <form @submit.prevent="handleSave" enctype="multipart/form-data" name="saveForm">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">
                                Name <span class="text-danger">*</span>
                            </label>
                            <input v-model="saveForm.name" placeholder="Enter name" size="sm" class="form-control" :class="{ 'is-invalid': saveForm.errors.name }">
                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.name }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="mb-3"><label class="form-label">Has Parent</label>
                                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" v-model="saveForm.has_parent"><label class="form-check-label"></label></div>
                                </div>
                            </div>

                            <div v-if="saveForm.has_parent" class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">
                                        Parent <span class="text-danger">*</span>
                                    </label>

                                    <SelectInfinityLoadingApi :selectedItem="menuItem?.parent"
                                        fieldName="parent_id" :form="saveForm"
                                        :apiUrl="route('search.menu-item-tree') + '?menu_id=' + menu?.id"
                                        :error="saveForm.errors.parent_id" selectedLabelKey="indentation_name"
                                        selectedValueKey="id" apiLabelKey="indentation_name" apiValueKey="id"
                                        :multiple="false" />

                                    <div class="invalid-feedback d-block">
                                        {{ saveForm.errors.parent_id }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-4 d-flex align-items-center">
                                        <label class="col-form-label col-form-label-sm">Custom</label>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" v-model="saveForm.is_custom"><label class="form-check-label"></label></div>
                                    </div>
                                </div>
                            </div>

                            <div v-if="saveForm.is_custom" class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">
                                        Url <span class="text-danger">*</span>
                                    </label>
                                    <input v-model="saveForm.url" placeholder="Enter url" size="sm" type="url" class="form-control" :class="{ 'is-invalid': saveForm.errors.url }">
                                    <div class="invalid-feedback d-block">
                                        {{ saveForm.errors.url }}
                                    </div>
                                </div>
                            </div>

                            <div v-if="!saveForm.is_custom" class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">
                                        Menu model <span class="text-danger">*</span>
                                    </label>

                                    <SelectInfinityLoadingApi :selectedItem="saveForm?.menu_model_type"
                                        fieldName="menu_model_type" :form="saveForm"
                                        :apiUrl="route('search.menu-item-models')"
                                        :error="saveForm.errors.menu_model_type" selectedLabelKey="name"
                                        selectedValueKey="id" apiLabelKey="name" apiValueKey="id" :multiple="false" />

                                    <div class="invalid-feedback d-block">
                                        {{ saveForm.errors.menu_model_type }}
                                    </div>
                                </div>
                            </div>

                            <div v-if="!saveForm.is_custom" class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">
                                        Model Record <span class="text-danger">*</span>
                                    </label>

                                    <SelectInfinityLoadingApi
                                        v-if="saveForm.menu_model_type == menuItemModels.UPLOAD_CATEGORY"
                                        :selectedItem="menuItem?.menu_model_type" fieldName="menu_model_id"
                                        :form="saveForm" :apiUrl="route('search.upload-category-tree')"
                                        :error="saveForm.errors.menu_model_id" selectedLabelKey="indentation_name"
                                        selectedValueKey="id" apiLabelKey="indentation_name" apiValueKey="id"
                                        :multiple="false" />

                                    <SelectInfinityLoadingApi
                                        v-if="saveForm.menu_model_type == menuItemModels.PAGE"
                                        :form="saveForm" fieldName="menu_model_id"
                                        :selectedItem="menuItem?.menu_model" :apiUrl="route('search.page-tree')"
                                        :error="saveForm.errors.menu_model_id" selectedLabelKey="indentation_title"
                                        selectedValueKey="id" apiLabelKey="indentation_title" apiValueKey="id"
                                        :multiple="false" :placeholder="'Select record'" />

                                    <div class="invalid-feedback d-block">
                                        {{ saveForm.errors.menu_model_id }}
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="col-md-6">
                        <div class="mb-3"><label class="form-label">Position</label>
                            <input v-model="saveForm.position" placeholder="Enter position" size="sm" type="number" class="form-control" :class="{ 'is-invalid': saveForm.errors.position }">
                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.position }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 text-center">
                        <button type="submit" :disabled="saveForm.processing" class="btn btn-outline-success btn-sm">
                            <span v-if="saveForm.processing" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            <FontAwesomeIcon icon="save" v-else class="me-1" />
                            Save
                        </button>
                    </div>
                </div>
            </form>
        </div></div>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import SelectInfinityLoadingApi from '@/components/common/multi-select/SelectInfinityLoadingApi.vue'

import { computed, ref, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAswasomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faSave } from '@fortawesome/free-solid-svg-icons'

import {
    menuItemModels
} from '@/composables/useMenu'
import { extractModelName } from '@/composables/useStringFormat'

FontAswasomeLibrary.add(faSave)

defineOptions({ layout: Layout })

const { menuItem, menu } = defineProps({
    menuItem: Object,
    menu: Object,
})

const copiedRoute = ref(null)

const isUpdate = computed(() => !!menuItem?.slug)

const saveForm = useForm({
    name: menuItem?.name || null,
    url: menuItem?.url || null,
    is_custom: menuItem?.is_custom || false,
    position: menuItem?.position || false,

    menu_model_type: extractModelName(menuItem?.menu_model_type) || null,
    menu_model_id: menuItem?.menu_model_id || null,

    has_parent: menuItem?.has_parent || false,
    parent_id: menuItem?.parent_id || null,
})


function validateForm() {
    saveForm.clearErrors()
    let valid = true

    if (!saveForm.name || saveForm.name.trim() === '') {
        saveForm.setError('name', 'Name is required.')
        valid = false
    } else if (saveForm.name.length > 200) {
        saveForm.setError('name', 'Name must not exceed 200 characters.')
        valid = false
    }

    if (saveForm.has_parent && !saveForm.parent_id) {
        saveForm.setError('parent_id', 'Parent category is required.')
        valid = false
    }

    if (saveForm.is_custom && !saveForm.url) {
        saveForm.setError('url', 'Url is required.')
        valid = false
    }

    if (!saveForm.is_custom) {
        if (!saveForm.menu_model_type) {
            saveForm.setError('menu_model_type', 'Menu model is required.')
            valid = false
        }

        if (!saveForm.menu_model_id) {
            saveForm.setError('menu_model_id', 'Menu model record is required.')
            valid = false
        }
    }

    return valid
}

const copyUrl = async (routeName) => {
    const url = route(routeName)

    await navigator.clipboard.writeText(url)

    copiedRoute.value = routeName

    setTimeout(() => {
        copiedRoute.value = null
    }, 1500)
}

function handleSave() {
    if (saveForm.processing) return

    if (!validateForm()) return

    saveForm.processing = true

    const requestConfig = {
        preserveScroll: true,
        preserveState: true,
        forceFormData: true,
        onSuccess: () => {
            saveForm.reset()
            saveForm.clearErrors()
        },
        onError: (errors) => {
            saveForm.clearErrors()
            saveForm.setError(errors)
        },
        onFinish: () => {
            saveForm.processing = false
        }
    }

    if (isUpdate.value) {
        intertiaJsRoute.post(
            route('back-office.menus.menu-items.update', { menuSlug: menu?.slug, slug: menuItem?.slug }),
            { ...saveForm.data(), _method: 'patch' },
            requestConfig
        )
    } else {
        saveForm.post(route('back-office.menus.menu-items.save', { menuSlug: menu?.slug }), requestConfig)
    }
}

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Menus', href: route('back-office.menus.index') },
                { text: menu?.name, href: route('back-office.menus.details', { slug: menu?.slug }) },
                { text: 'Menu items', href: route('back-office.menus.menu-items.index', { menuSlug: menu?.slug }) },
                { text: (isUpdate.value ? `${menuItem?.name}` + " edit" : 'Menu item create'), active: true }
            ],
        })
    )
})
</script>
