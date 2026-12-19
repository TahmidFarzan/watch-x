<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'

import { ref, computed, onMounted, nextTick } from 'vue'
import { Head } from '@inertiajs/vue3'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import {
    faPen,
    faPenToSquare,
    faStar,
    faPlay,
    faBroom,
    faBolt,
    faRotateLeft,
    faCheck,
    faXmark,
} from '@fortawesome/free-solid-svg-icons'
import { faGoogle } from '@fortawesome/free-brands-svg-icons'

import {
    themeGroup,
    googleSeoOptionInputs,
    googleADOptionInputs,
    useTheme,
} from '@/composables/useSetting'

FontAwesomeLibrary.add(
    faPen,
    faPenToSquare,
    faStar,
    faPlay,
    faBroom,
    faBolt,
    faRotateLeft,
    faCheck,
    faXmark,
    faGoogle
)

defineOptions({ layout: Layout })

const { themeSetting, googleSEOSetting, googleADSetting } = defineProps({
    themeSetting: {
        type: Object,
        default: null,
    },
    googleSEOSetting: {
        type: Object,
        default: null,
    },
    googleADSetting: {
        type: Object,
        default: null,
    },
})

const {
    getThemeGroupLabel,
    getThemeOptionInputLabel,
    getGoogleSeoOptionInputLabel,
    getGoogleADOptionInputLabel,
    isTruthyValue,
    formatThemeValue,
} = useTheme()

const activeTab = ref('queue')

const optionGroups = computed(() => {
    return themeSetting?.options && typeof themeSetting.options === 'object' && !Array.isArray(themeSetting.options)
        ? themeSetting.options
        : {}
})

const googleSEOOptions = computed(() => {
    return googleSEOSetting?.options && typeof googleSEOSetting.options === 'object' && !Array.isArray(googleSEOSetting.options)
        ? googleSEOSetting.options
        : {}
})

const googleADOptions = computed(() => {
    return googleADSetting?.options && typeof googleADSetting.options === 'object' && !Array.isArray(googleADSetting.options)
        ? googleADSetting.options
        : {}
})

const themeSections = computed(() => {
    const groupKeys = Object.keys(optionGroups.value).length
        ? Object.keys(optionGroups.value)
        : [themeGroup.TOPBAR_FOOTER_MENU, themeGroup.SOCIAL_LINK]

    return groupKeys.map((groupKey) => {
        const options = optionGroups.value?.[groupKey] ?? {}

        return {
            key: groupKey,
            title: getThemeGroupLabel(groupKey),
            options: Object.keys(options).map((optionKey) => ({
                key: optionKey,
                label: getThemeOptionInputLabel(optionKey),
                value: options[optionKey],
            })),
        }
    }).filter((section) => section.options.length)
})

const googleSEOSections = computed(() => {
    const keys = Object.keys(googleSEOOptions.value).length
        ? Object.keys(googleSEOOptions.value)
        : Object.values(googleSeoOptionInputs)

    return [{
        key: 'google-seo',
        title: 'Google SEO',
        options: keys.map((optionKey) => ({
            key: optionKey,
            label: getGoogleSeoOptionInputLabel(optionKey),
            value: googleSEOOptions.value?.[optionKey] ?? null,
        })),
    }]
})

const googleADSections = computed(() => {
    const keys = Object.keys(googleADOptions.value).length
        ? Object.keys(googleADOptions.value)
        : Object.values(googleADOptionInputs)

    return [{
        key: 'google-ad',
        title: 'Google Ad',
        options: keys.map((optionKey) => ({
            key: optionKey,
            label: getGoogleADOptionInputLabel(optionKey),
            value: googleADOptions.value?.[optionKey] ?? null,
        })),
    }]
})

const isBooleanValue = (value) => typeof value === 'boolean'

const displayValue = (option) => {
    const value = option?.value

    if (isBooleanValue(value)) {
        return isTruthyValue(value) ? 'Yes' : 'No'
    }

    if (value === null || value === undefined || value === '') {
        return 'Not set'
    }

    if (typeof value === 'object') {
        return formatThemeValue(value)
    }

    return String(value)
}

const isUrlValue = (option) => {
    if (typeof option?.value !== 'string' || !option.value) {
        return false
    }

    try {
        const url = new URL(option.value)
        return ['http:', 'https:'].includes(url.protocol)
    } catch {
        return false
    }
}

onMounted(async () => {
    await nextTick()

    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Settings', active: true },
            ],
        })
    )
})
</script>

<template>

    <Head title="Setting" />

    <div class="dynamic-page back-office-settings-index-page">
        <div class="border border-1 rounded-2 p-2">
            <ul class="nav nav-tabs nav-fill mb-3" role="tablist">
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link" :class="{ active: activeTab === 'queue' }"
                        @click="activeTab = 'queue'">Queue</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link" :class="{ active: activeTab === 'schedule' }"
                        @click="activeTab = 'schedule'">Schedule</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link" :class="{ active: activeTab === 'sitemaps' }"
                        @click="activeTab = 'sitemaps'">Sitemaps</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link" :class="{ active: activeTab === 'feeds' }"
                        @click="activeTab = 'feeds'">Feeds</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link" :class="{ active: activeTab === 'ads-txt' }"
                        @click="activeTab = 'ads-txt'">Ads.txt</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link" :class="{ active: activeTab === 'robots-txt' }"
                        @click="activeTab = 'robots-txt'">Robots.txt</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link" :class="{ active: activeTab === 'theme' }"
                        @click="activeTab = 'theme'">
                        <FontAwesomeIcon icon="pen-to-square" class="me-2" /> Theme
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link" :class="{ active: activeTab === 'google-seo' }"
                        @click="activeTab = 'google-seo'">
                        <FontAwesomeIcon :icon="faGoogle" class="me-2" /> Google SEO
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link" :class="{ active: activeTab === 'google-ad' }"
                        @click="activeTab = 'google-ad'">
                        <FontAwesomeIcon :icon="faGoogle" class="me-2" /> Google Ad
                    </button>
                </li>
            </ul>

            <div class="tab-content">
                <div v-show="activeTab === 'theme'" class="tab-pane fade show active">
                    <div v-if="themeSections.length" class="row g-3">
                        <div v-for="section in themeSections" :key="section.key" class="col-lg-6">
                            <div class="card h-100">
                                <div class="card-header fw-semibold">
                                    {{ section.title }}
                                </div>

                                <ul class="list-group list-group-flush">
                                    <li v-for="option in section.options" :key="option.key"
                                        class="list-group-item d-flex flex-wrap justify-content-between align-items-start gap-2">
                                        <span class="text-muted">{{ option.label }}</span>

                                        <span v-if="isBooleanValue(option.value)"
                                            class="badge"
                                            :class="isTruthyValue(option.value) ? 'text-bg-success' : 'text-bg-secondary'">
                                            {{ displayValue(option) }}
                                        </span>

                                        <a v-else-if="isUrlValue(option)" :href="option.value" target="_blank"
                                            rel="noopener noreferrer" class="text-break text-end">
                                            {{ option.value }}
                                        </a>

                                        <span v-else class="text-break text-end fw-semibold"
                                            :class="{ 'fw-normal fst-italic text-muted': !option.value }">
                                            {{ displayValue(option) }}
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div v-else class="border border-1 rounded-2 p-4 text-center text-muted">
                        No theme settings available.
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                        <a :href="route('back-office.settings.theme.edit')" class="btn btn-primary">
                            <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                        </a>
                    </div>
                </div>

                <div v-show="activeTab === 'google-seo'" class="tab-pane fade show active">

                    <div v-if="googleSEOSections.length" class="row g-3">
                        <div v-for="section in googleSEOSections" :key="section.key" class="col-lg-6">
                            <div class="card h-100">
                                <div class="card-header fw-semibold">
                                    {{ section.title }}
                                </div>

                                <ul class="list-group list-group-flush">
                                    <li v-for="option in section.options" :key="option.key"
                                        class="list-group-item d-flex flex-wrap justify-content-between align-items-start gap-2">
                                        <span class="text-muted">{{ option.label }}</span>

                                        <span v-if="isBooleanValue(option.value)"
                                            class="badge"
                                            :class="isTruthyValue(option.value) ? 'text-bg-success' : 'text-bg-secondary'">
                                            {{ displayValue(option) }}
                                        </span>

                                        <span v-else class="text-break text-end fw-semibold"
                                            :class="{ 'fw-normal fst-italic text-muted': !option.value }">
                                            {{ displayValue(option) }}
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div v-else class="border border-1 rounded-2 p-4 text-center text-muted">
                        No Google SEO settings available.
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                        <a :href="route('back-office.settings.google-seo.edit')" class="btn btn-primary">
                            <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                        </a>
                    </div>
                </div>

                <div v-show="activeTab === 'google-ad'" class="tab-pane fade show active">

                    <div v-if="googleADSections.length" class="row g-3">
                        <div v-for="section in googleADSections" :key="section.key" class="col-lg-6">
                            <div class="card h-100">
                                <div class="card-header fw-semibold">
                                    {{ section.title }}
                                </div>

                                <ul class="list-group list-group-flush">
                                    <li v-for="option in section.options" :key="option.key"
                                        class="list-group-item d-flex flex-wrap justify-content-between align-items-start gap-2">
                                        <span class="text-muted">{{ option.label }}</span>

                                        <span v-if="isBooleanValue(option.value)"
                                            class="badge"
                                            :class="isTruthyValue(option.value) ? 'text-bg-success' : 'text-bg-secondary'">
                                            {{ displayValue(option) }}
                                        </span>

                                        <span v-else class="text-break text-end fw-semibold"
                                            :class="{ 'fw-normal fst-italic text-muted': !option.value }">
                                            {{ displayValue(option) }}
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div v-else class="border border-1 rounded-2 p-4 text-center text-muted">
                        No Google Ad settings available.
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                        <a :href="route('back-office.settings.google-ad.edit')" class="btn btn-primary">
                            <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                        </a>
                    </div>
                </div>

                <div v-show="activeTab === 'queue'" class="tab-pane fade show active">
                    <p class="card-text p-2">
                        <a :href="route('back-office.settings.queue.start')" class="btn btn-primary m-1">
                            <FontAwesomeIcon icon="play" class="me-2" /> Start
                        </a>

                        <a :href="route('back-office.settings.queue.restart')" class="btn btn-primary m-1">
                            <FontAwesomeIcon icon="rotate-left" class="me-2" /> Restart
                        </a>

                        <a :href="route('back-office.settings.queue.clear')" class="btn btn-primary m-1">
                            <FontAwesomeIcon icon="broom" class="me-2" /> Clear
                        </a>

                        <a :href="route('back-office.settings.queue.flush')" class="btn btn-primary m-1">
                            <FontAwesomeIcon icon="bolt" class="me-2" /> Flush
                        </a>

                        <a :href="route('back-office.settings.queue.monitor.stale')" class="btn btn-primary m-1">
                            <FontAwesomeIcon icon="star" class="me-2" /> Stale
                        </a>

                        <a :href="route('back-office.settings.queue.monitor.purge')" class="btn btn-primary m-1">
                            <FontAwesomeIcon icon="broom" class="me-2" /> Purge
                        </a>
                    </p>
                </div>

                <div v-show="activeTab === 'schedule'" class="tab-pane fade show active">
                    <p class="card-text p-2">
                        <a :href="route('back-office.settings.schedule.start')" class="btn btn-primary m-2">
                            <FontAwesomeIcon icon="check" class="me-2" /> Start
                        </a>

                        <a :href="route('back-office.settings.schedule.stop')" class="btn btn-warning m-2">
                            <FontAwesomeIcon icon="xmark" class="me-2" /> Stop
                        </a>
                    </p>
                </div>

                <div v-show="activeTab === 'sitemaps'" class="tab-pane fade show active">
                    <div class="card-text p-2">
                        <ul class="list-group">
                            <li class="list-group-item">
                                <b>All Sitemaps:</b>
                                <div>
                                    <a :href="route('sitemaps.index')" target="_blank">
                                        {{ route('sitemaps.index') }}
                                    </a>
                                </div>
                            </li>

                            <li class="list-group-item">
                                <b>Upload Categories Sitemap:</b>
                                <div>
                                    <a :href="route('sitemaps.upload-categories')" target="_blank">
                                        {{ route('sitemaps.upload-categories') }}
                                    </a>
                                </div>
                            </li>

                            <li class="list-group-item">
                                <b>Upload Tags Sitemap:</b>
                                <div>
                                    <a :href="route('sitemaps.upload-tags')" target="_blank">
                                        {{ route('sitemaps.upload-tags') }}
                                    </a>
                                </div>
                            </li>

                            <li class="list-group-item">
                                <b>All Uploads Sitemap:</b>
                                <div>
                                    <a :href="route('sitemaps.uploads')" target="_blank">
                                        {{ route('sitemaps.uploads') }}
                                    </a>
                                </div>
                            </li>

                            <li class="list-group-item">
                                <b>Latest Uploads Sitemap:</b>
                                <div>
                                    <a :href="route('sitemaps.latest-uploads')" target="_blank">
                                        {{ route('sitemaps.latest-uploads') }}
                                    </a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                <div v-show="activeTab === 'feeds'" class="tab-pane fade show active">
                    <div class="card-text p-2">
                        <ul class="list-group">
                            <li class="list-group-item">
                                <b>All Uploads Feeds (RSS):</b>
                                <div>
                                    <a :href="route('feeds.uploads', 'rss')" target="_blank">
                                        {{ route('feeds.uploads', 'rss') }}
                                    </a>
                                </div>
                            </li>

                            <li class="list-group-item">
                                <b>All Uploads Feeds (Atom):</b>
                                <div>
                                    <a :href="route('feeds.uploads', 'atom')" target="_blank">
                                        {{ route('feeds.uploads', 'atom') }}
                                    </a>
                                </div>
                            </li>

                            <li class="list-group-item">
                                <b>Latest Uploads Feeds (RSS):</b>
                                <div>
                                    <a :href="route('feeds.latest-uploads', 'rss')" target="_blank">
                                        {{ route('feeds.latest-uploads', 'rss') }}
                                    </a>
                                </div>
                            </li>

                            <li class="list-group-item">
                                <b>Latest Uploads Feeds (Atom):</b>
                                <div>
                                    <a :href="route('feeds.latest-uploads', 'atom')" target="_blank">
                                        {{ route('feeds.latest-uploads', 'atom') }}
                                    </a>
                                </div>
                            </li>

                            <li class="list-group-item">
                                <b>Upload Category Feeds: (siteUrl: SiteUrl, feedType: [atom, rss], slug:
                                    CategorySlug)</b>
                                <div>
                                    <code>{siteUrl}/feeds/{feedType}/upload-categories/{slug}/uploads</code>
                                </div>
                            </li>

                            <li class="list-group-item">
                                <b>Upload Tag Feeds: (siteUrl: SiteUrl, feedType: [atom, rss], slug: TagSlug)</b>
                                <div>
                                    <code>{siteUrl}/feeds/{feedType}/upload-tags/{slug}/uploads</code>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                <div v-show="activeTab === 'ads-txt'" class="tab-pane fade show active">
                    <p class="card-text p-2">
                        <a :href="route('back-office.settings.ads-txt.edit')" class="btn btn-primary m-1">
                            <FontAwesomeIcon icon="pen" class="me-2" /> Edit Ads.txt
                        </a>
                    </p>
                </div>

                <div v-show="activeTab === 'robots-txt'" class="tab-pane fade show active">
                    <p class="card-text p-2">
                        <a :href="route('back-office.settings.robots-txt.edit')" class="btn btn-primary m-1">
                            <FontAwesomeIcon icon="pen" class="me-2" /> Edit Robots.txt
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
