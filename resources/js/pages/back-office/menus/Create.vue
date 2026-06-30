<template>

    <Head :title="isUpdate ? `${menu?.name}` + ' edit' : 'Menu create'" />
    <div class="dynamic-page back-office-menus-create-page">
        <div class="card shadow-sm"><div class="card-header fw-semibold">isUpdate ? `${menu?.name}` + ' edit' : 'Menu create'</div><div class="card-body">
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
                            <div class="col-md-4">
                                <div class="row">
                                    <div class="col-md-4 d-flex align-items-center">
                                        <label class="col-form-label col-form-label-sm">Topbar</label>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" v-model="saveForm.is_topbar"><label class="form-check-label"></label></div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="row">
                                    <div class="col-md-4 d-flex align-items-center">
                                        <label class="col-form-label col-form-label-sm">Header</label>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" v-model="saveForm.is_header"><label class="form-check-label"></label></div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="row">
                                    <div class="col-md-4 d-flex align-items-center">
                                        <label class="col-form-label col-form-label-sm">Footer</label>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" v-model="saveForm.is_footer"><label class="form-check-label"></label></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-4 d-flex align-items-center">
                                <label class="col-form-label col-form-label-sm">Active</label>
                            </div>
                            <div class="col-md-8">
                                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" v-model="saveForm.is_active"><label class="form-check-label"></label></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 text-center">
                        <button type="submit" :disabled="saveForm.processing" class="btn btn-outline-success">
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

import { computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faSave } from '@fortawesome/free-solid-svg-icons'

defineOptions({ layout: Layout })

FontAwesomeLibrary.add(faSave)

const { menu } = defineProps({
    menu: Object,
})

const isUpdate = computed(() => !!menu?.slug)

const saveForm = useForm({
    name: menu?.name || null,
    is_topbar: menu?.is_topbar ?? false,
    is_header: menu?.is_header ?? false,
    is_footer: menu?.is_footer ?? false,
    is_active: menu?.is_active ?? true,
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

    return valid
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
            route('back-office.menus.update', { slug: menu?.slug }),
            { ...saveForm.data(), _method: 'patch' },
            requestConfig
        )
    } else {
        saveForm.post(route('back-office.menus.save'), requestConfig)
    }
}

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Menus', href: route('back-office.menus.index') },

                { text: (isUpdate.value ? `${menu?.name}` + " edit" : 'Menu create'), active: true }
            ],
        })
    )
})
</script>
