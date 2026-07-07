<script setup>
import Layout from '@/pages/layouts/PublicLayout.vue'
import GoogleAdsence from '@/components/common/util/GoogleAdsence.vue'

import ModelPagination from '@/components/common/model/Pagination.vue'
import UploadSingleItemCard from '@/components/page/upload/SingleItemCard.vue'
import { inject, computed, onMounted } from 'vue'
import { Head } from '@inertiajs/vue3'

import { adTypes, adPositions } from '@/composables/useGoogleAdsence'
import { smartCacheTTL, useSmartCache, smartCacheKey } from '@/composables/useSmartCache'

defineOptions({ layout: Layout })


const appLogoUrl = import.meta.env.VITE_APP_LOGO

const currentUrl = computed(() => window.location.href)

const metaTitle = computed(() => {
    return page?.seo_title ?? page?.title
})

const metaDescription = computed(() => {
    return page?.seo_brief ?? page?.brief ?? ''
})

const metaKeywords = computed(() => {
    if (Array.isArray(page?.seo_keywords)) {
        return page.seo_keywords.join(', ')
    }

    return page?.seo_keywords ?? ''
})

const showGoogleAd = inject('showGoogleAd', computed(() => false))
const publicThemeReady = inject('publicThemeReady', computed(() => true))
const { rememberProps } = useSmartCache()

const { uploads, page } = defineProps({
    uploads: Object,
    page: {
        type: Object,
        required: true,
    },
})

const paginationOnly = computed(() => {
    if (!uploads) return {}
    const { data, ...rest } = uploads
    return rest
})

const pageAdSlotVisible = computed(() => !publicThemeReady.value || showGoogleAd.value)
const uploadKey = (upload) => upload?.id ?? upload?.slug ?? upload?.public_url ?? upload?.name

onMounted(() => {
    const query = Object.fromEntries(new URLSearchParams(window.location.search).entries())

    rememberProps(
        {
            route: 'latest',
            query,
            page: uploads?.current_page ?? query.page ?? 1,
        },
        () => ({
            uploads,
            page,
        }),
        {
            key: smartCacheKey.LATEST_PAGE_PROP,
            ttl: smartCacheTTL.SEARCH_FAST_CHANGING,
        }
    )
})

</script>

<template>

    <Head>
        <title>{{ metaTitle }}</title>

        <meta name="title" :content="metaTitle" />
        <meta name="description" :content="metaDescription" />
        <meta name="keywords" :content="metaKeywords" />
        <link rel="canonical" :href="currentUrl" />

        <meta property="og:type" content="website" />
        <meta property="og:title" :content="metaTitle" />
        <meta property="og:description" :content="metaDescription" />
        <meta property="og:url" :href="currentUrl" />
        <meta property="og:image" :content="appLogoUrl" />

        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" :content="metaTitle" />
        <meta name="twitter:description" :content="metaDescription" />
        <meta name="twitter:image" :content="appLogoUrl" />

        <link rel="alternate" type="application/rss+xml" :title="`${metaTitle} RSS Feed`"
            :href="route('feeds.latest-uploads', { feedType: 'rss' })" />

        <link rel="alternate" type="application/atom+xml" :title="`${metaTitle} Atom Feed`"
            :href="route('feeds.latest-uploads', { feedType: 'atom' })" />
    </Head>

    <div class="dynamic-page latest-page listing-page">
        <section class="listing-hero">
            <p class="eyebrow">Latest feed</p>
            <h1>{{ page?.title || 'Latest uploads' }}</h1>
            <p v-if="page?.brief" class="hero-copy">{{ page.brief }}</p>
        </section>

        <div class="row g-3">
            <div class="col-md-12">
                <div class="card listing-card">
                    <div class="card-body">
                        <div class="row row-cols-1 row-cols-md-1 g-3">

                            <div v-if="pageAdSlotVisible" class="col page-ad-slot"
                                :class="{ 'is-pending': !publicThemeReady }">
                                <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION"
                                    :position="adPositions.TOP" />
                            </div>

                            <div class="col">
                                <div v-if="uploads?.data?.length"
                                    class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 mb-2 upload-grid">
                                    <div v-for="(upload, index) in uploads.data" :key="uploadKey(upload)" class="col">
                                        <UploadSingleItemCard :upload="upload" stableLayout
                                            :imageLoading="index < 3 ? 'eager' : 'lazy'"
                                            :imageFetchPriority="index < 3 ? 'high' : 'auto'" />
                                    </div>
                                </div>
                                <div v-else class="empty-state">
                                    <h2>No uploads found</h2>
                                    <p>New titles will appear here once they are published.</p>
                                </div>

                                <div class="pagination-reserve">
                                    <ModelPagination :pagination="paginationOnly" />
                                </div>
                            </div>

                            <div v-if="showGoogleAd" class="col page-ad-slot">
                                <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION"
                                    :position="adPositions.BOTTOM" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.listing-card {
    color: var(--cinema-text);
    background: var(--cinema-surface);
    border: 1px solid var(--cinema-border);
    border-radius: var(--cinema-radius);
    box-shadow: var(--cinema-shadow-card);
}

.latest-page .page-ad-slot {
    min-height: 156px;
    display: flow-root;
}

.latest-page .page-ad-slot.is-pending {
    visibility: hidden;
}

.latest-page .upload-grid>.col {
    display: flex;
}

.latest-page .upload-grid>.col>* {
    width: 100%;
}

.latest-page .pagination-reserve {
    min-height: 54px;
}

.listing-hero {
    margin-bottom: 1.25rem;
    padding: clamp(24px, 4vw, 42px);
    border: 1px solid var(--cinema-border);
    border-radius: 8px;
    background: var(--cinema-hero-listing-bg);
    min-height: 172px;
}

.eyebrow {
    margin-bottom: 0.55rem;
    color: var(--cinema-gold);
    font-size: 0.75rem;
    font-weight: 800;
    text-transform: uppercase;
}

.listing-hero h1 {
    color: var(--cinema-text-strong);
    font-size: clamp(1.9rem, 4vw, 3.5rem);
    font-weight: 850;
    line-height: 1.08;
    margin: 0;
}

.hero-copy {
    max-width: 760px;
    color: var(--cinema-text-soft);
    line-height: 1.7;
    margin: 0.85rem 0 0;
}

.empty-state {
    color: var(--cinema-text-muted);
    text-align: center;
    padding: 46px 16px;
}

.empty-state h2 {
    color: var(--cinema-text);
    font-size: 1.2rem;
}
</style>
