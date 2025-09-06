<template>

    <Head :title="isUpdate ? `${props.record?.name}` + ' edit' : 'Upload create'" />
    <div class="dynamic-page">
        <BCard :header="isUpdate ? `${props.record?.name}` + ' edit' : 'Upload create'" header-tag="header">
            <BForm @submit.prevent="handleSave" enctype="multipart/form-data" name="saveForm">
                <BRow class="g-3">
                    <BCol md="6">
                        <BFormGroup>
                            <template #label>
                                Name <span class="text-danger">*</span>
                            </template>
                            <BFormInput v-model="saveForm.name" :state="saveForm.errors.name ? false : null"
                                placeholder="Enter name" size="sm" />
                            <BFormInvalidFeedback v-if="saveForm.errors.name">
                                {{ saveForm.errors.name }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="6">
                        <BFormGroup>
                            <template #label>
                                Upload type <span class="text-danger">*</span>
                            </template>
                            <VSelect v-model="saveForm.upload_type" label="label" placeholder="Select upload type"
                                :options="uploadTypeOptions" :reduce="opt => opt.value" :loading="uploadTypeLoading"
                                @search="loadUploadTypes" :state="saveForm.errors.upload_type ? false : null" clearable
                                size="sm" :class="{ 'is-invalid': saveForm.errors.upload_type }" />
                            <BFormInvalidFeedback v-if="saveForm.errors.upload_type">
                                {{ saveForm.errors.upload_type }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="6">
                        <BFormGroup>
                            <template #label>
                                Upload Category <span class="text-danger">*</span>
                            </template>
                            <VSelect v-model="saveForm.upload_category_id" label="label"
                                placeholder="Select upload category" :options="uploadCategoryOptions"
                                :reduce="opt => opt.value" :loading="uploadCategoryLoading"
                                @search="loadUploadCategories"
                                :state="saveForm.errors.upload_category_id ? false : null" clearable size="sm"
                                :class="{ 'is-invalid': saveForm.errors.upload_category_id }" />
                            <BFormInvalidFeedback v-if="saveForm.errors.upload_category_id">
                                {{ saveForm.errors.upload_category_id }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="6">
                        <BFormGroup label="Brief">
                            <BFormTextarea v-if="pageReady" v-model="saveForm.brief" size="sm" placeholder="Enter brief"
                                rows="4" :state="saveForm.errors.brief ? false : null" />
                            <BFormInvalidFeedback v-if="saveForm.errors.brief">
                                {{ saveForm.errors.brief }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="12">
                        <BFormGroup label="Description">
                            <BFormTextarea v-if="pageReady" v-model="saveForm.description" size="sm"
                                placeholder="Enter description" rows="8"
                                :state="saveForm.errors.description ? false : null" />
                            <BFormInvalidFeedback v-if="saveForm.errors.description">
                                {{ saveForm.errors.description }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="12">
                        <BRow class="g-3">
                            <BCol md="6">
                                <BFormGroup label="Upload feature image" class="mb-2">
                                    <BFormFile v-model="saveForm.upload_feature_image" size="sm" accept="image/*"
                                        :state="saveForm.errors.upload_feature_image ? false : null"
                                        @change="onUploadFeatureImageChange" />
                                    <BFormInvalidFeedback>
                                        {{ saveForm.errors.upload_feature_image }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                                <FilePreview :fileData="previewUploadFeatureImage" caption="Uploaded Image" />
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Select from media library"></BFormGroup>
                                <SelectMediaFromMediaLibery input-prefix="feature_image" :media-type="'image'"
                                    :fetch-url="route('search.medias')" @media-selected="onFeatureImageMediaSelected" />
                                <BFormInvalidFeedback>
                                    {{ saveForm.errors.media_selected_feature_image_url }}
                                </BFormInvalidFeedback>
                                <FilePreview
                                    v-if="saveForm.media_selected_feature_image_url && !previewUploadFeatureImage"
                                    :fileData="{ type: 'image', url: saveForm.media_selected_feature_image_url }"
                                    caption="Selected from Media" />
                            </BCol>
                        </BRow>
                    </BCol>

                    <BCol md="12">
                        <BRow class="g-3">
                            <BCol md="6">
                                <BFormGroup label="Upload feature video" class="mb-2">
                                    <BFormFile v-model="saveForm.upload_feature_video" size="sm" accept="video/*"
                                        :state="saveForm.errors.upload_feature_video ? false : null"
                                        @change="onUploadFeatureVideoChange" />
                                    <BFormInvalidFeedback>
                                        {{ saveForm.errors.upload_feature_video }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                                <FilePreview :fileData="previewUploadFeatureVideo" caption="Uploaded Video" />
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Select from media library"></BFormGroup>
                                <SelectMediaFromMediaLibery input-prefix="feature_video" :media-type="'video'"
                                    :fetch-url="route('search.medias')" @media-selected="onFeatureVideoMediaSelected" />
                                <BFormInvalidFeedback>
                                    {{ saveForm.errors.media_selected_feature_video_url }}
                                </BFormInvalidFeedback>
                                <FilePreview
                                    v-if="saveForm.media_selected_feature_video_url && !previewUploadFeatureVideo"
                                    :fileData="{ type: 'video', url: saveForm.media_selected_feature_video_url }"
                                    caption="Selected from Media" />
                            </BCol>
                        </BRow>
                    </BCol>

                    <BCol md="6">
                        <BFormGroup label="Upload main media" class="mb-2">
                            <BFormFile v-model="saveForm.upload_main_media" size="sm"
                                :state="saveForm.errors.upload_main_media ? false : null" />
                            <BFormInvalidFeedback>
                                {{ saveForm.errors.upload_main_media }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                        <FilePreview :fileData="previewUploadMainMedia" caption="Uploaded File" />
                    </BCol>

                    <BCol md="12">
                        <BRow class="g-3">
                            <BCol md="6">
                                <BFormGroup label="SEO Title">
                                    <BFormInput v-model="saveForm.seo_title" type="text" size="sm"
                                        placeholder="Enter SEO title"
                                        :state="saveForm.errors.seo_title ? false : null" />
                                    <BFormInvalidFeedback>
                                        {{ saveForm.errors.seo_title }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="SEO Brief">
                                    <BFormTextarea v-if="pageReady" v-model="saveForm.seo_brief" size="sm" rows="3"
                                        placeholder="Enter SEO brief"
                                        :state="saveForm.errors.seo_brief ? false : null" />
                                    <BFormInvalidFeedback>
                                        {{ saveForm.errors.seo_brief }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="SEO Keywords">
                                    <BFormTags v-model="saveForm.seo_keywords" placeholder="Add keyword" separator=","
                                        :state="saveForm.errors.seo_keywords ? false : null" size="sm" />
                                    <BFormInvalidFeedback>
                                        {{ saveForm.errors.seo_keywords }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>
                        </BRow>
                    </BCol>

                    <BCol md="6">
                        <BRow>
                            <BCol md="4" class="d-flex align-items-center">
                                <label class="col-form-label col-form-label-sm">Active</label>
                            </BCol>
                            <BCol md="8">
                                <BFormCheckbox v-model="saveForm.is_active" switch size="sm" />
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
import SelectMediaFromMediaLibery from '@/components/back-office/media/SelectFromMediaLibery.vue'
import FilePreview from '@/components/common/upload/FilePreview.vue'

import { computed, ref, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import VSelect from 'vue-select'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAswasomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faSave, faFile } from '@fortawesome/free-solid-svg-icons'

import {
    fetchUploadTypes,
    fetchUploadCategoryTree as fetchUploadCategories
} from '@/Composables/useSystemApi'

import 'vue-select/dist/vue-select.css'

FontAswasomeLibrary.add(faSave, faFile)
defineOptions({ layout: Layout })

const pageReady = inject("pageReady")
const props = defineProps({ record: Object })

const uploadCategoryOptions = ref([])
const uploadCategoryLoading = ref(false)
const uploadTypeOptions = ref([])
const uploadTypeLoading = ref(false)

const isUpdate = computed(() => !!props.record?.slug)

const saveForm = useForm({
    name: props.record?.name || '',
    brief: props.record?.brief || '',
    description: props.record?.description || '',
    is_active: props.record?.is_active ?? true,
    upload_type: props.record?.upload_type || null,
    upload_category_id: props.record?.upload_category_id || null,
    seo_brief: props.record?.seo_brief || '',
    seo_title: props.record?.seo_title || '',
    seo_keywords: props.record?.seo_keywords?.split(',') || '',
    upload_feature_image: null,
    media_selected_feature_image_url: null,
    upload_feature_video: null,
    media_selected_feature_video_url: null,
    upload_main_media: null,
})

const previewUploadFeatureImage = computed(() => {
    const file = saveForm.upload_feature_image
    if (!file) return null
    return { type: 'image', url: URL.createObjectURL(file), name: file.name }
})

const previewUploadFeatureVideo = computed(() => {
    const file = saveForm.upload_feature_video
    if (!file) return null
    return { type: 'video', url: URL.createObjectURL(file), name: file.name }
})

const previewUploadMainMedia = computed(() => {
    const file = saveForm.upload_main_media
    if (!file) return null
    const url = URL.createObjectURL(file)
    const type = file.type
    if (type.startsWith('image/')) return { type: 'image', url, name: file.name }
    if (type.startsWith('video/')) return { type: 'video', url, name: file.name }
    if (type.startsWith('audio/')) return { type: 'audio', url, name: file.name }
    return { type: 'file', url, name: file.name }
})

const loadUploadCategories = async (search = '') => {
    uploadCategoryLoading.value = true
    uploadCategoryOptions.value = await fetchUploadCategories({ labelKey: 'name', valueKey: 'id', search })
    uploadCategoryLoading.value = false
}

const loadUploadTypes = async (search = '') => {
    uploadTypeLoading.value = true
    uploadTypeOptions.value = await fetchUploadTypes({ labelKey: 'name', valueKey: 'id', search })
    uploadTypeLoading.value = false
}

function onUploadFeatureImageChange() {
    saveForm.media_selected_feature_image_url = null
}
function onFeatureImageMediaSelected(media) {
    saveForm.media_selected_feature_image_url = media.url
    saveForm.upload_feature_image = null
}
function onUploadFeatureVideoChange() {
    saveForm.media_selected_feature_video_url = null
}
function onFeatureVideoMediaSelected(media) {
    saveForm.media_selected_feature_video_url = media.url
    saveForm.upload_feature_video = null
}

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
    if (!saveForm.upload_category_id) {
        saveForm.setError('upload_category_id', 'Upload category is required.')
        valid = false
    }
    if (!saveForm.upload_type) {
        saveForm.setError('upload_type', 'Upload type is required.')
        valid = false
    }
    if (!saveForm.upload_main_media) {
        saveForm.setError('upload_main_media', 'Upload main media is required.')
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
            route('back-office.upload-manager.uploads.update', { slug: props.record?.slug }),
            { ...saveForm.data(), _method: 'patch' },
            requestConfig
        )
    } else {
        saveForm.post(route('back-office.upload-manager.uploads.save'), requestConfig)
    }
}

onMounted(async () => {
    await Promise.all([loadUploadTypes(), loadUploadCategories()])
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Upload manager', href: route('back-office.upload-manager.index') },
                { text: 'Uploads', href: route('back-office.upload-manager.uploads.index') },
                { text: (isUpdate.value ? `${props.record?.name}` + " edit" : 'Upload create'), active: true }
            ],
        })
    )
    pageReady.value = true
})
</script>
