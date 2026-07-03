<script setup>
import Layout from '@/pages/layouts/PublicLayout.vue'
import GoogleAdsence from '@/components/common/util/GoogleAdsence.vue'

import { Head } from '@inertiajs/vue3'
import { inject, computed, onMounted } from 'vue'

import Search from '@/components/page/home/Search.vue'
import TopSection from '@/components/page/home/TopSection.vue'
import TrendingSection from '@/components/page/home/TrendingSection.vue'
import LatestReleaseSection from '@/components/page/home/LatestReleaseSection.vue'
import AllUploadSection from '@/components/page/home/AllUploadSection.vue'

import { adTypes, adPositions } from '@/composables/useGoogleAdsence'

defineOptions({ layout: Layout })

const showGoogleAd = inject('showGoogleAd', computed(() => false))


const { page, latestAddedUploads, popularUploads, trendingUploads, allUploads } = defineProps({
    page: {
        type: Object,
        required: true,
    },
    popularUploads: {
        type: Object,
        required: true,
    },
    latestAddedUploads: {
        type: Object,
        required: true,
    },

    trendingUploads: {
        type: Object,
        required: true,
    },
    latestReleaseUploads: {
        type: Object,
        required: true,
    },
    allUploads: {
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

onMounted(() => {
    if (!import.meta.env.DEV || typeof window === 'undefined' || !('PerformanceObserver' in window)) {
        return
    }

    let cls = 0
    const getSelector = (node) => {
        if (!node || node.nodeType !== Node.ELEMENT_NODE) return null

        const element = node
        const id = element.id ? `#${element.id}` : ''
        const classes = String(element.className || '')
            .trim()
            .split(/\s+/)
            .filter(Boolean)
            .slice(0, 6)
            .map((className) => `.${className}`)
            .join('')

        return `${element.tagName.toLowerCase()}${id}${classes}`
    }

    const observer = new PerformanceObserver((list) => {
        for (const entry of list.getEntries()) {
            if (entry.hadRecentInput) continue

            cls += entry.value
            console.log('[CLS]', {
                value: entry.value,
                total: cls,
                sources: entry.sources?.map((source) => ({
                    selector: getSelector(source.node),
                    node: source.node,
                })) ?? [],
            })
        }
    })

    observer.observe({ type: 'layout-shift', buffered: true })
})

</script>

<template>

    <Head :title="metaTitle">
        <link v-if="page?.public_url" rel="canonical" :href="page.public_url" />
        <meta v-if="metaTitle" name="title" :content="metaTitle" />
        <meta v-if="metaDescription" name="description" :content="metaDescription" />
        <meta v-if="metaKeywords" name="keywords" :content="metaKeywords" />
    </Head>

    <Head title="Home" />

    <div class="dynamic-page home-page">
        <section class="home-hero">
            <p class="eyebrow">Stream, discover, download</p>
            <h1>{{ page?.title || 'Watch the latest releases' }}</h1>
            <p v-if="page?.brief" class="hero-copy">{{ page.brief }}</p>
            <div class="hero-search">
                <Search />
            </div>
        </section>

        <div class="row g-3">

            <div class="col-md-12 section-panel">
                <TopSection :popularUploads="popularUploads" :latestAddedUploads="latestAddedUploads"/>
            </div>

            <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION" :position="adPositions.BETWEEN" />

            <div class="col-md-12 section-panel">
                <TrendingSection :trendingUploads="trendingUploads" />
            </div>

            <div class="col-md-12 section-panel">
                <LatestReleaseSection :latestReleaseUploads="latestReleaseUploads"/>
            </div>

            <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION" :position="adPositions.BETWEEN" />

            <div class="col-md-12 section-panel">
                <AllUploadSection :allUploads="allUploads"/>
            </div>

        </div>
    </div>
</template>

<style scoped>
.dynamic-page .home-hero {
    position: relative;
    overflow: hidden;
    margin-bottom: 1.25rem;
    padding: clamp(28px, 5vw, 58px);
    border: 1px solid var(--cinema-border);
    border-radius: 8px;
    background: var(--cinema-hero-home-bg);
    box-shadow: 0 28px 80px var(--cinema-hero-shadow);
}

.dynamic-page .home-hero::after {
    content: "";
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(var(--cinema-grid-line) 1px, transparent 1px),
        linear-gradient(90deg, var(--cinema-grid-line) 1px, transparent 1px);
    background-size: 44px 44px;
    mask-image: linear-gradient(90deg, black, transparent 78%);
    pointer-events: none;
}

.dynamic-page .home-hero>* {
    position: relative;
    z-index: 1;
}

.dynamic-page .home-hero .eyebrow {
    margin-bottom: 0.65rem;
    color: var(--cinema-gold);
    font-size: 0.75rem;
    font-weight: 800;
    text-transform: uppercase;
}

.dynamic-page .home-hero h1 {
    max-width: 760px;
    color: var(--cinema-text-strong);
    font-size: clamp(2rem, 5vw, 4.5rem);
    font-weight: 850;
    line-height: 1.04;
    margin-bottom: 1rem;
}

.dynamic-page .home-hero .hero-copy {
    max-width: 680px;
    color: var(--cinema-text-soft);
    font-size: 1.05rem;
    line-height: 1.7;
}

.dynamic-page .home-hero .hero-search {
    max-width: 680px;
    margin-top: 1.5rem;
}
</style>
