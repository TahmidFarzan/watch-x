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

    <div class="dynamic-page latest-page">
        <div class="row g-3">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="row row-cols-1 row-cols-md-1 g-3">

                            <div class="col">
                                <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION"
                                    :position="adPositions.TOP" />
                            </div>

                            <div class="col">
                                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 mb-2">
                                    <div v-for="(upload, index) in uploads.data" :key="index" class="col">
                                        <UploadSingleItemCard :upload="upload" />
                                    </div>
                                </div>

                                <ModelPagination :pagination="paginationOnly" />
                            </div>

                            <div class="col">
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
