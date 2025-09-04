<template>

    <Head title="Setting" />
    <div class="dynamic-page">
        <BCard :header="`${titleFormat(props.record?.name)} edit`" header-tag="header">
            <BForm @submit.prevent="handleSave" name="saveForm">
                <BRow class="g-3">

                    <BCol md="12">
                        <BRow class="g-3">
                            <BCol md="6">
                                <BFormGroup label="Mail mailer">
                                    <VSelect v-model="saveForm.mail_mailer" :options="mailMailerOptions"
                                        :reduce="opt => opt.value" @search="q => loadMailMailers(q)"
                                        :state="saveForm.errors.mail_mailer ? false : null"
                                        :loading="mailMailerLoading"
                                        :class="{ 'is-invalid': saveForm.errors.mail_mailer }" label="label"
                                        placeholder="Select mail mailer" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.mail_mailer">
                                        {{ saveForm.errors.mail_mailer }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Mail host">
                                    <BFormInput type="text" v-model="saveForm.mail_host"
                                        :state="saveForm.errors.mail_host ? false : null"
                                        placeholder="Enter mail host" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.mail_host">
                                        {{ saveForm.errors.mail_host }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Mail port">
                                    <BFormInput type="text" v-model="saveForm.mail_port"
                                        :state="saveForm.errors.mail_port ? false : null"
                                        placeholder="Enter mail port" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.mail_port">
                                        {{ saveForm.errors.mail_port }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Mail username">
                                    <BFormInput type="text" v-model="saveForm.mail_username"
                                        :state="saveForm.errors.mail_username ? false : null"
                                        placeholder="Enter mail username" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.mail_username">
                                        {{ saveForm.errors.mail_username }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Mail password">
                                    <BFormInput type="password" v-model="saveForm.mail_password"
                                        :state="saveForm.errors.mail_password ? false : null"
                                        placeholder="Enter mail password" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.mail_password">
                                        {{ saveForm.errors.mail_password }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Mail encryption">
                                    <VSelect v-model="saveForm.mail_encryption"
                                        :options="mailEncryptionOptions" :reduce="opt => opt.value"
                                        @search="q => loadMailEncryptions(q)"
                                        :state="saveForm.errors.mail_encryption ? false : null"
                                        :loading="mailEncryptionLoading"
                                        :class="{ 'is-invalid': saveForm.errors.mail_encryption }"
                                        label="label" placeholder="Select mail encryption" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.mail_encryption">
                                        {{ saveForm.errors.mail_encryption }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="Mail form address">
                                    <BFormInput v-model="saveForm.mail_form_address"
                                        :state="saveForm.errors.mail_form_address ? false : null"
                                        placeholder="Enter mail form address" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.mail_form_address">
                                        {{ saveForm.errors.mail_form_address }}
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

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'

import VSelect from 'vue-select'

import { titleFormat } from '@/Composables/useUtil'
import {
    fetchMailMailers, fetchMailEncryptions
} from '@/Composables/useSystemApi'

import 'vue-select/dist/vue-select.css'

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const mailMailerOptions = ref([])
const mailMailerLoading = ref(false)

const mailEncryptionOptions = ref([])
const mailEncryptionLoading = ref(false)

const props = defineProps({
    record: {
        type: Object,
        default: () => ({})
    },
})

async function loadMailMailers(search = '') {
    mailMailerLoading.value = true
    mailMailerOptions.value = await fetchMailMailers({
        labelKey: 'name',
        valueKey: 'id',
        search,
    })
    mailMailerLoading.value = false
}

async function loadMailEncryptions(search = '') {
    mailEncryptionLoading.value = true
    mailEncryptionOptions.value = await fetchMailEncryptions({
        labelKey: 'name',
        valueKey: 'id',
        search,
    })
    mailEncryptionLoading.value = false
}

const saveForm = useForm({
    mail_mailer: props.record?.env_options?.mail_mailer ?? "smtp",
    mail_host: props.record?.env_options?.mail_host ?? null,
    mail_port: props.record?.env_options?.mail_port ?? null,
    mail_username: props.record?.env_options?.mail_username ?? null,
    mail_password: props.record?.env_options?.mail_password ?? null,
    mail_encryption: props.record?.env_options?.mail_encryption ?? null,
    mail_form_address: props.record?.env_options?.mail_form_address ?? null,
})

function validateForm() {
    saveForm.clearErrors()
    let valid = true

    if (!saveForm.mail_mailer || saveForm.mail_mailer.trim() === '') {
        saveForm.setError('mail_mailer', 'Mail mailer is required.')
        valid = false
    }

    if (!saveForm.mail_host || saveForm.mail_host.trim() === '') {
        saveForm.setError('mail_host', 'Mail host is required.')
        valid = false
    }

    if (!saveForm.mail_username || saveForm.mail_username.trim() === '') {
        saveForm.setError('mail_username', 'Mail username is required.')
        valid = false
    }

    if (!saveForm.mail_encryption || saveForm.mail_encryption.trim() === '') {
        saveForm.setError('mail_encryption', 'Mail encryption is required.')
        valid = false
    }

    if (!saveForm.mail_form_address || saveForm.mail_form_address.trim() === '') {
        saveForm.setError('mail_form_address', 'Mail form address is required.')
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
        loadMailMailers(),
        loadMailEncryptions()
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
