<template>

    <Head title="Setting" />
    <div class="dynamic-page">
        <BCard :header="`${titleFormat(props.record?.name)} edit`" header-tag="header">
            <BForm @submit.prevent="handleSave" name="saveForm">
                <BRow class="g-3">
                    <BCol md="12">
                        <BRow class="g-3">
                            <BCol md="6">
                                <BFormGroup label="Media library media disk">
                                    <VSelect v-model="saveForm.media_library_media_disk"
                                        :options="mediaMediaLibraryMediaDiskOptions" :reduce="opt => opt.value"
                                        @search="q => loadMediaMediaLibraryMediaDisks(q)" label="label"
                                        :state="saveForm.errors.media_library_media_disk ? false : null"
                                        :class="{ 'is-invalid': saveForm.errors.media_library_media_disk }"
                                        placeholder="Select media disk" />
                                    <div v-if="saveForm.errors.media_library_media_disk"
                                        class="invalid-feedback d-block">
                                        {{ saveForm.errors.media_library_media_disk }}
                                    </div>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="AWS access key id">
                                    <BFormInput type="text" v-model="saveForm.aws_access_key_id"
                                        :state="saveForm.errors.aws_access_key_id ? false : null"
                                        placeholder="Enter aws access key id" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.aws_access_key_id">
                                        {{ saveForm.errors.aws_access_key_id }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="AWS access access key">
                                    <BFormInput type="text" v-model="saveForm.aws_secret_access_key"
                                        :state="saveForm.errors.aws_secret_access_key ? false : null"
                                        placeholder="Enter aws secret access key" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.aws_secret_access_key">
                                        {{ saveForm.errors.aws_secret_access_key }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="AWS bucket">
                                    <BFormInput type="text" v-model="saveForm.aws_bucket"
                                        :state="saveForm.errors.aws_bucket ? false : null"
                                        placeholder="Enter aws bucket" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.aws_bucket">
                                        {{ saveForm.errors.aws_bucket }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="AWS use path style endpoint">
                                    <BFormCheckbox v-model="saveForm.aws_use_path_style_endpoint"
                                        value="true" unchecked-value="false" switch>
                                        Yes
                                    </BFormCheckbox>
                                </BFormGroup>
                            </BCol>
                        </BRow>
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

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'

import VSelect from 'vue-select'

import { titleFormat } from '@/Composables/useUtil'
import { fetchMediaMediaLibraryMediaDisks } from '@/Composables/useSystemApi'

import 'vue-select/dist/vue-select.css'

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const mediaMediaLibraryMediaDiskOptions = ref([])
const mediaMediaLibraryMediaDiskLoading = ref(false)

const props = defineProps({
    record: {
        type: Object,
        default: () => ({})
    },
})

async function loadMediaMediaLibraryMediaDisks(search = '') {
    mediaMediaLibraryMediaDiskLoading.value = true
    mediaMediaLibraryMediaDiskOptions.value = await fetchMediaMediaLibraryMediaDisks({
        labelKey: 'name',
        valueKey: 'id',
        search,
    })
    mediaMediaLibraryMediaDiskLoading.value = false
}

const saveForm = useForm({
    media_library_media_disk: props.record?.env_options?.media_library_media_disk ?? "public",
    aws_access_key_id: props.record?.env_options?.aws_access_key_id ?? null,
    aws_secret_access_key: props.record?.env_options?.aws_secret_access_key ?? null,
    aws_bucket: props.record?.env_options?.aws_bucket ?? null,
    aws_use_path_style_endpoint: props.record?.env_options?.aws_use_path_style_endpoint ?? false,
})

function validateForm() {
    saveForm.clearErrors()
    let valid = true

    if (!saveForm.media_library_media_disk || saveForm.media_library_media_disk.trim() === '') {
        saveForm.setError('media_library_media_disk', 'Media library media disk is required.')
        valid = false
    }

    return valid
}

function handleSave() {
    if (saveForm.processing) return
    if (!validateForm()) return
    saveForm.post(route('back-office.settings.save', { slug: props.record?.slug }), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            saveForm.clearErrors()
            saveForm.reset()
        },
        onError: (errors) => {
            saveForm.clearErrors()
            saveForm.setError(errors)

        },
        onFinish: () => {
            saveForm.processing = false
        }
    })

}

onMounted(async () => {

    await Promise.all([
        loadMediaMediaLibraryMediaDisks()
    ])

    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Settings', href: route('back-office.settings.index') },
                { text: `${titleFormat(props.record?.name)} edit`, active: true }
            ],
        })
    )

    pageReady.value = true
})

</script>
