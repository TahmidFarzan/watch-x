<template>

    <Head :title="isUpdate ? `${uploadCategory?.name}` + ' edit' : 'Category create'" />

    <div class="dynamic-page">
        <BCard :header="isUpdate ? `${uploadCategory?.name}` + ' edit' : 'Category create'" header-tag="header">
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
                                <BFormGroup label="Has Parent">
                                    <BFormCheckbox v-model="saveForm.has_parent" switch size="sm" />
                                </BFormGroup>
                            </BCol>

                            <BCol md="6" v-if="saveForm.has_parent">
                                <BFormGroup>
                                    <template #label>
                                        Parent <span class="text-danger">*</span>
                                    </template>

                                    <VSelectInfinityLoadingApi :selectedItem="uploadCategory?.parent" fieldName="parent_id"
                                        :form="saveForm" :apiUrl="route('search.upload-category-tree')"
                                        :error="saveForm.errors.parent_id" selectedLabelKey="indentation_name"
                                        selectedValueKey="id" apiLabelKey="indentation_name" apiValueKey="id" :multiple="false"
                                        v-if="pageReady"/>

                                    <BFormInvalidFeedback v-if="saveForm.errors.parent_id">
                                        {{ saveForm.errors.parent_id }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>
                        </BRow>
                    </BCol>

                    <BCol md="12">
                        <BRow class="g-3">
                            <BCol md="6">
                                <BFormGroup label="Upload Thumbnail Image">
                                    <BFormFile v-model="saveForm.upload_thumbnail_image" size="sm" accept="image/*"
                                        :state="saveForm.errors.upload_thumbnail_image ? false : null"
                                        @change="onUploadImageChange" />
                                    <BFormInvalidFeedback>
                                        {{ saveForm.errors.upload_thumbnail_image }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>

                                <BCard class="mb-2" v-if="previewUploadThumbnailImage">
                                    <div class="d-flex justify-content-center">
                                        <figure class="figure m-0">
                                            <img :src="previewUploadThumbnailImage" class="img-fluid img-thumbnail"
                                                width="325" height="325" />
                                            <figcaption class="figure-caption text-center">Uploaded Image</figcaption>
                                        </figure>
                                    </div>
                                </BCard>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Select form media libery"></BFormGroup>
                                <SelectMediaFromMediaLibery input-prefix="thumbnail_image" :media-type="'image'"
                                    :fetch-url="route('search.medias')" @media-selected="onMediaSelected" />
                                <BFormInvalidFeedback>
                                    {{ saveForm.errors.media_selected_thumbnail_image_url }}
                                </BFormInvalidFeedback>

                                <BCard
                                    v-if="saveForm.media_selected_thumbnail_image_url && !previewUploadThumbnailImage"
                                    class="mt-2">
                                    <div class="d-flex justify-content-center">
                                        <figure class="figure">
                                            <img :src="saveForm.media_selected_thumbnail_image_url"
                                                class="img-fluid img-thumbnail" width="325" height="325" />
                                            <figcaption class="figure-caption text-center">Selected from Media
                                            </figcaption>
                                        </figure>
                                    </div>
                                </BCard>
                            </BCol>

                        </BRow>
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
import VSelectInfinityLoadingApi from '@/components/common/v-select/VSelectInfinityLoadingApi.vue'
import SelectMediaFromMediaLibery from '@/components/back-office/media/SelectFromMediaLibery.vue'

import { computed, onMounted, nextTick, inject} from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAswasomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faSave } from '@fortawesome/free-solid-svg-icons'

FontAswasomeLibrary.add(faSave)

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const { uploadCategory } = defineProps({
    uploadCategory: Object,
})

const isUpdate = computed(() => !!uploadCategory?.slug)

const saveForm = useForm({
    name: uploadCategory?.name || null,
    brief: uploadCategory?.brief || null,
    description: uploadCategory?.description || null,
    is_active: uploadCategory?.is_active ?? true,
    has_parent: (uploadCategory?.has_parent ? true : false) || false,
    parent_id: uploadCategory?.parent_id || null,
    seo_brief: uploadCategory?.seo_brief || null,
    seo_title: uploadCategory?.seo_title || null,
    seo_keywords: uploadCategory?.seo_keywords?.split(',') || '',
    upload_thumbnail_image: null,
    media_selected_thumbnail_image_url: null,
})

const previewUploadThumbnailImage = computed(() =>
    saveForm.upload_thumbnail_image
        ? URL.createObjectURL(saveForm.upload_thumbnail_image)
        : null
)

function onUploadImageChange() {
    saveForm.media_selected_thumbnail_image_url = null
}

function onMediaSelected(media) {
    saveForm.media_selected_thumbnail_image_url = media.url
    saveForm.upload_thumbnail_image = null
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

    if (saveForm.has_parent && !saveForm.parent_id) {
        saveForm.setError('parent_id', 'Parent category is required.')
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
            route('back-office.upload-manager.categories.update', { slug: uploadCategory?.slug }),
            { ...saveForm.data(), _method: 'patch' },
            requestConfig
        )
    } else {
        saveForm.post(route('back-office.upload-manager.categories.save'), requestConfig)
    }
}

onMounted(async () => {
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Upload manager', href: route('back-office.upload-manager.index') },
                { text: 'Categories', href: route('back-office.upload-manager.categories.index') },
                { text: (isUpdate.value ? `${uploadCategory?.name}` + " edit" : 'Category create'), active: true }
            ],
        })
    )

        await nextTick()
    pageReady.value = true
})
</script>
