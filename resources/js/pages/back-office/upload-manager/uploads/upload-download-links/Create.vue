<template>

    <Head :title="isUpdate ? `${uploadDownloadLink?.name}` + ' edit' : 'Upload Download Link create'" />
    <div class="dynamic-page">
        <BCard :header="isUpdate ? `${uploadDownloadLink?.name}` + ' edit' : 'Upload Download Link create'"
            header-tag="header">
            <BForm @submit.prevent="handleSave" enctype="multipart/form-data" name="saveForm">
                <BRow class="g-3">
                    <BCol md="6">
                        <BFormGroup>
                            <template #label>
                                Name <span class="text-danger">*</span>
                            </template>
                            <BFormInput v-model="saveForm.name" :state="saveForm.errors.name ? false : null" placeholder="Enter name" size="sm" />
                            <BFormInvalidFeedback v-if="saveForm.errors.name">
                                {{ saveForm.errors.name }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="6">
                        <BFormGroup>
                            <template #label>
                                Upload download resolution <span class="text-danger">*</span>
                            </template>
                            <VSelectInfinityLoadingApi :selectedItem="uploadDownloadLink?.upload_download_resolution"
                                fieldName="upload_download_resolution_id" :form="saveForm"
                                :apiUrl="route('search.upload-download-resolutions')"
                                :error="saveForm.errors.upload_download_resolution_id" selectedLabelKey="name"
                                selectedValueKey="id" apiLabelKey="name" apiValueKey="id" :multiple="false"
                                v-if="pageReady" />
                            <BFormInvalidFeedback v-if="saveForm.errors.upload_download_resolution_id">
                                {{ saveForm.errors.upload_download_resolution_id }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="6">
                        <BFormGroup>
                            <template #label>
                                Url <span class="text-danger">*</span>
                            </template>
                            <BFormInput v-model="saveForm.url" :state="saveForm.errors.url ? false : null" type="url"
                                placeholder="Enter url" size="sm" />
                            <BFormInvalidFeedback v-if="saveForm.errors.url">
                                {{ saveForm.errors.url }}
                            </BFormInvalidFeedback>
                        </BFormGroup>

                        <View v-if="saveForm.url" :uploadDownloadLink="uploadDownloadLink" class="mt-2" />
                    </BCol>

                    <BCol md="6">
                        <BRow>
                            <BCol md="4" class="d-flex align-items-center">
                                <label class="col-form-label col-form-label-sm">Is direct url</label>
                            </BCol>
                            <BCol md="8">
                                <BFormCheckbox v-model="saveForm.is_direct_url" switch size="sm" />
                            </BCol>
                        </BRow>
                    </BCol>

                    <BCol md="12" class="text-center">
                        <BButton type="submit" variant="outline-success" :disabled="saveForm.processing" size="sm">
                            <BSpinner small v-if="saveForm.processing" />
                            <FontAwesomeIcon icon="save" v-else class="me-1" />
                            Save
                        </BButton>
                    </BCol>
                </BRow>
            </BForm>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import View from '@/components/common/upload-download-link/View.vue'
import VSelectInfinityLoadingApi from '@/components/common/v-select/VSelectInfinityLoadingApi.vue'

import { computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAswasomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faSave, faFile } from '@fortawesome/free-solid-svg-icons'

FontAswasomeLibrary.add(faSave, faFile)
defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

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
    pageReady.value = true
})
</script>
