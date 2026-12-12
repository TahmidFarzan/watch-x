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
    googleSeoOptionInputs,
    getGoogleSeoOptionInputLabel,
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
    google_search_console_header: getOptionValue(
        googleSeoOptionInputs.GOOGLE_SEARCH_CONSOLE_HEADER,
        '',
    ) ?? '',
    google_analytic_header: getOptionValue(
        googleSeoOptionInputs.GOOGLE_ANALYTIC_HEADER,
        '',
    ) ?? '',
    google_tag_manager_header: getOptionValue(
        googleSeoOptionInputs.GOOGLE_TAG_MANAGER_HEADER,
        '',
    ) ?? '',
    google_tag_manager_body: getOptionValue(
        googleSeoOptionInputs.GOOGLE_TAG_MANAGER_BODY,
        '',
    ) ?? '',
})

const submit = () => {
    form.post(route('back-office.settings.google-seo.save'), {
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
                    text: 'Edit Google SEO Setting',
                    active: true,
                },
            ],
        }),
    )
})
</script>

<template>

    <Head title="Edit Google SEO Setting" />

    <div class="dynamic-page back-office-settings-google-seo-edit-page">
        <div class="border border-1 rounded-2 p-2">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <Link :href="route('back-office.settings.index')" class="btn btn-outline-secondary">
                    <FontAwesomeIcon icon="arrow-left" class="me-2" /> Back
                </Link>
            </div>

            <form @submit.prevent="submit">
                <div class="card mb-3">
                    <div class="card-header fw-semibold">Google SEO</div>

                    <div class="card-body">
                        <div class="mb-3">
                            <label for="google_search_console_header" class="form-label">
                                {{ getGoogleSeoOptionInputLabel(googleSeoOptionInputs.GOOGLE_SEARCH_CONSOLE_HEADER) }}
                            </label>
                            <textarea id="google_search_console_header" v-model="form.google_search_console_header"
                                rows="4" class="form-control font-monospace"
                                :class="{ 'is-invalid': form.errors.google_search_console_header }"></textarea>
                            <div v-if="form.errors.google_search_console_header" class="invalid-feedback">
                                {{ form.errors.google_search_console_header }}
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="google_analytic_header" class="form-label">
                                {{ getGoogleSeoOptionInputLabel(googleSeoOptionInputs.GOOGLE_ANALYTIC_HEADER) }}
                            </label>
                            <textarea id="google_analytic_header" v-model="form.google_analytic_header" rows="4"
                                class="form-control font-monospace"
                                :class="{ 'is-invalid': form.errors.google_analytic_header }"></textarea>
                            <div v-if="form.errors.google_analytic_header" class="invalid-feedback">
                                {{ form.errors.google_analytic_header }}
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="google_tag_manager_header" class="form-label">
                                {{ getGoogleSeoOptionInputLabel(googleSeoOptionInputs.GOOGLE_TAG_MANAGER_HEADER) }}
                            </label>
                            <textarea id="google_tag_manager_header" v-model="form.google_tag_manager_header" rows="4"
                                class="form-control font-monospace"
                                :class="{ 'is-invalid': form.errors.google_tag_manager_header }"></textarea>
                            <div v-if="form.errors.google_tag_manager_header" class="invalid-feedback">
                                {{ form.errors.google_tag_manager_header }}
                            </div>
                        </div>

                        <div class="mb-0">
                            <label for="google_tag_manager_body" class="form-label">
                                {{ getGoogleSeoOptionInputLabel(googleSeoOptionInputs.GOOGLE_TAG_MANAGER_BODY) }}
                            </label>
                            <textarea id="google_tag_manager_body" v-model="form.google_tag_manager_body" rows="4"
                                class="form-control font-monospace"
                                :class="{ 'is-invalid': form.errors.google_tag_manager_body }"></textarea>
                            <div v-if="form.errors.google_tag_manager_body" class="invalid-feedback">
                                {{ form.errors.google_tag_manager_body }}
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
