<template>

    <Head title="Setting" />
    <div class="dynamic-page">
        <BCard :header="`${titleFormat(props.record?.name)} edit`" header-tag="header">

            <BForm @submit.prevent="handleSave" name="saveForm">
                <BRow class="g-3">

                    <BCol md="12">
                        <BRow class="g-3">
                            <BCol md="6">
                                <BFormGroup label="Session driver">
                                    <VSelect v-model="saveForm.session_driver" :options="sessionDriverOptions"
                                        :reduce="opt => opt.value" @search="q => loadSessionDriver(q)"
                                        :state="saveForm.errors.session_driver ? false : null"
                                        :loading="sessionDriverLoading"
                                        :class="{ 'is-invalid': saveForm.errors.session_driver }" label="label"
                                        placeholder="Select session driver" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.session_driver">
                                        {{ saveForm.errors.session_driver }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Session lifetime">
                                    <BFormInput type="number" min="60" v-model="saveForm.session_lifetime"
                                        :state="saveForm.errors.session_lifetime ? false : null"
                                        placeholder="Enter session lifetime" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.session_lifetime">
                                        {{ saveForm.errors.session_lifetime }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Session encrypt">
                                    <BFormCheckbox v-model="saveForm.session_encrypt" value="true"
                                        unchecked-value="false" switch>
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
import Layout from '@/Pages/Layouts/AuthLayout.vue'

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'

import VSelect from 'vue-select'

import { titleFormat } from '@/Composables/useUtil'
import { fetchSessionDrivers } from '@/Composables/useSystemApi'

import 'vue-select/dist/vue-select.css'

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")
const sessionDriverOptions = ref([])
const sessionDriverLoading = ref(false)

const props = defineProps({
    record: {
        type: Object,
        default: () => ({})
    },
})

async function loadSessionDrivers(search = '') {
    sessionDriverLoading.value = true
    sessionDriverOptions.value = await fetchSessionDrivers({
        labelKey: 'name',
        valueKey: 'id',
        search,
    })
    sessionDriverLoading.value = false
}

const saveForm = useForm({
    session_driver: props.record?.env_options?.session_driver ?? "database",
    session_lifetimesession_lifetime: props.record?.env_options?.session_lifetime ?? 120,
    session_encrypt: props.record?.env_options?.session_encrypt ?? false,
})

function validateForm() {
    saveForm.clearErrors()
    let valid = true

    if (!saveForm.session_driver || saveForm.session_driver.trim() === '') {
        saveForm.setError('session_driver', 'Session driver is required.')
        valid = false
    }

    if (!saveForm.session_encrypt || saveForm.session_encrypt.trim() === '') {
        saveForm.setError('session_encrypt', 'Session encrypt is required.')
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
        loadSessionDrivers()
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
