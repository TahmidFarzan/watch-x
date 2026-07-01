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
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="row g-4 align-items-start">
                            <div class="col-md-4 text-center">
                                <div v-if="upload?.feature_image_url" class="upload-thumb-small"
                                    @click="openLightboxAt(0)">
                                    <MediaBlurImage :src="upload.feature_image_url" :alt="upload?.name" />
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="d-flex flex-column h-100">
                                    <UploadBadge :upload="upload" :showBadge="true" />

                                    <h3 class="mb-1">{{ upload?.name }}</h3>

                                    <p v-if="upload?.brief" class="text-muted mb-1">
                                        {{ upload.brief }}
                                    </p>

                                    <p v-if="upload?.released_date" class="text-muted mb-2">
                                        <b>Released:</b>
                                        {{ formatDate(upload.released_date) }}
                                    </p>

                                    <UploadMetaView :upload="upload" :showUploadTag="true" />

                                    <p v-if="upload?.show_hit_count" class="text-muted mb-t">
                                        <b>Views:</b>
                                        {{ upload?.hit_count }}
                                    </p>

                                    <div v-if="showSocialShare"
                                        class="share-box mt-3 d-flex align-items-center flex-wrap gap-2">
                                        <span class="fw-semibold me-2">Share:</span>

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

            <div class="col-md-12">
                <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION" :position="adPositions.BETWEEN" />
            </div>

            <div v-if="upload?.description" class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5>Description</h5>
                        <div class="upload-description" v-html="upload.description"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION" :position="adPositions.BETWEEN" />
            </div>

            <div v-if="upload?.upload_download_links?.length" class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Download Links</h5>

                        <div class="d-flex flex-wrap gap-2">
                            <a v-for="(link, i) in upload.upload_download_links" :key="link.id"
                                :variant="buttonVariants[i % buttonVariants.length]" :href="link.url"
                                class="btn btn-primary btn-sm">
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
    max-width: 260px;
    margin: 0 auto;
    cursor: zoom-in;
}

.dynamic-page.upload-page .upload-thumb-small .image-blur-wrapper {
    aspect-ratio: 2 / 3;
}

.dynamic-page.upload-page .upload-description img {
    display: block;
    max-width: 320px;
    width: 100%;
    height: auto;
    margin: 12px auto;
    object-fit: contain;
    border-radius: 8px;
    background: #f4f4f4;
}

.dynamic-page.upload-page .share-box .share-btn {
    text-transform: capitalize;
    transition: all 0.2s ease;
}

.dynamic-page.upload-page .share-box .share-btn:hover {
    transform: translateY(-2px);
}

.dynamic-page.upload-page .share-btn .fa-facebook-f {
    color: #1877f2;
}

.dynamic-page.upload-page .share-btn .fa-twitter {
    color: #1da1f2;
}

.dynamic-page.upload-page .share-btn .fa-whatsapp {
    color: #25d366;
}

.dynamic-page.upload-page .share-btn .fa-telegram {
    color: #0088cc;
}

.dynamic-page.upload-page .share-btn .fa-linkedin-in {
    color: #0a66c2;
}

.dynamic-page.upload-page .share-btn .fa-reddit-alien {
    color: #ff4500;
}

.dynamic-page.upload-page .share-btn .fa-envelope {
    color: #6c757d;
}

</style>
