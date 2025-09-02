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
                                    <VSelect v-model="saveForm.time_zone" :options="dateTimeTimeZoneOptions"
                                        label="text" placeholder="Select time zone"
                                        :state="saveForm.errors.time_zone ? false : null"
                                        :class="{ 'is-invalid': saveForm.errors.time_zone }"
                                        :reduce="opt => opt.value" />
                                    <div v-if="saveForm.errors.time_zone" class="invalid-feedback d-block">
                                        {{ saveForm.errors.time_zone }}
                                    </div>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Date format">
                                    <VSelect v-model="saveForm.date_format" :options="dateTimeDateFormatOptions"
                                        :reduce="opt => opt.value" @search="q => loadDateTimeDateFormats(q)"
                                        :state="saveForm.errors.mail_encryption ? false : null"
                                        :loading="dateTimeDateFormatLoading"
                                        :class="{ 'is-invalid': saveForm.errors.mail_encryption }" label="label"
                                        placeholder="Select mail encryption" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.mail_encryption">
                                        {{ saveForm.errors.mail_encryption }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Time format">
                                    <VSelect v-model="saveForm.time_format" :options="dateTimeTimeFormatOptions"
                                        :reduce="opt => opt.value" @search="q => loadDateTimeTimeFormats(q)"
                                        label="label" :state="saveForm.errors.time_format ? false : null"
                                        :class="{ 'is-invalid': saveForm.errors.time_format }"
                                        placeholder="Select date format" />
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
import Layout from '@/Pages/Layouts/AuthLayout.vue'

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'

import VSelect from 'vue-select'
import moment from 'moment-timezone';

import { titleFormat } from '@/Composables/useUtil'

import {
    fetchDateTimeDateFormats, fetchDateTimeTimeFormats
} from '@/Composables/useSystemApi'

import 'vue-select/dist/vue-select.css'

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const dateTimeDateFormatOptions = ref([])
const dateTimeDateFormatLoading = ref(false)

const dateTimeTimeFormatOptions = ref([])
const dateTimeTimeFormatLoading = ref(false)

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

async function loadDateTimeDateFormats(search = '') {
    dateTimeDateFormatLoading.value = true
    dateTimeDateFormatOptions.value = await fetchDateTimeDateFormats({
        labelKey: 'name',
        valueKey: 'id',
        search,
    })
    dateTimeDateFormatLoading.value = false
}

async function loadDateTimeTimeFormats(search = '') {
    dateTimeTimeFormatLoading.value = true
    dateTimeTimeFormatOptions.value = await fetchDateTimeTimeFormats({
        labelKey: 'name',
        valueKey: 'id',
        search,
    })
    dateTimeTimeFormatLoading.value = false
}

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
    await Promise.all([
        loadDateTimeDateFormats(),
        loadDateTimeTimeFormats()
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
