<template>

    <Head title="Setting" />
    <div class="dynamic-page">
        <BCard :header="`${titleFormat(props.record?.name)} edit`" header-tag="header">
            <BForm @submit.prevent="handleSave" name="saveForm">
                <BRow class="g-3">
                    <BCol md="12">
                        <BRow class="g-3">
                            <BCol md="6">
                                <BFormGroup label="Log viewer enabled">
                                    <BFormCheckbox v-model="saveForm.log_viewer_enabled" value="true"
                                        unchecked-value="false" switch>
                                        Yes
                                    </BFormCheckbox>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Log viewer datetime">
                                    <VSelectInfinityLoadingApi :form="saveForm" :apiUrl="route('search.log-viewer-date-time-formats')"
                                        :multiple="false" fieldName="log_viewer_datetime_format" :selectedItem="saveForm.log_viewer_datetime_format"
                                        :error="saveForm.errors.log_viewer_datetime_format"
                                        selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name"
                                        apiValueKey="id" placeholder="Select" v-if="pageReady" />
                                    <div v-if="saveForm.errors.log_viewer_datetime_format"
                                        class="invalid-feedback d-block">
                                        {{ saveForm.errors.log_viewer_datetime_format }}
                                    </div>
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
import VSelectInfinityLoadingApi from '@/components/common/v-select/VSelectInfinityLoadingApi.vue'

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'

import { titleFormat } from '@/composables/useUtil'

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const props = defineProps({
    record: {
        type: Object,
        default: () => ({})
    },
})

const saveForm = useForm({
    log_viewer_enabled: props.record?.env_options?.log_viewer_enabled ?? true,
    log_viewer_datetime_format: props.record?.env_options?.log_viewer_datetime_format ?? 'd-m-Y H:i:s',
})

function validateForm() {
    saveForm.clearErrors()
    let valid = true

    if (!saveForm.log_viewer_datetime_format || saveForm.log_viewer_datetime_format.trim() === '') {
        saveForm.setError('log_viewer_datetime_format', 'Log viewer datetime format is required.')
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
        },
        onError: (errors) => {
            saveForm.clearErrors()
            saveForm.setError(errors)
            saveForm.processing = false
        },
    })

}

onMounted(async () => {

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
