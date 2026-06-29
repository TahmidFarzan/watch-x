<template>

    <Head :title="metaTitle">
        <link v-if="page?.public_url" rel="canonical" :href="page.public_url" />
        <meta v-if="metaTitle" name="title" :content="metaTitle" />
        <meta v-if="metaDescription" name="description" :content="metaDescription" />
        <meta v-if="metaKeywords" name="keywords" :content="metaKeywords" />
    </Head>

    <Head title="Home" />

    <div class="dynamic-page">
        <BRow class="g-3">

            <BCol md="12">
                <HomeSearch />
            </BCol>

            <BCol md="12">
                <HomeTopSection />
            </BCol>

            <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION" :position="adPositions.BETWEEN" />

            <BCol md="12">
                <HomeTrendingSection />
            </BCol>

            <BCol md="12">
                <HomeLatestReleaseSection />
            </BCol>

            <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION" :position="adPositions.BETWEEN" />

            <BCol md="12">
                <HomeAllReleaseSection />
            </BCol>

        </BRow>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/PublicLayout.vue'
import GoogleAdsence from '@/components/common/util/GoogleAdsence.vue'

import { Head } from '@inertiajs/vue3'
import { inject, ref, computed } from 'vue'

import HomeSearch from '@/components/page/home/Search.vue'
import HomeTopSection from '@/components/page/home/TopSection.vue'
import HomeTrendingSection from '@/components/page/home/TrendingSection.vue'
import HomeLatestReleaseSection from '@/components/page/home/LatestReleaseSection.vue'
import HomeAllReleaseSection from '@/components/page/home/AllReleaseSection.vue'

import { adTypes, adPositions } from '@/composables/useGoogleAdsence'

defineOptions({ layout: Layout })

const showGoogleAd = inject('showGoogleAd', computed(() => false))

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

</script>
