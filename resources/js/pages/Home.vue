<template>
    <Head title="Home" />

    <div class="dynamic-page">
        <BRow class="g-3">

            <BCol md="12">
                <HomeSearch @ready="onSectionReady" />
            </BCol>

            <BCol md="12">
                <HomeTopSection @ready="onSectionReady" />
            </BCol>

            <GoogleAd :key="'section-separator-1-' + $page.url"/>

            <BCol md="12">
                <HomeTrendingSection @ready="onSectionReady" />
            </BCol>

            <BCol md="12">
                <HomeLatestReleaseSection @ready="onSectionReady" />
            </BCol>

            <GoogleAd :key="'section-separator-2-' + $page.url"/>

            <BCol md="12">
                <HomeAllReleaseSection @ready="onSectionReady" />
            </BCol>

        </BRow>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/PublicLayout.vue'
import GoogleAd from '@/components/common/util/GoogleAd.vue'

import { Head } from '@inertiajs/vue3'
import { inject, ref } from 'vue'

import HomeSearch from '@/components/page/home/Search.vue'
import HomeTopSection from '@/components/page/home/TopSection.vue'
import HomeTrendingSection from '@/components/page/home/TrendingSection.vue'
import HomeLatestReleaseSection from '@/components/page/home/LatestReleaseSection.vue'
import HomeAllReleaseSection from '@/components/page/home/AllReleaseSection.vue'

defineOptions({ layout: Layout })

const pageReady = inject('pageReady')

const totalSection = 4
const readyCount = ref(0)

const onSectionReady = () => {
    if (readyCount.value >= totalSection) return

    readyCount.value++

    if (readyCount.value === totalSection) {
        pageReady.value = true
    }
}
</script>
