<template>

    <Head :title="isUpdate ? `${uploadCategory?.name}` + ' edit' : 'Category create'" />

    <div class="dynamic-page back-office-upload-manager-upload-categories-create-page">
        <div class="card shadow-sm">
            <div class="card-header fw-semibold">
                {{ isUpdate ? `${uploadCategory?.name}` + ' edit' : 'Category create' }}
            </div>
            <div class="card-body">
                <form @submit.prevent="handleSave" enctype="multipart/form-data" name="saveForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">
                                Name <span class="text-danger">*</span>
                            </label>
                            <input v-model="saveForm.name" placeholder="Enter name" class="form-control form-control-sm"
                                :class="{ 'is-invalid': saveForm.errors.name }">
                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.name }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Brief</label>
                            <textarea v-model="saveForm.brief" class="form-control form-control-sm"
                                placeholder="Enter brief" rows="4"
                                :class="{ 'is-invalid': saveForm.errors.brief }"></textarea>
                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.brief }}
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Description</label>
                            <textarea v-model="saveForm.description" placeholder="Enter description" rows="8"
                                class="form-control form-control-sm"
                                :class="{ 'is-invalid': saveForm.errors.description }"></textarea>
                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.description }}
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Has Parent</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch"
                                            v-model="saveForm.has_parent">
                                        <label class="form-check-label"></label>
                                    </div>
                                </div>

                                <div v-if="saveForm.has_parent" class="col-md-6">
                                    <label class="form-label">
                                        Parent <span class="text-danger">*</span>
                                    </label>

                                    <SelectInfinityLoadingApi :selectedItem="uploadCategory?.parent"
                                        fieldName="parent_id" :form="saveForm"
                                        :apiUrl="route('search.upload-category-tree')"
                                        :error="saveForm.errors.parent_id" selectedLabelKey="indentation_name"
                                        selectedValueKey="id" apiLabelKey="indentation_name" apiValueKey="id"
                                        :multiple="false" />

                                    <div class="invalid-feedback d-block">
                                        {{ saveForm.errors.parent_id }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Thumbnail Image Url</label>
                                    <input v-model="saveForm.thumbnail_url" placeholder="Enter thumbnail image url"
                                        class="form-control form-control-sm"
                                        :class="{ 'is-invalid': saveForm.errors.thumbnail_url }">
                                    <p>
                                        Please upload image to a free image server like <b> <a
                                                href="https://imgbb.com/">Imgbb</a> </b>
                                        and add the direct link here.
                                    </p>
                                    <div class="invalid-feedback d-block">
                                        {{ saveForm.errors.thumbnail_url }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <MediaBlurImage v-if="saveForm.thumbnail_url" :src="saveForm.thumbnail_url"
                                    :alt="saveForm?.name" />
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="mb-3"><label class="form-label">SEO Title</label>
                                        <input v-model="saveForm.seo_title" type="text"
                                            placeholder="Enter SEO title" class="form-control form-control-sm"
                                            :class="{ 'is-invalid': saveForm.errors.seo_title }">
                                        <div class="invalid-feedback d-block">
                                            {{ saveForm.errors.seo_title }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3"><label class="form-label">SEO Brief</label>
                                        <textarea v-model="saveForm.seo_brief" rows="3"
                                            placeholder="Enter SEO brief" class="form-control form-control-sm"
                                            :class="{ 'is-invalid': saveForm.errors.seo_brief }"></textarea>
                                        <div class="invalid-feedback d-block">
                                            {{ saveForm.errors.seo_brief }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3"><label class="form-label">SEO Keywords</label>
                                        <input v-model="saveForm.seo_keywords" placeholder="Add keyword" separator=","
                                            class="form-control form-control-sm"
                                            :class="{ 'is-invalid': saveForm.errors.seo_keywords }">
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
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch"
                                            v-model="saveForm.is_active">
                                        <label class="form-check-label"></label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 text-center">
                            <button type="submit" :disabled="saveForm.processing"
                                class="btn btn-outline-success btn-sm">
                                <span v-if="saveForm.processing" class="spinner-border spinner-border-sm" role="status"
                                    aria-hidden="true"></span>
                                <FontAwesomeIcon icon="save" v-else class="me-1" />
                                Save
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import MediaBlurImage from '@/components/common/media/BlurImage.vue'
import SelectInfinityLoadingApi from '@/components/common/multi-select/SelectInfinityLoadingApi.vue'

import { computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAswasomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faSave } from '@fortawesome/free-solid-svg-icons'

FontAswasomeLibrary.add(faSave)

defineOptions({ layout: Layout })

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
    thumbnail_url: uploadCategory?.thumbnail_url || null,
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
})
</script>
