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

    <div class="dynamic-page">
        <BRow class="g-3">
            <BCol md="12">
                <BCard>
                    <BRow class="g-3" cols="1" cols-md="1">

                        <BCol>
                            <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION" :position="adPositions.TOP" />
                        </BCol>

                        <BCol>
                            <BRow class="g-3 mb-2" cols="1" cols-md="2" cols-lg="3">
                                <BCol v-for="(upload, index) in uploads.data" :key="index">
                                    <UploadSingleItemCard :upload="upload" />
                                </BCol>
                            </BRow>

                            <ModelPagination :pagination="paginationOnly" />
                        </BCol>

                        <BCol>
                            <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION" :position="adPositions.BOTTOM" />
                        </BCol>
                    </BRow>
                </BCard>
            </BCol>
        </BRow>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/PublicLayout.vue'
import GoogleAdsence from '@/components/common/util/GoogleAdsence.vue'

import ModelPagination from '@/components/common/model/Pagination.vue'
import UploadSingleItemCard from '@/components/page/upload/SingleItemCard.vue'
import SelectInfinityLoadingApi from '@/components/common/multi-select/SelectInfinityLoadingApi.vue'

import { inject, onMounted, computed, nextTick, watch } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import {
    faTrash, faMagnifyingGlass, faInfo, faPlus,
    faPen, faEye, faEyeSlash, faImages,
    faList
} from '@fortawesome/free-solid-svg-icons'

import { itemListFilterParameters } from '@/composables/useUtil'
import {
    fetchFromApi,
} from '@/composables/useSystemApi'
import { adTypes, adPositions } from '@/composables/useGoogleAdsence'

FontAwesomeLibrary.add(
    faTrash, faMagnifyingGlass, faInfo, faPlus, faPen,
    faEye, faEyeSlash, faImages,
    faList
)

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

</script>
