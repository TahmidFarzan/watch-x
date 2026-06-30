<template>

    <Head :title="isUpdate ? `${upload?.name}` + ' edit' : 'Upload create'" />
    <div class="dynamic-page back-office-upload-manager-uploads-create-page">
        <div class="card shadow-sm"><div class="card-header fw-semibold">isUpdate ? `${upload?.name}` + ' edit' : 'Upload create'</div><div class="card-body">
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
                                <div class="mb-3">
                                    <label class="form-label">
                                        Upload Category <span class="text-danger">*</span>
                                    </label>

                                    <SelectInfinityLoadingApi :selectedItem="upload?.upload_category"
                                        fieldName="upload_category_id" :form="saveForm"
                                        :apiUrl="route('search.upload-category-tree')"
                                        :error="saveForm.errors.upload_category_id" selectedLabelKey="indentation_name"
                                        selectedValueKey="id" apiLabelKey="indentation_name" apiValueKey="id"
                                        :multiple="false" />

                                    <div class="invalid-feedback d-block">
                                        {{ saveForm.errors.upload_category_id }}
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3"><label class="form-label">Tags</label>

                                    <SelectInfinityLoadingApi :selectedItem="upload?.upload_tags"
                                        fieldName="upload_tag_ids" :form="saveForm"
                                        :apiUrl="route('search.upload-tags')" :error="saveForm.errors.upload_tag_ids"
                                        selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name"
                                        apiValueKey="id" :multiple="true" />

                                    <div class="invalid-feedback d-block">
                                        {{ saveForm.errors.upload_tag_ids }}
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-4 d-flex align-items-center">
                                <label class="col-form-label col-form-label-sm">Trending</label>
                            </div>
                            <div class="col-md-8">
                                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" v-model="saveForm.is_trending"><label class="form-check-label"></label></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3"><label class="form-label">Released date</label>
                            <input v-model="saveForm.released_date" placeholder="Enter released date" size="sm" type="date" class="form-control" :class="{ 'is-invalid': saveForm.errors.released_date }">
                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.released_date }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3"><label class="form-label">Brief</label>
                            <textarea v-model="saveForm.brief" size="sm" rows="4" placeholder="Enter brief" class="form-control" :class="{ 'is-invalid': saveForm.errors.brief }"></textarea>
                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.brief }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="mb-3">

                            <label class="form-label">
                                <div class="d-flex justify-content-between align-items-center">

                                    <span>Description</span>

                                    <button type="button" :disabled="aiLoading || !saveForm.name" @click="generateAI" class="btn btn-outline-primary btn-sm">

                                        <span v-if="aiLoading" class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                                        Generate using AI

                                    </button>

                                </div>
                            </label>

                            <TinyMCEEditor :key="editorKey" inputField="description" :form="saveForm"
                                erroField="description" :isSimple="false" />

                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.description }}
                            </div>

                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="mb-3"><label class="form-label">Feature image url</label>
                                    <input v-model="saveForm.feature_image_url" size="sm" type="url" class="form-control" :class="{ 'is-invalid': saveForm.errors.feature_image_url }">
                                    <div class="invalid-feedback d-block">
                                        {{ saveForm.errors.feature_image_url }}
                                    </div>
                                </div>

                                Please upload image to a free image server like
                                <b>
                                    <a href="https://imgbb.com/">Imgbb</a>
                                </b>

                                <div class="d-flex justify-content-center">
                                    <figure class="figure">
                                        <MediaBlurImage v-if="saveForm.feature_image_url"
                                            :src="saveForm.feature_image_url" :alt="saveForm?.name" />
                                    </figure>
                                </div>

                            </div>

                            <div class="col-md-6">
                                <div class="mb-3"><label class="form-label">Social thumbnail url</label>
                                    <input v-model="saveForm.social_thumbnail_url" size="sm" type="url" class="form-control" :class="{ 'is-invalid': saveForm.errors.social_thumbnail_url }">
                                    <div class="invalid-feedback d-block">
                                        {{ saveForm.errors.social_thumbnail_url }}
                                    </div>
                                </div>

                                Please upload image to a free image server like
                                <b>
                                    <a href="https://imgbb.com/">Imgbb</a>
                                </b>

                                <div class="d-flex justify-content-center">
                                    <figure class="figure">
                                        <MediaBlurImage v-if="saveForm.social_thumbnail_url"
                                            :src="saveForm.social_thumbnail_url" :alt="saveForm.name" />
                                    </figure>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="mb-3"><label class="form-label">SEO Title</label>
                                    <input v-model="saveForm.seo_title" size="sm" placeholder="Enter SEO title" class="form-control" :class="{ 'is-invalid': saveForm.errors.seo_title }">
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
import MediaBlurImage from '@/components/common/media/BlurImage.vue'
import TinyMCEEditor from '@/components/common/tinymce/Editor.vue'
import SelectInfinityLoadingApi from '@/components/common/multi-select/SelectInfinityLoadingApi.vue'

import axios from 'axios'

import { ref, computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAswasomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faSave, faFile } from '@fortawesome/free-solid-svg-icons'

import { formatDateForInput } from '@/composables/useDateTime'

FontAswasomeLibrary.add(faSave, faFile)

defineOptions({ layout: Layout })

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
        saveForm.setError('name', 'Name is required.')
        valid = false
    }

    if (!saveForm.upload_category_id) {
        saveForm.setError('upload_category_id', 'Upload category is required.')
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
            { ...saveForm.data(), _method: 'patch' },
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
})

</script>

<style scoped>
.dynamic-page figure.figure {
    width: 100%;
    aspect-ratio: 16 / 9;
    background: #f4f4f4;
    overflow: hidden;
    border-radius: 10px;
}
</style>
