<script setup>
import Layout from '@/pages/layouts/PublicLayout.vue'
import UploadMetaView from '@/components/page/upload/MetaView.vue'
import UploadBadge from '@/components/page/upload/Badge.vue'
import MediaBlurImage from '@/components/common/media/BlurImage.vue'
import GoogleAdsence from '@/components/common/util/GoogleAdsence.vue'

import VueEasyLightbox from 'vue-easy-lightbox'
import { Head } from '@inertiajs/vue3'
import { ref, computed, onMounted, nextTick, inject } from 'vue'
import { formatDate } from '@/composables/useDateTime'
import { adTypes, adPositions } from '@/composables/useGoogleAdsence'
import { ShareNetwork } from 'vue3-social-sharing'

import { library } from '@fortawesome/fontawesome-svg-core'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import {
    faFacebookF,
    faTwitter,
    faWhatsapp,
    faTelegram,
    faLinkedinIn,
    faRedditAlien
} from '@fortawesome/free-brands-svg-icons'
import { faEnvelope } from '@fortawesome/free-solid-svg-icons'

library.add(
    faFacebookF,
    faTwitter,
    faWhatsapp,
    faTelegram,
    faLinkedinIn,
    faRedditAlien,
    faEnvelope
)

defineOptions({ layout: Layout })

const { upload } = defineProps({
    upload: Object
})

const showGoogleAd = inject('showGoogleAd', computed(() => false))
const publicThemeReady = inject('publicThemeReady', computed(() => true))

const lightboxVisible = ref(false)
const lightboxIndex = ref(0)
const buttonVariants = ['primary', 'success', 'info', 'secondary']

const shareNetworks = [
    'facebook',
    'twitter',
    'whatsapp',
    'telegram',
    'linkedin',
    'reddit',
    'email'
]

const shareIcons = {
    facebook: ['fab', 'facebook-f'],
    twitter: ['fab', 'twitter'],
    whatsapp: ['fab', 'whatsapp'],
    telegram: ['fab', 'telegram'],
    linkedin: ['fab', 'linkedin-in'],
    reddit: ['fab', 'reddit-alien'],
    email: ['fas', 'envelope']
}

const showSocialShare = import.meta.env.VITE_UPLOAD_SHOW_SOCIAL_SHARE === 'true'
const pageAdSlotVisible = computed(() => !publicThemeReady.value || showGoogleAd.value)

const allLightboxImages = computed(() => {
    const images = []

    if (upload?.feature_image_url) {
        images.push(upload.feature_image_url)
    }

    if (upload?.description) {
        const div = document.createElement('div')
        div.innerHTML = upload.description

        div.querySelectorAll('img').forEach(img => {
            if (img.src) {
                images.push(img.src)
            }
        })
    }

    return images
})

function openLightboxAt(index) {
    lightboxIndex.value = index
    lightboxVisible.value = true
}

onMounted(async () => {
    await nextTick()

    const container = document.querySelector('.upload-description')

    if (!container) {
        return
    }

    const imgs = container.querySelectorAll('img')

    imgs.forEach((img, i) => {
        img.style.cursor = 'zoom-in'

        img.addEventListener('click', () => {
            openLightboxAt(upload?.feature_image_url ? i + 1 : i)
        })
    })
})

</script>

<template>

    <Head>
        <title>{{ upload?.name }}</title>
        <meta name="description" :content="upload?.seo_brief" />
        <link rel="canonical" :href="upload?.public_url" />
    </Head>

    <div class="dynamic-page upload-page">
        <div class="row g-3">
            <div class="col-md-12">
                <div class="card upload-detail-hero">
                    <div class="card-body">
                        <div class="row g-4 align-items-start">
                            <div class="col-md-4 text-center">
                                <div v-if="upload?.feature_image_url" class="upload-thumb-small"
                                    @click="openLightboxAt(0)">
                                    <MediaBlurImage :src="upload.feature_image_url" :alt="upload?.name"
                                        loading="eager" fetchPriority="high" width="320" height="480" />
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="d-flex flex-column h-100">
                                    <UploadBadge :upload="upload" :showBadge="true" />

                                    <h1 class="upload-title">{{ upload?.name }}</h1>

                                    <p v-if="upload?.brief" class="upload-brief">
                                        {{ upload.brief }}
                                    </p>

                                    <p v-if="upload?.released_date" class="text-muted mb-2 release-date">
                                        <b>Released:</b>
                                        {{ formatDate(upload.released_date) }}
                                    </p>

                                    <UploadMetaView :upload="upload" :showUploadTag="true" />

                                    <p v-if="upload?.show_hit_count" class="text-muted mb-0 mt-2">
                                        <b>Views:</b>
                                        {{ upload?.hit_count }}
                                    </p>

                                    <div v-if="showSocialShare"
                                        class="share-box mt-3 d-flex align-items-center flex-wrap gap-2">
                                        <span class="fw-semibold me-2">Share</span>

                                        <ShareNetwork v-for="network in shareNetworks" :key="network" :network="network"
                                            :url="upload?.public_url" :title="upload?.name"
                                            :description="upload?.seo_brief || upload?.brief"
                                            :media="upload?.social_thumbnail_url || upload?.feature_image_url">
                                            <button
                                                class="btn btn-outline-primary btn-sm share-btn d-flex align-items-center gap-2"
                                                type="button">
                                                <FontAwesomeIcon :icon="shareIcons[network]" />
                                            </button>
                                        </ShareNetwork>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="pageAdSlotVisible" class="col-md-12 page-ad-slot"
                :class="{ 'is-pending': !publicThemeReady }">
                <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION" :position="adPositions.BETWEEN" />
            </div>

            <div v-if="upload?.description" class="col-md-12">
                <div class="card content-panel">
                    <div class="card-body">
                        <h2 class="panel-title">Description</h2>
                        <div class="upload-description" v-html="upload.description"></div>
                    </div>
                </div>
            </div>

            <div v-if="showGoogleAd" class="col-md-12 page-ad-slot">
                <GoogleAdsence :type="adTypes.SECTION" :position="adPositions.BETWEEN" />
            </div>

            <div v-if="upload?.upload_download_links?.length" class="col-md-12">
                <div class="card content-panel">
                    <div class="card-body">
                        <h2 class="panel-title">Download links</h2>

                        <div class="d-flex flex-wrap gap-2">
                            <a v-for="(link, i) in upload.upload_download_links" :key="link.id"
                                :variant="buttonVariants[i % buttonVariants.length]" :href="link.url"
                                class="btn btn-primary download-btn">
                                Download {{ i + 1 }}
                                <span v-if="link.upload_download_resolution">
                                    ({{ link.upload_download_resolution.name }})
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <vue-easy-lightbox :visible="lightboxVisible" :imgs="allLightboxImages" :index="lightboxIndex"
        @hide="lightboxVisible = false" />
</template>

<style scoped>
.dynamic-page.upload-page .upload-thumb-small {
    width: 100%;
    max-width: 260px;
    aspect-ratio: 2 / 3;
    margin: 0 auto;
    cursor: zoom-in;
    background: var(--cinema-poster-bg);
    border-radius: 8px;
}

.upload-detail-hero {
    overflow: hidden;
    color: var(--cinema-text);
    border: 1px solid var(--cinema-border);
    border-radius: var(--cinema-radius);
    background: var(--cinema-hero-detail-bg);
    box-shadow: var(--cinema-shadow-panel);
    min-height: 430px;
}

.upload-detail-hero .card-body {
    min-height: 428px;
}

.upload-page .page-ad-slot {
    min-height: 156px;
    display: flow-root;
}

.upload-page .page-ad-slot.is-pending {
    visibility: hidden;
}

.content-panel {
    color: var(--cinema-text);
    background: var(--cinema-surface);
    border: 1px solid var(--cinema-border);
    border-radius: var(--cinema-radius);
    box-shadow: var(--cinema-shadow-card);
}

.dynamic-page.upload-page .upload-thumb-small .image-blur-wrapper {
    aspect-ratio: 2 / 3;
    width: 100%;
    height: 100%;
    overflow: hidden;
    border-radius: 8px;
    box-shadow: 0 24px 60px var(--cinema-shadow-strong);
}

.dynamic-page.upload-page .upload-thumb-small :deep(img),
.dynamic-page.upload-page .upload-thumb-small :deep(.real) {
    object-fit: cover;
}

.upload-title {
    color: var(--cinema-text-strong);
    font-size: clamp(1.8rem, 4vw, 3.4rem);
    font-weight: 850;
    line-height: 1.08;
    margin: 0.75rem 0;
    min-height: calc(1.8rem * 1.08 * 2);
}

.upload-brief {
    color: var(--cinema-text-soft);
    font-size: 1.02rem;
    line-height: 1.7;
    margin-bottom: 1rem;
    min-height: calc(1.02rem * 1.7 * 2);
}

.release-date {
    min-height: 26px;
    line-height: 1.6;
}

.dynamic-page.upload-page :deep(.upload-badge-list) {
    min-height: 32px;
}

.dynamic-page.upload-page :deep(.upload-meta) {
    min-height: 28px;
}

.release-date b,
.upload-page b {
    color: var(--cinema-text-soft);
}

.panel-title {
    color: var(--cinema-text-strong);
    font-size: 1.25rem;
    font-weight: 800;
    margin-bottom: 1rem;
}

.dynamic-page.upload-page .upload-description img {
    display: block;
    max-width: 320px;
    width: 100%;
    height: auto;
    margin: 12px auto;
    object-fit: contain;
    border-radius: 8px;
    background: var(--cinema-poster-bg);
    border: 1px solid var(--cinema-border);
}

.dynamic-page.upload-page .upload-description img:not([width]):not([height]) {
    aspect-ratio: 2 / 3;
}

.dynamic-page.upload-page .upload-description iframe,
.dynamic-page.upload-page .upload-description video,
.dynamic-page.upload-page .upload-description embed,
.dynamic-page.upload-page .upload-description object {
    display: block;
    width: 100%;
    max-width: 100%;
    min-height: 240px;
    aspect-ratio: 16 / 9;
    margin: 12px auto;
    border: 1px solid var(--cinema-border);
    border-radius: 8px;
    background: var(--cinema-surface-faint);
}

.dynamic-page.upload-page .upload-description table {
    display: block;
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
}

.dynamic-page.upload-page .upload-description {
    color: var(--cinema-text-soft);
    line-height: 1.8;
}

.dynamic-page.upload-page .upload-description :deep(a) {
    color: var(--cinema-sky);
}

.download-btn {
    min-height: 42px;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    border-radius: 8px;
    font-weight: 750;
}

.dynamic-page.upload-page .share-box .share-btn {
    min-width: 34px;
    min-height: 31px;
    text-transform: capitalize;
    transition: all 0.2s ease;
}

@media (max-width: 767.98px) {
    .upload-detail-hero,
    .upload-detail-hero .card-body {
        min-height: 0;
    }
}

.dynamic-page.upload-page .share-box .share-btn:hover {
    transform: translateY(-2px);
}

.dynamic-page.upload-page .share-btn .fa-facebook-f {
    color: var(--cinema-social-facebook);
}

.dynamic-page.upload-page .share-btn .fa-twitter {
    color: var(--cinema-social-twitter);
}

.dynamic-page.upload-page .share-btn .fa-whatsapp {
    color: var(--cinema-social-whatsapp);
}

.dynamic-page.upload-page .share-btn .fa-telegram {
    color: var(--cinema-social-telegram);
}

.dynamic-page.upload-page .share-btn .fa-linkedin-in {
    color: var(--cinema-social-linkedin);
}

.dynamic-page.upload-page .share-btn .fa-reddit-alien {
    color: var(--cinema-social-reddit);
}

.dynamic-page.upload-page .share-btn .fa-envelope {
    color: var(--cinema-social-email);
}

</style>
