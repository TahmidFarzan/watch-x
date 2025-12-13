<template>

    <Head :title="isUpdate ? `${uploadDownloadResolution?.name}` + ' edit' : 'Upload Download Resolution create'" />
    <div class="dynamic-page">
        <BCard :header="isUpdate ? `${uploadDownloadResolution?.name}` + ' edit' : 'Upload Download Resolution create'" header-tag="header">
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

const { uploadDownloadResolution } = defineProps({
    uploadDownloadResolution: Object,
})

const pageReady = inject("pageReady")
const isUpdate = computed(() => !!uploadDownloadResolution?.slug)

const saveForm = useForm({
    name: uploadDownloadResolution?.name || null,
    brief: uploadDownloadResolution?.brief || null,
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
            route('back-office.upload-manager.download-resolutions.update', { slug: uploadDownloadResolution?.slug }),
            { ...saveForm.data(), _method: 'patch' },
            requestConfig
        )
    } else {
        saveForm.post(route('back-office.upload-manager.download-resolutions.save'), requestConfig)
    }
}

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Upload', href: route('back-office.upload-manager.index') },
                { text: 'Upload Download Resolutions', href: route('back-office.upload-manager.download-resolutions.index') },

                { text: (isUpdate.value ? `${uploadDownloadResolution?.name}` + " edit" : 'Tag create'), active: true }
            ],
        })
    )

    pageReady.value = true
})
</script>
