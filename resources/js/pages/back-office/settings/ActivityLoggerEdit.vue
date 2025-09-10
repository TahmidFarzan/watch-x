<template>

    <Head title="Setting" />
    <div class="dynamic-page">
        <BCard :header="`${titleFormat(props.record?.name)} edit`" header-tag="header">
            <BForm @submit.prevent="handleSave" name="saveForm">
                <BRow class="g-3">
                    <BCol md="12">
                        <BRow class="g-3">
                            <BCol md="6">
                                <BFormGroup label="Activity logger enabled">
                                    <BFormCheckbox v-model="saveForm.activity_logger_enabled"
                                        value="true" unchecked-value="false" switch>
                                        Yes
                                    </BFormCheckbox>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Activity logger delete records older than days">
                                    <BFormInput type="number" min="1"
                                        v-model="saveForm.activity_logger_delete_records_older_than_days"
                                        :state="saveForm.errors.activity_logger_delete_records_older_than_days ? false : null"
                                        placeholder="Enter session lifetime" />
                                    <BFormInvalidFeedback
                                        v-if="saveForm.errors.activity_logger_delete_records_older_than_days">
                                        {{
                                            saveForm.errors.activity_logger_delete_records_older_than_days
                                        }}
                                    </BFormInvalidFeedback>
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

import { onMounted, nextTick, inject } from 'vue'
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
    activity_logger_enabled: props.record?.env_options?.activity_logger_enabled ?? true,
    activity_logger_delete_records_older_than_days: props.record?.env_options?.activity_logger_delete_records_older_than_days ?? 365,
})

function validateForm() {
    saveForm.clearErrors()
    let valid = true

    if (!saveForm.activity_logger_delete_records_older_than_days || saveForm.activity_logger_delete_records_older_than_days.trim() === '') {
        saveForm.setError('activity_logger_delete_records_older_than_days', 'Activity logger delete records older than days is required.')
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
        onFinish: () =>{
            saveForm.processing = false
        }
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
