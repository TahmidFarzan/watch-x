<template>

    <Head :title="isUpdate ? `${uploadDownloadResolution?.name}` + ' edit' : 'Upload Download Resolution create'" />
    <div class="dynamic-page back-office-upload-manager-upload-download-resolutions-create-page">
        <div class="card shadow-sm"><div class="card-header fw-semibold">isUpdate ? `${uploadDownloadResolution?.name}` + ' edit' : 'Upload Download Resolution create'</div><div class="card-body">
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
                        <div class="mb-3"><label class="form-label">Brief</label>
                            <textarea v-model="saveForm.brief" size="sm" placeholder="Enter brief" rows="4" class="form-control" :class="{ 'is-invalid': saveForm.errors.brief }"></textarea>
                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.brief }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 text-center">
                        <button type="submit" :disabled="saveForm.processing" class="btn btn-outline-success">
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

import { computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faSave } from '@fortawesome/free-solid-svg-icons'


defineOptions({ layout: Layout })

FontAwesomeLibrary.add(faSave)

const { uploadDownloadResolution } = defineProps({
    uploadDownloadResolution: Object,
})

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
})
</script>
