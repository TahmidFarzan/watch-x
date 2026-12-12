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
    themeGroup,
    themeOptionInputs,
    getThemeGroupLabel,
    getThemeOptionInputLabel,
    isTruthyValue,
} = useTheme()

const optionGroups = computed(() => {
    return setting?.options && typeof setting.options === 'object' && !Array.isArray(setting.options)
        ? setting.options
        : {}
})

const findGroup = (name) => {
    return optionGroups.value?.[name] ?? null
}

const getOptionValue = (groupName, optionName, fallback = null) => {
    const group = findGroup(groupName)

    return group?.[optionName] ?? fallback
}

const getBooleanOptionValue = (groupName, optionName, fallback) => {
    const group = findGroup(groupName)
    const value = group?.[optionName]

    return value === null || value === undefined
        ? fallback
        : isTruthyValue(value)
}

const form = useForm({
    show_topbar_menu: getBooleanOptionValue(
        themeGroup.TOPBAR_FOOTER_MENU,
        themeOptionInputs.SHOW_TOPBAR_MENU,
        true,
    ),
    show_footer_menu: getBooleanOptionValue(
        themeGroup.TOPBAR_FOOTER_MENU,
        themeOptionInputs.SHOW_FOOTER_MENU,
        true,
    ),

    fb_social_link: getOptionValue(
        themeGroup.SOCIAL_LINK,
        themeOptionInputs.FB_SOCIAL_LINK,
        '',
    ) ?? '',
    youtube_social_link: getOptionValue(
        themeGroup.SOCIAL_LINK,
        themeOptionInputs.YOUTUBE_SOCIAL_LINK,
        '',
    ) ?? '',

    google_ad_enable: getBooleanOptionValue(
        themeGroup.GOOGLE_AD,
        themeOptionInputs.GOOGLE_AD_ENABLE,
        false,
    ),
    google_adsence_client_id: getOptionValue(
        themeGroup.GOOGLE_AD,
        themeOptionInputs.GOOGLE_ADSENCE_CLIENT_ID,
        '',
    ) ?? '',
})

const submit = () => {
    form.post(route('back-office.settings.theme.save'), {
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
                    text: 'Edit Theme Setting',
                    active: true,
                },
            ],
        }),
    )
})
</script>

<template>

    <Head title="Edit Theme Setting" />

    <div class="dynamic-page back-office-settings-theme-edit-page">
        <div class="border border-1 rounded-2 p-2">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <Link :href="route('back-office.settings.index')" class="btn btn-outline-secondary">
                    <FontAwesomeIcon icon="arrow-left" class="me-2" /> Back
                </Link>
            </div>

            <form @submit.prevent="submit">
                <div class="card mb-3">
                    <div class="card-header fw-semibold">
                        {{ getThemeGroupLabel(themeGroup.TOPBAR_FOOTER_MENU) }}
                    </div>

                    <div class="card-body">
                        <div class="form-check mb-2">
                            <input id="show_topbar_menu" v-model="form.show_topbar_menu" type="checkbox"
                                class="form-check-input" />
                            <label for="show_topbar_menu" class="form-check-label">
                                {{ getThemeOptionInputLabel(themeOptionInputs.SHOW_TOPBAR_MENU) }}
                            </label>
                        </div>

                        <p v-if="form.errors.show_topbar_menu" class="text-danger small mb-2">
                            {{ form.errors.show_topbar_menu }}
                        </p>

                        <div class="form-check">
                            <input id="show_footer_menu" v-model="form.show_footer_menu" type="checkbox"
                                class="form-check-input" />
                            <label for="show_footer_menu" class="form-check-label">
                                {{ getThemeOptionInputLabel(themeOptionInputs.SHOW_FOOTER_MENU) }}
                            </label>
                        </div>

                        <p v-if="form.errors.show_footer_menu" class="text-danger small mb-0 mt-2">
                            {{ form.errors.show_footer_menu }}
                        </p>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header fw-semibold">
                        {{ getThemeGroupLabel(themeGroup.SOCIAL_LINK) }}
                    </div>

                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="fb_social_link" class="form-label">
                                    {{ getThemeOptionInputLabel(themeOptionInputs.FB_SOCIAL_LINK) }}
                                </label>
                                <input id="fb_social_link" v-model="form.fb_social_link" type="url"
                                    class="form-control" :class="{ 'is-invalid': form.errors.fb_social_link }" />
                                <div v-if="form.errors.fb_social_link" class="invalid-feedback">
                                    {{ form.errors.fb_social_link }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="youtube_social_link" class="form-label">
                                    {{ getThemeOptionInputLabel(themeOptionInputs.YOUTUBE_SOCIAL_LINK) }}
                                </label>
                                <input id="youtube_social_link" v-model="form.youtube_social_link" type="url"
                                    class="form-control" :class="{ 'is-invalid': form.errors.youtube_social_link }" />
                                <div v-if="form.errors.youtube_social_link" class="invalid-feedback">
                                    {{ form.errors.youtube_social_link }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header fw-semibold">
                        {{ getThemeGroupLabel(themeGroup.GOOGLE_AD) }}
                    </div>

                    <div class="card-body">
                        <div class="form-check mb-3">
                            <input id="google_ad_enable" v-model="form.google_ad_enable" type="checkbox"
                                class="form-check-input" />
                            <label for="google_ad_enable" class="form-check-label">
                                {{ getThemeOptionInputLabel(themeOptionInputs.GOOGLE_AD_ENABLE) }}
                            </label>
                        </div>

                        <p v-if="form.errors.google_ad_enable" class="text-danger small mb-3">
                            {{ form.errors.google_ad_enable }}
                        </p>

                        <div class="mb-0">
                            <label for="google_adsence_client_id" class="form-label">
                                {{ getThemeOptionInputLabel(themeOptionInputs.GOOGLE_ADSENCE_CLIENT_ID) }}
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
