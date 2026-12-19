<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'

import { computed, nextTick, onMounted } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'

import {
    faArrowLeft,
    faFloppyDisk,
    faRotateLeft,
} from '@fortawesome/free-solid-svg-icons'

import { useTheme } from '@/composables/useSetting'

FontAwesomeLibrary.add(faArrowLeft, faFloppyDisk, faRotateLeft)

defineOptions({ layout: Layout })

const { setting } = defineProps({
    setting: {
        type: Object,
        required: true,
    },
})

const {
    googleADOptionInputs,
    getGoogleADOptionInputLabel,
    isTruthyValue,
} = useTheme()

const optionValues = computed(() => {
    const options = setting?.options

    if (!options || typeof options !== 'object' || Array.isArray(options)) {
        return {}
    }

    return options
})

const getOptionValue = (optionName, fallback = null) => {
    return optionValues.value?.[optionName] ?? fallback
}

const form = useForm({
    google_ad_enable: isTruthyValue(getOptionValue(googleADOptionInputs.GOOGLE_AD_ENABLE, false)),
    google_adsence_client_id: getOptionValue(googleADOptionInputs.GOOGLE_ADSENCE_CLIENT_ID, '') ?? '',
})

const submit = () => {
    form.post(route('back-office.settings.google-ad.save'), {
        preserveScroll: true,
    })
}

const resetForm = () => {
    form.reset()
    form.clearErrors()
}

onMounted(async () => {
    await nextTick()

    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                {
                    text: 'Settings',
                    href: route('back-office.settings.index'),
                },
                {
                    text: 'Edit Google Ad Setting',
                    active: true,
                },
            ],
        }),
    )
})
</script>

<template>

    <Head title="Edit Google Ad Setting" />

    <div class="dynamic-page back-office-settings-google-ad-edit-page">
        <div class="border border-1 rounded-2 p-2">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <Link :href="route('back-office.settings.index')" class="btn btn-outline-secondary">
                    <FontAwesomeIcon icon="arrow-left" class="me-2" /> Back
                </Link>
            </div>

            <form @submit.prevent="submit">
                <div class="card mb-3">
                    <div class="card-header fw-semibold">Google Ad</div>

                    <div class="card-body">
                        <div class="form-check mb-3">
                            <input id="google_ad_enable" v-model="form.google_ad_enable" type="checkbox"
                                class="form-check-input" />
                            <label for="google_ad_enable" class="form-check-label">
                                {{ getGoogleADOptionInputLabel(googleADOptionInputs.GOOGLE_AD_ENABLE) }}
                            </label>
                        </div>

                        <p v-if="form.errors.google_ad_enable" class="text-danger small mb-3">
                            {{ form.errors.google_ad_enable }}
                        </p>

                        <div class="mb-0">
                            <label for="google_adsence_client_id" class="form-label">
                                {{ getGoogleADOptionInputLabel(googleADOptionInputs.GOOGLE_ADSENCE_CLIENT_ID) }}
                            </label>
                            <input id="google_adsence_client_id" v-model="form.google_adsence_client_id" type="text"
                                class="form-control" :class="{ 'is-invalid': form.errors.google_adsence_client_id }" />
                            <div v-if="form.errors.google_adsence_client_id" class="invalid-feedback">
                                {{ form.errors.google_adsence_client_id }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary" :disabled="form.processing">
                        <FontAwesomeIcon icon="floppy-disk" class="me-2" />
                        {{ form.processing ? 'Saving...' : 'Save' }}
                    </button>

                    <button type="button" class="btn btn-outline-secondary" @click="resetForm">
                        <FontAwesomeIcon icon="rotate-left" class="me-2" /> Reset
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>