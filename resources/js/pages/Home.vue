<template>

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

</script>
