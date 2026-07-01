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
</script>

<template>

    <Head :title="metaTitle">
        <link v-if="page?.public_url" rel="canonical" :href="page.public_url" />

        <meta v-if="metaTitle" name="title" :content="metaTitle" />
        <meta v-if="metaDescription" name="description" :content="metaDescription" />
        <meta v-if="metaKeywords" name="keywords" :content="metaKeywords" />
    </Head>

    <div class="dynamic-page page-page cinematic-article">
        <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION" :position="adPositions.TOP" />

        <section class="article-shell">
            <h1 v-if="page?.title" class="article-title">{{ page.title }}</h1>
            <p v-if="page?.brief" class="article-brief">{{ page.brief }}</p>
            <div v-if="page?.body" class="page-content" v-html="page.body" />
            <div v-else class="empty-state">
                <h2>No content available</h2>
                <p>This page is waiting for its story.</p>
            </div>
        </section>

        <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION" :position="adPositions.BOTTOM" />
    </div>
</template>

<style scoped>
.cinematic-article .article-shell {
    max-width: 920px;
    margin: 0 auto;
    padding: clamp(24px, 4vw, 44px);
    border: 1px solid var(--cinema-border);
    border-radius: 8px;
    background: var(--cinema-surface-soft);
    box-shadow: 0 24px 70px var(--cinema-hero-shadow);
}

.article-title {
    color: var(--cinema-text);
    font-size: clamp(1.85rem, 4vw, 3rem);
    font-weight: 800;
    margin-bottom: 0.75rem;
}

.article-brief {
    color: var(--cinema-text-subtle);
    font-size: 1.05rem;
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
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 1rem auto;
}

.page-content :deep(table) {
    width: 100%;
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
