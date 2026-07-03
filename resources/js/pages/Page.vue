<script setup>
import { computed, inject } from 'vue'
import { Head } from '@inertiajs/vue3'

import Layout from '@/pages/layouts/PublicLayout.vue'
import GoogleAdsence from '@/components/common/util/GoogleAdsence.vue'


import { adTypes, adPositions } from '@/composables/useGoogleAdsence'

defineOptions({ layout: Layout })


const { page } = defineProps({
    page: {
        type: Object,
        required: true,
    },
})

const metaTitle = computed(() => {
    return page?.seo_title ?? page?.title
})

const metaDescription = computed(() => {
    return page?.seo_brief ?? page?.brief
})

const metaKeywords = computed(() => {
    if (Array.isArray(page?.seo_keywords)) {
        return page.seo_keywords.join(', ')
    }

    return page?.seo_keywords
})

const showGoogleAd = inject('showGoogleAd', computed(() => false))
const publicThemeReady = inject('publicThemeReady', computed(() => true))
const pageAdSlotVisible = computed(() => !publicThemeReady.value || showGoogleAd.value)

</script>

<template>

    <Head :title="metaTitle">
        <link v-if="page?.public_url" rel="canonical" :href="page.public_url" />

        <meta v-if="metaTitle" name="title" :content="metaTitle" />
        <meta v-if="metaDescription" name="description" :content="metaDescription" />
        <meta v-if="metaKeywords" name="keywords" :content="metaKeywords" />
    </Head>

    <div class="dynamic-page page-page content-page cinematic-article">
        <div v-if="pageAdSlotVisible" class="page-ad-slot" :class="{ 'is-pending': !publicThemeReady }">
            <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION" :position="adPositions.TOP" />
        </div>

        <section class="article-shell">
            <h1 v-if="page?.title" class="article-title">{{ page.title }}</h1>
            <p v-if="page?.brief" class="article-brief">{{ page.brief }}</p>
            <div v-if="page?.body" class="page-content" v-html="page.body" />
            <div v-else class="empty-state">
                <h2>No content available</h2>
                <p>This page is waiting for its story.</p>
            </div>
        </section>

        <div v-if="showGoogleAd" class="page-ad-slot">
            <GoogleAdsence :type="adTypes.SECTION" :position="adPositions.BOTTOM" />
        </div>
    </div>
</template>

<style scoped>
.content-page .page-ad-slot {
    min-height: 156px;
    display: flow-root;
}

.content-page .page-ad-slot.is-pending {
    visibility: hidden;
}

.cinematic-article .article-shell {
    max-width: 920px;
    margin: 0 auto;
    padding: clamp(24px, 4vw, 44px);
    border: 1px solid var(--cinema-border);
    border-radius: 8px;
    background: var(--cinema-surface-soft);
    box-shadow: 0 24px 70px var(--cinema-hero-shadow);
    min-height: 360px;
}

.article-title {
    color: var(--cinema-text);
    font-size: clamp(1.85rem, 4vw, 3rem);
    font-weight: 800;
    line-height: 1.12;
    margin-bottom: 0.75rem;
}

.article-brief {
    color: var(--cinema-text-subtle);
    font-size: 1.05rem;
    line-height: 1.7;
    margin-bottom: 1.5rem;
}

.page-content {
    color: var(--cinema-text-soft);
    font-size: 1rem;
    line-height: 1.8;
}

.page-content :deep(h1),
.page-content :deep(h2),
.page-content :deep(h3),
.page-content :deep(h4),
.page-content :deep(h5),
.page-content :deep(h6) {
    color: var(--cinema-text-strong);
    margin-top: 1.35em;
}

.page-content :deep(a) {
    color: var(--cinema-sky);
}

.page-content :deep(img) {
    display: block;
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 1rem auto;
    background: var(--cinema-poster-bg);
    border: 1px solid var(--cinema-border);
}

.page-content :deep(img:not([width]):not([height])) {
    width: 100%;
    aspect-ratio: 16 / 9;
    object-fit: contain;
}

.page-content :deep(iframe),
.page-content :deep(video),
.page-content :deep(embed),
.page-content :deep(object) {
    display: block;
    width: 100%;
    max-width: 100%;
    min-height: 240px;
    aspect-ratio: 16 / 9;
    margin: 1rem auto;
    border: 1px solid var(--cinema-border);
    border-radius: 8px;
    background: var(--cinema-surface-faint);
}

.page-content :deep(table) {
    display: block;
    width: 100%;
    max-width: 100%;
    overflow-x: auto;
    color: var(--cinema-text-soft);
}

.empty-state {
    color: var(--cinema-text-subtle);
    text-align: center;
    padding: 40px 16px;
}

.empty-state h2 {
    color: var(--cinema-text);
    font-size: 1.2rem;
}
</style>
