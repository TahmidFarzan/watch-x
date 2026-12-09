<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'

import { computed, onMounted, nextTick } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faArrowLeft, faFloppyDisk, faRotateLeft } from '@fortawesome/free-solid-svg-icons'

import { useSetting } from '@/composables/useSetting'

FontAwesomeLibrary.add(faArrowLeft, faFloppyDisk, faRotateLeft)

defineOptions({ layout: Layout })

const { setting } = defineProps({
    setting: {
        type: Object,
        required: true,
    },
})

const {
    themeNames,
    themeOptions,
    getThemeNameLabel,
    getThemeOptionLabel,
    getOptionValue,
    isTruthyValue,
} = useSetting()

const optionGroups = computed(() => (Array.isArray(setting?.options) ? setting.options : []))

const getBooleanValue = (groupName, optionName, fallback) => {
    const value = getOptionValue(optionGroups.value, groupName, optionName, fallback)

    return value === null || value === undefined ? fallback : isTruthyValue(value)
}

const form = useForm({
    show_topbar_menu: getBooleanValue(themeNames.MENU, themeOptions.SHOW_TOPBAR_MENU, true),
    show_footer_menu: getBooleanValue(themeNames.MENU, themeOptions.SHOW_FOOTER_MENU, true),

    fb_social_link: getOptionValue(optionGroups.value, themeNames.SOCIAL_LINK, themeOptions.FB_SOCIAL_LINK, '') ?? '',
    youtube_social_link: getOptionValue(optionGroups.value, themeNames.SOCIAL_LINK, themeOptions.YOUTUBE_SOCIAL_LINK, '') ?? '',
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
                { text: 'Settings', href: route('back-office.settings.index') },
                { text: 'Edit Theme Setting', active: true },
            ],
        })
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
                        {{ getThemeNameLabel(themeNames.MENU) }}
                    </div>

                    <div class="card-body">
                        <div class="form-check mb-2">
                            <input id="show_topbar_menu" v-model="form.show_topbar_menu" type="checkbox"
                                class="form-check-input" />
                            <label for="show_topbar_menu" class="form-check-label">
                                {{ getThemeOptionLabel(themeOptions.SHOW_TOPBAR_MENU) }}
                            </label>
                        </div>

                        <p v-if="form.errors.show_topbar_menu" class="text-danger small mb-2">
                            {{ form.errors.show_topbar_menu }}
                        </p>

                        <div class="form-check">
                            <input id="show_footer_menu" v-model="form.show_footer_menu" type="checkbox"
                                class="form-check-input" />
                            <label for="show_footer_menu" class="form-check-label">
                                {{ getThemeOptionLabel(themeOptions.SHOW_FOOTER_MENU) }}
                            </label>
                        </div>

                        <p v-if="form.errors.show_footer_menu" class="text-danger small mb-0 mt-2">
                            {{ form.errors.show_footer_menu }}
                        </p>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header fw-semibold">
                        {{ getThemeNameLabel(themeNames.SOCIAL_LINK) }}
                    </div>

                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="fb_social_link" class="form-label">
                                    {{ getThemeOptionLabel(themeOptions.FB_SOCIAL_LINK) }}
                                </label>
                                <input id="fb_social_link" v-model="form.fb_social_link" type="url"
                                    class="form-control" :class="{ 'is-invalid': form.errors.fb_social_link }" />
                                <div v-if="form.errors.fb_social_link" class="invalid-feedback">
                                    {{ form.errors.fb_social_link }}
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="youtube_social_link" class="form-label">
                                    {{ getThemeOptionLabel(themeOptions.YOUTUBE_SOCIAL_LINK) }}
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
