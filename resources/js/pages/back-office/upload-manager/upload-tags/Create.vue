<template>

    <Head :title="isUpdate ? `${uploadTag?.name}` + ' edit' : 'Tag create'" />
    <div class="dynamic-page">
        <BCard :header="isUpdate ? `${uploadTag?.name}` + ' edit' : 'Tag create'" header-tag="header">
            <BForm @submit.prevent="handleSave" enctype="multipart/form-data" name="saveForm">
                <BRow class="g-3">
                    <BCol md="6">
                        <BFormGroup>
                            <template #label>
                                Name <span class="text-danger">*</span>
                            </template>
                            <BFormInput v-model="saveForm.name"
                                :state="saveForm.errors.name ? false : null" placeholder="Enter name" size="sm" />
                            <BFormInvalidFeedback v-if="saveForm.errors.name">
                                {{ saveForm.errors.name }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>
                    <BCol md="6">
                        <BFormGroup label="Brief">
                            <BFormTextarea v-if="pageReady" v-model="saveForm.brief" size="sm"
                                placeholder="Enter brief" rows="4" :state="saveForm.errors.brief ? false : null" />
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
                                <BFormGroup label="SEO Title">
                                    <BFormInput v-model="saveForm.seo_title" type="text" size="sm"
                                        placeholder="Enter SEO title" :state="saveForm.errors.seo_title ? false : null" />
                                    <BFormInvalidFeedback>
                                        {{ saveForm.errors.seo_title }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="SEO Brief">
                                    <BFormTextarea v-if="pageReady" v-model="saveForm.seo_brief" size="sm"
                                        rows="3" placeholder="Enter SEO brief"
                                        :state="saveForm.errors.seo_brief ? false : null" />
                                    <BFormInvalidFeedback>
                                        {{ saveForm.errors.seo_brief }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="SEO Keywords">
                                    <BFormTags v-model="saveForm.seo_keywords" placeholder="Add keyword"
                                        separator="," :state="saveForm.errors.seo_keywords ? false : null" size="sm" />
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
                                <BFormCheckbox v-model="saveForm.is_active" switch size="lg" />
                            </BCol>
                        </BRow>
                    </BCol>

                    <BCol md="12" class="text-center">
                        <BButton type="submit" variant="outline-success" :disabled="saveForm.processing">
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

import { computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faSave } from '@fortawesome/free-solid-svg-icons'

import 'vue-select/dist/vue-select.css'

defineOptions({ layout: Layout })

FontAwesomeLibrary.add(faSave)

const { uploadTag } = defineProps({
    uploadTag: Object,
})

const pageReady = inject("pageReady")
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

    pageReady.value = true
})
</script>
