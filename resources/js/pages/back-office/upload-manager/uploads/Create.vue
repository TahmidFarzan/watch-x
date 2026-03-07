<template>

    <Head :title="isUpdate ? `${upload?.name}` + ' edit' : 'Upload create'" />
    <div class="dynamic-page">
        <BCard :header="isUpdate ? `${upload?.name}` + ' edit' : 'Upload create'" header-tag="header">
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

                    <BCol md="12">
                        <BRow class="g-3">

                            <BCol md="6">
                                <BFormGroup>
                                    <template #label>
                                        Upload Category <span class="text-danger">*</span>
                                    </template>

                                    <VSelectInfinityLoadingApi :selectedItem="upload?.upload_category"
                                        fieldName="upload_category_id" :form="saveForm"
                                        :apiUrl="route('search.upload-category-tree')"
                                        :error="saveForm.errors.upload_category_id" selectedLabelKey="indentation_name"
                                        selectedValueKey="id" apiLabelKey="indentation_name" apiValueKey="id"
                                        :multiple="false" v-if="pageReady" />

                                    <BFormInvalidFeedback v-if="saveForm.errors.upload_category_id">
                                        {{ saveForm.errors.upload_category_id }}
                                    </BFormInvalidFeedback>

                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Tags">

                                    <VSelectInfinityLoadingApi :selectedItem="upload?.upload_tags"
                                        fieldName="upload_tag_ids" :form="saveForm"
                                        :apiUrl="route('search.upload-tags')" :error="saveForm.errors.upload_tag_ids"
                                        selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name"
                                        apiValueKey="id" :multiple="true" v-if="pageReady" />

                                    <BFormInvalidFeedback v-if="saveForm.errors.upload_tag_ids">
                                        {{ saveForm.errors.upload_tag_ids }}
                                    </BFormInvalidFeedback>

                                </BFormGroup>
                            </BCol>

                        </BRow>
                    </BCol>

                    <BCol md="6">
                        <BRow>
                            <BCol md="4" class="d-flex align-items-center">
                                <label class="col-form-label col-form-label-sm">Trending</label>
                            </BCol>
                            <BCol md="8">
                                <BFormCheckbox v-model="saveForm.is_trending" switch size="sm" />
                            </BCol>
                        </BRow>
                    </BCol>

                    <BCol md="6">
                        <BFormGroup label="Released date">
                            <BFormInput v-model="saveForm.released_date"
                                :state="saveForm.errors.released_date ? false : null"
                                placeholder="Enter released date"
                                size="sm"
                                type="date" />
                            <BFormInvalidFeedback v-if="saveForm.errors.released_date">
                                {{ saveForm.errors.released_date }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="6">
                        <BFormGroup label="Brief">
                            <BFormTextarea v-if="pageReady"
                                v-model="saveForm.brief"
                                size="sm"
                                rows="4"
                                placeholder="Enter brief"
                                :state="saveForm.errors.brief ? false : null" />
                            <BFormInvalidFeedback v-if="saveForm.errors.brief">
                                {{ saveForm.errors.brief }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="12">
                        <BFormGroup>

                            <template #label>
                                <div class="d-flex justify-content-between align-items-center">

                                    <span>Description</span>

                                    <BButton size="sm"
                                        variant="outline-primary"
                                        type="button"
                                        :disabled="aiLoading || !saveForm.name"
                                        @click="generateAI">

                                        <BSpinner small v-if="aiLoading" class="me-1"/>
                                        Generate using AI

                                    </BButton>

                                </div>
                            </template>

                            <TinyMCEEditor :key="editorKey"
                                inputField="description"
                                :form="saveForm"
                                erroField="description"
                                :isSimple="false" />

                            <BFormInvalidFeedback v-if="saveForm.errors.description">
                                {{ saveForm.errors.description }}
                            </BFormInvalidFeedback>

                        </BFormGroup>
                    </BCol>

                    <BCol md="12">
                        <BRow class="g-3">

                            <BCol md="6">
                                <BFormGroup label="Feature image url" class="mb-2">
                                    <BFormInput v-model="saveForm.feature_image_url"
                                        size="sm"
                                        type="url"
                                        :state="saveForm.errors.feature_image_url ? false : null" />
                                    <BFormInvalidFeedback>
                                        {{ saveForm.errors.feature_image_url }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>

                                Please upload image to a free image server like
                                <b><BLink href="https://imgbb.com/">Imgbb</BLink></b>

                                <MediaBlurImage v-if="saveForm.feature_image_url"
                                    :src="saveForm.feature_image_url"
                                    :alt="saveForm?.name"/>
                            </BCol>

                        </BRow>
                    </BCol>

                    <BCol md="12">
                        <BRow class="g-3">

                            <BCol md="6">
                                <BFormGroup label="Social thumbnail url" class="mb-2">
                                    <BFormInput v-model="saveForm.social_thumbnail_url"
                                        size="sm"
                                        type="url"
                                        :state="saveForm.errors.social_thumbnail_url ? false : null" />
                                    <BFormInvalidFeedback>
                                        {{ saveForm.errors.social_thumbnail_url }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>

                                <MediaBlurImage v-if="saveForm.social_thumbnail_url"
                                    :src="saveForm.social_thumbnail_url"
                                    :alt="saveForm.name"/>
                            </BCol>

                        </BRow>
                    </BCol>

                    <BCol md="12">
                        <BRow class="g-3">

                            <BCol md="6">
                                <BFormGroup label="SEO Title">
                                    <BFormInput v-model="saveForm.seo_title"
                                        size="sm"
                                        placeholder="Enter SEO title"
                                        :state="saveForm.errors.seo_title ? false : null" />
                                    <BFormInvalidFeedback>
                                        {{ saveForm.errors.seo_title }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="SEO Brief">
                                    <BFormTextarea v-if="pageReady" v-model="saveForm.seo_brief"
                                        size="sm"
                                        rows="3"
                                        placeholder="Enter SEO brief"
                                        :state="saveForm.errors.seo_brief ? false : null" />
                                    <BFormInvalidFeedback>
                                        {{ saveForm.errors.seo_brief }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="SEO Keywords">
                                    <BFormTags v-model="saveForm.seo_keywords"
                                        placeholder="Add keyword"
                                        separator=","
                                        :state="saveForm.errors.seo_keywords ? false : null"
                                        size="sm" />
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
                        <BButton type="submit"
                            variant="outline-success"
                            :disabled="saveForm.processing"
                            size="sm">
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
import MediaBlurImage from '@/components/common/media/BlurImage.vue'
import TinyMCEEditor from '@/components/common/tinymce/Editor.vue'
import VSelectInfinityLoadingApi from '@/components/common/v-select/InfinityLoadingApi.vue'

import axios from 'axios'

import { ref, computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAswasomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faSave, faFile } from '@fortawesome/free-solid-svg-icons'

import { formatDateForInput } from '@/composables/useDateTime'

FontAswasomeLibrary.add(faSave, faFile)

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const aiLoading = ref(false)
const editorKey = ref(0)

const { upload } = defineProps({
    upload: Object,
})

const isUpdate = computed(() => !!upload?.slug)

const saveForm = useForm({

    name: upload?.name || null,
    brief: upload?.brief || null,
    description: upload?.description || null,

    is_active: upload?.is_active ?? true,
    is_trending: upload?.is_trending ?? true,

    released_date: upload?.released_date ? formatDateForInput(upload?.released_date) : null,

    upload_category_id: upload?.upload_category_id || null,
    upload_tag_ids: upload?.upload_tag_ids || null,
    upload_category: upload?.upload_category || null,

    seo_brief: upload?.seo_brief || null,
    seo_title: upload?.seo_title || null,
    seo_keywords: upload?.seo_keywords ? upload.seo_keywords.split(',') : [],

    feature_image_url: upload?.feature_image_url,
    social_thumbnail_url: upload?.social_thumbnail_url || null,
})

async function generateAI() {

    saveForm.clearErrors()

    if (!saveForm.name || saveForm.name.trim() === '') {
        saveForm.setError('name', 'Name is required for AI generation.')
        return
    }

    aiLoading.value = true

    try {

        const response = await axios.post(
            route('back-office.gemini.upload.description.generate'),
            {
                name: saveForm.name,
                released_date: saveForm.released_date || null
            }
        )

        const payload = response?.data ?? {}

        if (payload.status !== 'success') {
            saveForm.setError('description', payload.message || 'AI generation failed.')
            return
        }

        const data = payload.data ?? {}

        if (data.brief !== undefined) saveForm.brief = data.brief
        if (data.seo_title !== undefined) saveForm.seo_title = data.seo_title
        if (data.seo_brief !== undefined) saveForm.seo_brief = data.seo_brief
        if (data.seo_keywords !== undefined) saveForm.seo_keywords = data.seo_keywords

        if (data.description !== undefined) {
            saveForm.description = data.description
            editorKey.value++
        }

    } catch (error) {

        let message = 'AI generation failed.'

        if (error?.response) {

            const response = error.response.data

            if (response?.errors) {

                Object.keys(response.errors).forEach(key => {
                    saveForm.setError(key, response.errors[key][0])
                })

                message = null

            } else if (response?.message) {

                message = response.message

            }

        } else if (error?.message) {

            message = error.message

        }

        if (message) {
            saveForm.setError('description', message)
        }

    } finally {

        aiLoading.value = false

    }

}

function validateForm() {

    saveForm.clearErrors()

    let valid = true

    if (!saveForm.name || saveForm.name.trim() === '') {
        saveForm.setError('name','Name is required.')
        valid = false
    }

    if (!saveForm.upload_category_id) {
        saveForm.setError('upload_category_id','Upload category is required.')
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
            route('back-office.upload-manager.uploads.update', { slug: upload?.slug }),
            { ...saveForm.data(), _method:'patch' },
            requestConfig
        )

    } else {

        saveForm.post(
            route('back-office.upload-manager.uploads.save'),
            requestConfig
        )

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
                { text: (isUpdate.value ? `${upload?.name} edit` : 'Upload create'), active: true }
            ],
        })
    )

    pageReady.value = true

})

</script>
