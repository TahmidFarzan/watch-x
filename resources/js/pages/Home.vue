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

            <BCol md="12">
                <HomeTrendingSection @ready="onSectionReady" />
            </BCol>

            <BCol md="12">
                <HomeLatestReleaseSection @ready="onSectionReady" />
            </BCol>

        </BRow>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/PublicLayout.vue'
import { Head } from '@inertiajs/vue3'
import { inject, ref } from 'vue'

import HomeSearch from '@/components/common/page/home/HomeSearch.vue'
import HomeTopSection from '@/components/common/page/home/HomeTopSection.vue'
import HomeTrendingSection from '@/components/common/page/home/HomeTrendingSection.vue'
import HomeLatestReleaseSection from '@/components/common/page/home/HomeLatestReleaseSection.vue'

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
