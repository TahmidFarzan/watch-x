<template>

    <Head title="Setting" />
    <div class="dynamic-page">
        <BCard :header="`${titleFormat(props.record?.name)} edit`" header-tag="header">
            <BForm @submit.prevent="handleSave" enctype="multipart/form-data" name="saveForm">
                <BRow class="g-3">
                    <BCol md="12" hidden>
                        <BFormInput v-model="saveForm.setting" type="text" hidden />
                    </BCol>

                    <BCol md="12">
                        <BRow class="g-3">

                            <BCol md="6">
                                <BFormGroup label="App Name">
                                    <BFormInput v-model="saveForm.app_name"
                                        :state="saveForm.errors.app_name ? false : null" placeholder="Enter app Name" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.app_name">
                                        {{ saveForm.errors.app_name }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="App env">
                                    <VSelectInfinityLoadingApi :form="saveForm" :apiUrl="route('search.app-environments')"
                                        :multiple="false" fieldName="app_env" :selectedItem="saveForm.app_env"
                                        :error="saveForm.errors.app_env"
                                        selectedLabelKey="name" selectedValueKey="id" apiLabelKey="name"
                                        apiValueKey="id" placeholder="Select"  v-if="pageReady" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.app_env">
                                        {{ saveForm.errors.app_env }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BRow>
                                    <BCol md="3">
                                        <label class="col-form-label">App debug</label>
                                    </BCol>
                                    <BCol md="9">
                                        <BFormCheckbox v-model="saveForm.app_debug" switch size="lg" />
                                    </BCol>
                                </BRow>
                            </BCol>

                            <BCol md="12">
                                <BFormGroup label="App URL">
                                    <BFormInput v-model="saveForm.app_url" type="url" placeholder="https://example.com"
                                        :state="saveForm.errors.app_url ? false : null" />
                                    <BFormInvalidFeedback v-if="saveForm.app_url">
                                        {{ saveForm.errors.app_url }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="App local">
                                    <VSelectInfinityLoadingLocalData :form="saveForm" :dataList="appLanguageOptions"
                                        :multiple="false" fieldName="app_locale" :selectedItem="saveForm.app_locale"
                                        :error="saveForm.errors.app_locale"
                                        selectedLabelKey="text" selectedValueKey="value" dataListLabelKey="text"
                                        dataListValueKey="value" placeholder="Select"  v-if="pageReady" />
                                    <div v-if="saveForm.errors.app_locale" class="invalid-feedback d-block">
                                        {{ saveForm.errors.app_locale }}
                                    </div>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="App fallback locale">
                                    <VSelectInfinityLoadingLocalData :form="saveForm" :dataList="appLanguageOptions"
                                        :multiple="false" fieldName="app_fallback_locale" :selectedItem="saveForm.app_fallback_locale"
                                        :error="saveForm.errors.app_fallback_locale"
                                        selectedLabelKey="text" selectedValueKey="value" dataListLabelKey="text"
                                        dataListValueKey="value" placeholder="Select"  v-if="pageReady" />
                                    <div v-if="saveForm.errors.app_fallback_locale" class="invalid-feedback d-block">
                                        {{ saveForm.errors.app_fallback_locale }}
                                    </div>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="App faker locale">
                                    <VSelectInfinityLoadingLocalData :form="saveForm" :dataList="appLanguageLocaleOptions"
                                        :multiple="false" fieldName="app_faker_locale" :selectedItem="saveForm.app_faker_locale"
                                        :error="saveForm.errors.app_faker_locale"
                                        selectedLabelKey="text" selectedValueKey="value" dataListLabelKey="text"
                                        dataListValueKey="value" placeholder="Select"  v-if="pageReady" />
                                    <div v-if="saveForm.errors.app_faker_locale" class="invalid-feedback d-block">
                                        {{ saveForm.errors.app_faker_locale }}
                                    </div>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="App content local">
                                    <VSelectInfinityLoadingLocalData :form="saveForm" :dataList="appLanguageOptions"
                                        :multiple="false" fieldName="app_content_locale" :selectedItem="saveForm.app_content_locale"
                                        :error="saveForm.errors.app_content_locale"
                                        selectedLabelKey="text" selectedValueKey="value" dataListLabelKey="text"
                                        dataListValueKey="value" placeholder="Select"  v-if="pageReady" />
                                    <div v-if="saveForm.errors.app_content_locale" class="invalid-feedback d-block">
                                        {{ saveForm.errors.app_content_locale }}
                                    </div>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="App Logo">
                                    <BFormFile v-model="saveForm.logo" accept="image/*"
                                        :state="saveForm.errors.logo ? false : null" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.logo">
                                        {{ saveForm.errors.logo }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup label="App Favicon">
                                    <BFormFile v-model="saveForm.favicon" accept="image/*"
                                        :state="saveForm.errors.favicon ? false : null" />
                                    <BFormInvalidFeedback v-if="saveForm.errors.favicon">
                                        {{ saveForm.errors.favicon }}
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
import VSelectInfinityLoadingApi from '@/components/common/v-select/VSelectInfinityLoadingApi.vue'
import VSelectInfinityLoadingLocalData from '@/components/common/v-select/VSelectInfinityLoadingLocalData.vue'

import { onMounted, nextTick, inject } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'

import localeCodes from 'locale-codes'
import languages from 'iso-language-codes'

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
    app_env: props.record?.env_options?.app_env ?? "local",
    app_debug: props.record?.env_options?.app_debug ?? false,
    app_name: props.record?.env_options?.app_name ?? null,
    app_url: props.record?.env_options?.app_url ?? null,
    app_locale: props.record?.env_options?.app_locale ?? "en",
    app_fallback_locale: props.record?.env_options?.app_fallback_locale ?? "en",
    app_faker_locale: props.record?.env_options?.app_faker_locale ?? "en_US",

    app_content_locale: props.record?.env_options?.app_content_locale ?? "en",
    logo: null,
    favicon: null,
})

const appLanguageOptions = languages.map(l => ({
    text: l.name,
    value: l.iso639_1,
}));

const appLanguageLocaleOptions = localeCodes.all
    .filter(l => l.location && l.location.trim() !== '')
    .map(l => ({
        text: `${l.name} (${l.location})`,
        value: l.tag.replace('-', '_'),
    }));

function validateForm() {
    saveForm.clearErrors()
    let valid = true

    if (!saveForm.app_env || saveForm.app_env.trim() === '') {
        saveForm.setError('app_env', 'App env is required.')
        valid = false
    }

    if (!saveForm.app_name || saveForm.app_name.trim() === '') {
        saveForm.setError('app_name', 'App name is required.')
        valid = false
    }

    if (!saveForm.app_url || saveForm.app_url.trim() === '') {
        saveForm.setError('app_url', 'App url is required.')
        valid = false
    }

    if (!saveForm.app_locale || saveForm.app_locale.trim() === '') {
        saveForm.setError('app_locale', 'App locale is required.')
        valid = false
    }

    if (!saveForm.app_fallback_locale || saveForm.app_fallback_locale.trim() === '') {
        saveForm.setError('app_fallback_locale', 'App fallback locale is required.')
        valid = false
    }

    if (!saveForm.app_faker_locale || saveForm.app_faker_locale.trim() === '') {
        saveForm.setError('app_faker_locale', 'App fallback locale is required.')
        valid = false
    }

    if (!saveForm.app_content_locale || saveForm.app_content_locale.trim() === '') {
        saveForm.setError('app_content_locale', 'App content locale is required.')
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
