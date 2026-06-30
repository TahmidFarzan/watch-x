<template>

    <Head :title="isUpdate ? `${uploadTag?.name}` + ' edit' : 'Tag create'" />
    <div class="dynamic-page back-office-upload-manager-upload-tags-create-page">
        <div class="card shadow-sm"><div class="card-header fw-semibold">isUpdate ? `${uploadTag?.name}` + ' edit' : 'Tag create'</div><div class="card-body">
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
                    <div class="col-md-6">
                        <div class="mb-3"><label class="form-label">Brief</label>
                            <textarea v-model="saveForm.brief" size="sm" placeholder="Enter brief" rows="4" class="form-control" :class="{ 'is-invalid': saveForm.errors.brief }"></textarea>
                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.brief }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="mb-3"><label class="form-label">Description</label>
                            <textarea v-model="saveForm.description" size="sm" placeholder="Enter description" rows="8" class="form-control" :class="{ 'is-invalid': saveForm.errors.description }"></textarea>
                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.description }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="mb-3"><label class="form-label">SEO Title</label>
                                    <input v-model="saveForm.seo_title" type="text" size="sm" placeholder="Enter SEO title" class="form-control" :class="{ 'is-invalid': saveForm.errors.seo_title }">
                                    <div class="invalid-feedback d-block">
                                        {{ saveForm.errors.seo_title }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3"><label class="form-label">SEO Brief</label>
                                    <textarea v-model="saveForm.seo_brief" size="sm" rows="3" placeholder="Enter SEO brief" class="form-control" :class="{ 'is-invalid': saveForm.errors.seo_brief }"></textarea>
                                    <div class="invalid-feedback d-block">
                                        {{ saveForm.errors.seo_brief }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3"><label class="form-label">SEO Keywords</label>
                                    <input v-model="saveForm.seo_keywords" placeholder="Add keyword" separator="," size="sm" class="form-control" :class="{ 'is-invalid': saveForm.errors.seo_keywords }">
                                    <div class="invalid-feedback d-block">
                                        {{ saveForm.errors.seo_keywords }}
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

const { uploadTag } = defineProps({
    uploadTag: Object,
})

const isUpdate = computed(() => !!uploadTag?.slug)

const saveForm = useForm({
    name: uploadTag?.name || null,
    brief: uploadTag?.brief || null,
    description: uploadTag?.description || null,
    is_active: uploadTag?.is_active ?? true,
    seo_brief: uploadTag?.seo_brief || null,
    seo_title: uploadTag?.seo_title || null,
    seo_keywords: uploadTag?.seo_keywords?.split(',') || ''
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
            route('back-office.upload-manager.tags.update', { slug: uploadTag?.slug }),
            { ...saveForm.data(), _method: 'patch' },
            requestConfig
        )
    } else {
        saveForm.post(route('back-office.upload-manager.tags.save'), requestConfig)
    }
}

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Shop', href: route('back-office.upload-manager.index') },
                { text: 'Tags', href: route('back-office.upload-manager.tags.index') },

                { text: (isUpdate.value ? `${uploadTag?.name}` + " edit" : 'Tag create'), active: true }
            ],
        })
    )

})
</script>
