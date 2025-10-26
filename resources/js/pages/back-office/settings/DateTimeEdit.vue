<template>

    <Head title="Setting" />
    <div class="dynamic-page">
        <BCard :header="`${titleFormat(props.record?.name)} edit`" header-tag="header">
            <BForm @submit.prevent="handleSave" name="saveForm">
                <BRow class="g-3">
                    <BCol md="12">
                        <BRow class="g-3">
                            <BCol md="6">
                                <BFormGroup label="Time zone">
                                    <VSelectInfinityLoadingLocalData :form="saveForm" :dataList="dateTimeTimeZoneOptions"
                                        :multiple="false" fieldName="time_zone" :selectedItem="saveForm.time_zone"
                                        :error="saveForm.errors.time_zone"
                                        selectedLabelKey="text" selectedValueKey="value" dataListLabelKey="text"
                                        dataListValueKey="value" placeholder="Select"  v-if="pageReady" />

                                    <div v-if="saveForm.errors.time_zone" class="invalid-feedback d-block">
                                        {{ saveForm.errors.time_zone }}
                                    </div>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Date format">
                                    <VSelectInfinityLoadingApi :form="saveForm" :apiUrl="route('search.date-time-date-formats')"
                                        :multiple="false" fieldName="date_format" :selectedItem="saveForm.date_format"
                                        :error="saveForm.errors.date_format"
                                        selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name"
                                        apiValueKey="id" placeholder="Select"  v-if="pageReady" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.mail_encryption">
                                        {{ saveForm.errors.mail_encryption }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Time format">
                                    <VSelectInfinityLoadingApi :form="saveForm" :apiUrl="route('search.date-time-time-formats')"
                                        :multiple="false" fieldName="time_format" :selectedItem="saveForm.time_format"
                                        :error="saveForm.errors.time_format"
                                        selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name"
                                        apiValueKey="id" placeholder="Select"  v-if="pageReady" />
                                    <div v-if="saveForm.errors.time_format" class="invalid-feedback d-block">
                                        {{ saveForm.errors.time_format }}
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
import VSelectInfinityLoadingLocalData from '@/components/common/v-select/VSelectInfinityLoadingLocalData.vue'

import { onMounted, nextTick, inject } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'

import moment from 'moment-timezone';

import { titleFormat } from '@/composables/useUtil'

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const props = defineProps({
    record: {
        type: Object,
        default: () => ({})
    },
})

const dateTimeTimeZoneOptions = moment.tz.names().map(tz => ({
    text: tz,
    value: tz
}));

const saveForm = useForm({
    time_zone: props.record?.env_options?.time_zone ?? "UTC",
    date_format: props.record?.env_options?.date_format ?? "d-M-Y",
    time_format: props.record?.env_options?.time_format ?? "g:i:s a",
})

function validateForm() {
    saveForm.clearErrors()
    let valid = true

    if (!saveForm.time_zone || saveForm.time_zone.trim() === '') {
        saveForm.setError('time_zone', 'Time zone is required.')
        valid = false
    }

    if (!saveForm.date_format || saveForm.date_format.trim() === '') {
        saveForm.setError('date_format', 'Date format is required.')
        valid = false
    }

    if (!saveForm.time_format || saveForm.time_format.trim() === '') {
        saveForm.setError('time_format', 'Date format is required.')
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
