<template>

    <Head :title="isUpdate ? `${record?.name}` + ' edit' : 'Media create'" />
    <div class="dynamic-page">
        <BCard :header="isUpdate ? `${record?.name}` + ' edit' : 'Media create'" header-tag="header">
            <BForm @submit.prevent="handleMediaSave" enctype="multipart/form-data" name="saveForm">
                <BRow class="g-3">

                    <BCol md="6">
                        <BFormGroup>
                            <template #label>
                                Name <span class="text-danger">*</span>
                            </template>
                            <BFormInput v-model="saveForm.name" :state="saveForm.errors.name ? false : null"
                                placeholder="Enter profession" />
                            <BFormInvalidFeedback v-if="saveForm.errors.name">
                                {{ saveForm.errors.name }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="6">
                        <BFormGroup label="Alt">
                            <BFormInput v-model="saveForm.alt" :state="saveForm.errors.alt ? false : null"
                                placeholder="Enter profession" />
                            <BFormInvalidFeedback v-if="saveForm.errors.alt">
                                {{ saveForm.errors.alt }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="6">
                        <BFormGroup label="Caption">
                            <BFormInput v-model="saveForm.caption" :state="saveForm.errors.caption ? false : null"
                                placeholder="Enter profession" />
                            <BFormInvalidFeedback v-if="saveForm.errors.caption">
                                {{ saveForm.errors.caption }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="6">
                        <BFormGroup>
                            <template #label>
                                Media type <span class="text-danger">*</span>
                            </template>
                            <BFormRadioGroup v-model="saveForm.media_type"
                                :state="saveForm.errors.media_type ? false : null" :options="mediaTypeOptions"
                                name="media_type" buttons button-variant="outline-primary"></BFormRadioGroup>

                            <BFormInvalidFeedback v-if="saveForm.errors.media_type">
                                {{ saveForm.errors.media_type }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="6" v-if="saveForm.media_type === 'Upload'">
                        <BFormGroup label="Media">

                            <BFormFile @change="e => saveForm.media = e.target.files[0]"
                                :state="saveForm.errors.media ? false : null" :required="isUploadRequired" />
                            <BFormInvalidFeedback v-if="saveForm.errors.media">
                                {{ saveForm.errors.media }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="6" v-if="saveForm.media_type === 'Url'">
                        <BFormGroup label="Url">
                            <BFormInput v-model="saveForm.media_url" type="url"
                                :state="saveForm.errors.media_url ? false : null" placeholder="Enter url"
                                :required="!isUploadRequired" />
                            <BFormInvalidFeedback v-if="saveForm.errors.media_url">
                                {{ saveForm.errors.media_url }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="12" class="text-center">
                        <BButton type="submit" variant="primary" :disabled="saveForm.processing">
                            <BSpinner small class="me-2" v-if="saveForm.processing" />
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

defineOptions({ layout: Layout })

const { record } = defineProps({
    record: Object,
})

const pageReady = inject("pageReady")

const isUpdate = computed(() => !!record?.id)
const isUploadRequired = computed(() => saveForm.media_type === 'Upload' && !isUpdate.value)

const saveForm = useForm({
    name: record?.name || '',
    alt: record?.alt || '',
    caption: record?.caption || '',
    media_type: record?.media_type || 'Upload',
    media: null,
    media_url: record?.url || '',
})

const mediaTypeOptions = [
    { text: 'Upload', value: 'Upload' },
    { text: 'Url', value: 'Url' },
]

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

    if (!saveForm.media_type || saveForm.media_type.trim() === '') {
        saveForm.setError('media_type', 'Media type is required.')
        valid = false
    }

    return valid
}

function handleMediaSave() {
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
            route('back-office.medias.update', { slug: record?.slug }),
            { ...saveForm.data(), _method: 'patch' },
            requestConfig
        )
    } else {
        saveForm.post(route('back-office.medias.update'), requestConfig)
    }
}

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Medias', href: route('back-office.medias.index') },
                { text: (isUpdate.value ? `${record?.name}` + " edit" : 'Media create'), active: true }
            ],
        })
    )

    pageReady.value = true
})
</script>
