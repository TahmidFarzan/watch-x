<template>

    <Head :title="isUpdate ? `${uploadDownloadLink?.name}` + ' edit' : 'Upload Download Link create'" />
    <div class="dynamic-page back-office-upload-manager-uploads-upload-download-links-create-page">
        <div class="card shadow-sm"><div class="card-header fw-semibold">isUpdate ? `${uploadDownloadLink?.name}` + ' edit' : 'Upload Download Link create'</div><div class="card-body">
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
                        <div class="mb-3">
                            <label class="form-label">
                                Upload download resolution <span class="text-danger">*</span>
                            </label>
                            <SelectInfinityLoadingApi :selectedItem="uploadDownloadLink?.upload_download_resolution"
                                fieldName="upload_download_resolution_id" :form="saveForm"
                                :apiUrl="route('search.upload-download-resolutions')"
                                :error="saveForm.errors.upload_download_resolution_id" selectedLabelKey="name"
                                selectedValueKey="id" apiLabelKey="name" apiValueKey="id" :multiple="false"
                                />
                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.upload_download_resolution_id }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">
                                Url <span class="text-danger">*</span>
                            </label>
                            <input v-model="saveForm.url" type="url" placeholder="Enter url" size="sm" class="form-control" :class="{ 'is-invalid': saveForm.errors.url }">
                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.url }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-4 d-flex align-items-center">
                                <label class="col-form-label col-form-label-sm">Is direct url</label>
                            </div>
                            <div class="col-md-8">
                                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" v-model="saveForm.is_direct_url"><label class="form-check-label"></label></div>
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

import { computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAswasomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faSave, faFile } from '@fortawesome/free-solid-svg-icons'

FontAswasomeLibrary.add(faSave, faFile)
defineOptions({ layout: Layout })

const { upload, uploadDownloadLink } = defineProps({
    uploadDownloadLink: Object,
    upload: Object,
})

const isUpdate = computed(() => !!uploadDownloadLink?.slug)


const saveForm = useForm({
    name: uploadDownloadLink?.name || null,
    url: uploadDownloadLink?.url || null,
    upload_download_resolution_id: uploadDownloadLink?.upload_download_resolution_id || null,
    is_direct_url: uploadDownloadLink?.is_direct_url || true,
})

function validateForm() {
    saveForm.clearErrors()
    let valid = true
    if (!saveForm.upload_download_resolution_id) {
        saveForm.setError('upload_download_resolution_id', 'Upload Download Resolution is required.')
        valid = false
    }

    if (!saveForm.url) {
        saveForm.setError('url', 'Url is required.')
        valid = false
    }

    if (!saveForm.name) {
        saveForm.setError('name', 'Namel is required.')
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
            route('back-office.upload-manager.uploads.download-links.update', { uploadSlug: upload?.slug, slug: uploadDownloadLink?.slug }),
            { ...saveForm.data(), _method: 'patch' },
            requestConfig
        )
    } else {
        saveForm.post(route('back-office.upload-manager.uploads.download-links.save', { uploadSlug: upload?.slug }), requestConfig)
    }
}

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Upload manager', href: route('back-office.upload-manager.index') },
                { text: 'Uploads', href: route('back-office.upload-manager.uploads.index') },
                { text: upload?.name, href: route('back-office.upload-manager.uploads.details', { slug: upload?.slug }) },
                { text: 'Upload Download Links', href: route('back-office.upload-manager.uploads.download-links.index', { uploadSlug: upload?.slug }) },
                { text: (isUpdate.value ? `${uploadDownloadLink?.name}` + " edit" : 'Upload Download Link create'), active: true }
            ],
        })
    )
})
</script>
