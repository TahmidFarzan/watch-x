<template>

    <Head title="Setting" />
    <div class="dynamic-page">
        <BCard :header="`${titleFormat(props.record?.name)} edit`" header-tag="header">
            <BForm @submit.prevent="handleSave" name="saveForm">
                <BRow class="g-3">
                    <BCol md="12">
                        <BRow class="g-3">
                            <BCol md="6">
                                <BFormGroup label="Queue fail limit">
                                    <BFormInput type="number" min="0" v-model="saveForm.queue_fail_limit"
                                        :state="saveForm.errors.queue_fail_limit ? false : null"
                                        placeholder="Enter queue fail limit" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.queue_fail_limit">
                                        {{ saveForm.errors.queue_fail_limit }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Queue connection monitor">
                                    <BFormCheckbox v-model="saveForm.queue_connection_monitor" value="true"
                                        unchecked-value="false" switch>
                                        Yes
                                    </BFormCheckbox>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Queue connection monitor per page">
                                    <BFormInput type="number" min="0"
                                        v-model="saveForm.queue_connection_monitor_per_page"
                                        :state="saveForm.errors.queue_connection_monitor_per_page ? false : null"
                                        placeholder="Enter queue connection monitor per page" />
                                    <BFormInvalidFeedback
                                        v-if="saveForm.errors.queue_connection_monitor_per_page">
                                        {{ saveForm.errors.queue_connection_monitor_per_page }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Queue connection monitor allow purge">
                                    <BFormCheckbox v-model="saveForm.queue_connection_monitor_allow_purge"
                                        value="true" unchecked-value="false" switch>
                                        Yes
                                    </BFormCheckbox>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Queue connection monitor refresh interval">
                                    <BFormInput type="number" min="0"
                                        v-model="saveForm.queue_connection_monitor_refresh_interval"
                                        :state="saveForm.errors.queue_connection_monitor_refresh_interval ? false : null"
                                        placeholder="Enter queue connection monitor refresh_interval" />
                                    <BFormInvalidFeedback
                                        v-if="saveForm.errors.queue_connection_monitor_refresh_interval">
                                        {{ saveForm.errors.queue_connection_monitor_refresh_interval }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Queue connection monitor metrics timeframe">
                                    <BFormInput type="number" min="0"
                                        v-model="saveForm.queue_connection_monitor_metrics_timeframe"
                                        :state="saveForm.errors.queue_connection_monitor_metrics_timeframe ? false : null"
                                        placeholder="Enter queue connection monitor refresh interval" />
                                    <BFormInvalidFeedback
                                        v-if="saveForm.errors.queue_connection_monitor_metrics_timeframe">
                                        {{ saveForm.errors.queue_connection_monitor_metrics_timeframe }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Queue connection monitor allow delete">
                                    <BFormCheckbox v-model="saveForm.queue_connection_monitor_allow_delete"
                                        value="true" unchecked-value="false" switch>
                                        Yes
                                    </BFormCheckbox>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Queue connection monitor allow retry">
                                    <BFormCheckbox v-model="saveForm.queue_connection_monitor_allow_retry"
                                        value="true" unchecked-value="false" switch>
                                        Yes
                                    </BFormCheckbox>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Queue connection monitor show custom data">
                                    <BFormCheckbox
                                        v-model="saveForm.queue_connection_monitor_show_custom_data"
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

import { onMounted, nextTick, inject } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'

import { titleFormat } from '@/Composables/useUtil'

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const props = defineProps({
    record: {
        type: Object,
        default: () => ({})
    },
})

const saveForm = useForm({
    queue_fail_limit: props.record?.env_options?.queue_fail_limit ?? 3,
    queue_connection_monitor: props.record?.env_options?.queue_connection_monitor ?? true,
    queue_connection_monitor_per_page: props.record?.env_options?.queue_connection_monitor_per_page ?? 10,
    queue_connection_monitor_allow_purge: props.record?.env_options?.queue_connection_monitor_allow_purge ?? true,
    queue_connection_monitor_refresh_interval: props.record?.env_options?.queue_connection_monitor_refresh_interval ?? 5,
    queue_connection_monitor_metrics_timeframe: props.record?.env_options?.queue_connection_monitor_metrics_timeframe ?? 14,
    queue_connection_monitor_allow_delete: props.record?.env_options?.queue_connection_monitor_allow_delete ?? true,
    queue_connection_monitor_allow_retry: props.record?.env_options?.queue_connection_monitor_allow_retry ?? true,
    queue_connection_monitor_show_custom_data: props.record?.env_options?.queue_connection_monitor_show_custom_data ?? true,
})

function validateForm() {
    saveForm.clearErrors()
    let valid = true

    if (!saveForm.queue_fail_limit || saveForm.queue_fail_limit.trim() === '') {
        saveForm.setError('queue_fail_limit', 'Queue fail limit is required.')
        valid = false
    }

    if (!saveForm.queue_connection_monitor || saveForm.queue_connection_monitor.trim() === '') {
        saveForm.setError('queue_connection_monitor', 'Queue connection monitor is required.')
        valid = false
    }

    if (!saveForm.queue_connection_monitor_per_page || saveForm.queue_connection_monitor_per_page.trim() === '') {
        saveForm.setError('queue_connection_monitor_per_page', 'Queue connection monitor per page is required.')
        valid = false
    }

    if (!saveForm.queue_connection_monitor_allow_purge || saveForm.queue_connection_monitor_allow_purge.trim() === '') {
        saveForm.setError('queue_connection_monitor_allow_purge', 'Queue connection monitor allow purge is required.')
        valid = false
    }

    if (!saveForm.queue_connection_monitor_refresh_interval || saveForm.queue_connection_monitor_refresh_interval.trim() === '') {
        saveForm.setError('queue_connection_monitor_refresh_interval', 'Queue connection monitor refresh interval is required.')
        valid = false
    }

    if (!saveForm.queue_connection_monitor_metrics_timeframe || saveForm.queue_connection_monitor_metrics_timeframe.trim() === '') {
        saveForm.setError('queue_connection_monitor_metrics_timeframe', 'Queue connection monitor metrics timeframe is required.')
        valid = false
    }

    if (!saveForm.queue_connection_monitor_allow_delete || saveForm.queue_connection_monitor_allow_delete.trim() === '') {
        saveForm.setError('queue_connection_monitor_allow_delete', 'Queue connection monitor allow delete is required.')
        valid = false
    }

    if (!saveForm.queue_connection_monitor_allow_retry || saveForm.queue_connection_monitor_allow_retry.trim() === '') {
        saveForm.setError('queue_connection_monitor_allow_retry', 'Queue connection monitor allow retry is required.')
        valid = false
    }

    if (!saveForm.queue_connection_monitor_show_custom_data || saveForm.queue_connection_monitor_show_custom_data.trim() === '') {
        saveForm.setError('queue_connection_monitor_show_custom_data', 'Queue connection monitor show custom data is required.')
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
