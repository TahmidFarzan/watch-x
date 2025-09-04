<template>

    <Head title="Setting" />
    <div class="dynamic-page">
        <BCard>
            <BTabs>
                <BTab v-for="record in records" :key="record?.id" :title="record?.name" :active="record?.id === 'App'"
                    :lazy="record?.id != 'App'">
                    <BCardText class="p-2">
                        <div v-if="Object.keys(record?.env_options).length">
                            <BRow class="g-3">
                                <BCol v-for="([key, value], index) in Object.entries(record?.env_options)" :key="index"
                                    cols="12" md="6">
                                    <div
                                        class="d-flex align-items-center justify-content-between border rounded bg-light p-3">
                                        <strong>{{ titleFormat(key) }} : </strong>

                                        <div class="text-end ms-2">
                                            <span
                                                v-if="(value === null) || (!value && value.length === 0) || (value === 'null')">
                                                <em class="text-muted">Not added </em>
                                            </span>

                                            <BImg v-else-if="['app_logo', 'app_favicon'].includes(key)" :src="value"
                                                fluid alt="Image" width="35" height="35" class="rounded border" />

                                            <span v-else-if="value === true || value === 'true'"
                                                class="badge bg-success">
                                                Yes
                                            </span>

                                            <span v-else-if="value === false || value === 'false'"
                                                class="badge bg-danger">
                                                No
                                            </span>

                                            <span v-else-if="isSensitiveKey(key)" class="text-muted">
                                                ***
                                            </span>

                                            <span
                                                v-else-if="record?.id === 'App' && (key === 'app_locale' || key === 'app_fallback_locale' || key === 'app_content_locale')"
                                                class="text-muted">
                                                {{ getLanguageByCode(value)?.name || "Unknown" }}
                                            </span>

                                            <span v-else-if="record?.id === 'App' && key === 'app_facker_locale'"
                                                class="text-muted">
                                                {{ getLanguageByLocale(value)?.name || "Unknown" }}
                                                ({{ getLanguageByLocale(value)?.location || "Unknown" }})
                                            </span>

                                            <span v-else-if="record?.id === 'Session' && key === 'session_driver'"
                                                class="text-muted">
                                                {{ titleFormat(value) || "Unknown" }}
                                            </span>

                                            <span v-else-if="record?.id === 'DateTime' && key === 'date_format'"
                                                class="text-muted">
                                                {{ formatDate(null, value) || "Unknown" }}
                                            </span>

                                            <span v-else-if="record?.id === 'DateTime' && key === 'time_format'"
                                                class="text-muted">
                                                {{ formatTime(null, value) || "Unknown" }}
                                            </span>

                                            <span
                                                v-else-if="record?.id === 'Media' && key === 'media_library_media_disk'"
                                                class="text-muted">
                                                {{ titleFormat(value) || "Unknown" }}
                                            </span>

                                            <span
                                                v-else-if="record?.id === 'LogViewer' && key === 'log_viewer_datetime_format'"
                                                class="text-muted">
                                                {{ formatDate(null, value) || "Unknown" }}
                                            </span>

                                            <span v-else>
                                                {{ value }}
                                            </span>
                                        </div>
                                    </div>
                                </BCol>
                                <BCol md="12">
                                    <div class="d-flex justify-content-center">
                                        <BLink :href="route('back-office.settings.edit', { slug: record?.slug })"
                                            class="btn btn-primary d-flex justify-content-center">
                                            <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                                        </BLink>
                                    </div>
                                </BCol>
                            </BRow>

                            <div v-if="record?.id === 'Media'" class="mt-3">
                                <BLink :href="route('back-office.settings.media.storage-link-generate')"
                                    class="btn btn-primary">
                                    <FontAwesomeIcon icon="star" class="me-2" /> Storage link generate
                                </BLink>
                            </div>

                            <div v-if="record?.id === 'Queue'" class="mt-3">
                                <BLink :href="route('back-office.settings.queue.start')" class="btn btn-primary m-1">
                                    <FontAwesomeIcon icon="play" class="me-2" /> Start
                                </BLink>

                                <BLink :href="route('back-office.settings.queue.restart')" class="btn btn-primary m-1">
                                    <FontAwesomeIcon icon="rotate-left" class="me-2" /> Restart
                                </BLink>

                                <BLink :href="route('back-office.settings.queue.clear')" class="btn btn-primary m-1">
                                    <FontAwesomeIcon icon="broom" class="me-2" /> Clear
                                </BLink>

                                <BLink :href="route('back-office.settings.queue.flush')" class="btn btn-primary m-1">
                                    <FontAwesomeIcon icon="bolt" class="me-2" /> Flush
                                </BLink>

                                <BLink :href="route('back-office.settings.queue.monitor.stale')"
                                    class="btn btn-primary m-1">
                                    <FontAwesomeIcon icon="star" class="me-2" /> Stale
                                </BLink>

                                <BLink :href="route('back-office.settings.queue.monitor.purge')"
                                    class="btn btn-primary m-1">
                                    <FontAwesomeIcon icon="broom" class="me-2" /> Purge
                                </BLink>
                            </div>
                        </div>
                        <div v-else>
                            <p>No {{ record?.name.toLowerCase() }} settings found.</p>
                        </div>
                    </BCardText>
                </BTab>

                <BTab title="Robots Txt">
                    <BCardText>
                        <p>{{ robotsTxt || "Not added yet" }}</p>
                        <BLink :href="route('back-office.settings.robots-txt.edit')" class="btn btn-primary">
                            <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                        </BLink>
                    </BCardText>
                </BTab>

                <BTab title="Ads Txt">
                    <BCardText>
                        <p>{{ adsTxt || "Not added yet" }}</p>
                        <BLink :href="route('back-office.settings.ads-txt.edit')" class="btn btn-primary">
                            <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                        </BLink>
                    </BCardText>
                </BTab>
            </BTabs>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'


import { onMounted, nextTick, inject } from 'vue'
import { Head } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary  } from '@fortawesome/fontawesome-svg-core'
import { faPen, faStar, faPlay, faBroom, faBolt, faRotateLeft } from '@fortawesome/free-solid-svg-icons'

import localeCodes from 'locale-codes'
import { by639_1 } from 'iso-language-codes';


import { formatDate, formatTime } from '@/Composables/useDateTime'
import { titleFormat, replaceAllOccurrences } from '@/Composables/useUtil'

FontAwesomeLibrary.add(faPen, faStar, faPlay, faBroom, faBolt, faRotateLeft)

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const props = defineProps({
    robotsTxt: String,
    adsTxt: String,

    records: {
        type: Array,
        default: () => []
    },
})

const isSensitiveKey = (key) => {
    const sensitiveKeys = [
        'mail_password',
        'aws_access_key_id',
        'aws_secret_access_key'
    ]
    return sensitiveKeys.includes(key)
}

function getLanguageByCode(code) {
    if (!code) return null;
    const normalizedCode = code
    return by639_1[normalizedCode] || null;
}

function getLanguageByLocale(locale) {
    locale = replaceAllOccurrences(locale, '_', '-')
    const localeInfo = localeCodes.getByTag(locale);
    return localeInfo;
}

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Settings', active: true }
            ],
        })
    )

    pageReady.value = true
})
</script>
