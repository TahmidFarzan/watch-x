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
import { smartCacheTTL, useSmartCache, smartCacheKey } from '@/composables/useSmartCache'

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
    return page?.seo_brief ?? page?.brief
})

const metaKeywords = computed(() => {
    if (Array.isArray(page?.seo_keywords)) {
        return page.seo_keywords.join(', ')
    }

    return page?.seo_keywords ?? ''
})

const showGoogleAd = inject('showGoogleAd', computed(() => false))
const { rememberProps } = useSmartCache()

const { uploads, page } = defineProps({
    uploads: Object,
    page: {
        type: Object,
        required: true,
    },
})

const searchForm = useForm({
    search: '',
    upload_category_id: '',
    upload_tag_id: '',
    is_trending: null,
    is_latest_release: null,
})

const paginationOnly = computed(() => {
    if (!uploads) return {}
    const { data, ...rest } = uploads
    return rest
})

const rememberSearchPageProps = () => {
    const query = Object.fromEntries(new URLSearchParams(window.location.search).entries())

    return rememberProps(
        {
            route: 'search',
            query,
            page: uploads?.current_page ?? query.page ?? 1,
            filters: query,
        },
        () => ({
            uploads,
            page,
        }),
        {
            key: smartCacheKey.SEARCH_PAGE_PROP,
            ttl: smartCacheTTL.SEARCH_FAST_CHANGING,
        }
    )
}

const applyFilter = () => {
    if (searchForm.processing) return
    const cleanParams = itemListFilterParameters(searchForm.data())

    intertiaJsRoute.get(route('search'), cleanParams, {
        replace: true,
        preserveScroll: true,
        preserveState: true,
        onFinish: () => {
            searchForm.processing = false
        },
    })
}

onMounted(async () => {
    const urlParams = new URLSearchParams(window.location.search)

    await rememberSearchPageProps()

    searchForm.upload_category_id = urlParams.get('upload_category_id') || ''
    searchForm.upload_tag_id = urlParams.get('upload_tag_id') || ''
    searchForm.search = urlParams.get('search') || ''

    if (searchForm.upload_category_id) {
        const rUploadCategory = await fetchFromApi(
            route('search.upload-category', { slugOrId: searchForm.upload_category_id })
        )
        searchForm.upload_category_id = rUploadCategory || null
    }

    if (searchForm.upload_tag_id) {
        const rUploadTag = await fetchFromApi(
            route('search.upload-tag', { slugOrId: searchForm.upload_tag_id })
        )
        searchForm.upload_tag_id = rUploadTag || null
    }

    searchForm.is_trending = urlParams.get('is_trending') === 'true' ? true : null
    searchForm.is_latest_release = urlParams.get('is_latest_release') === 'true' ? true : null

    await nextTick()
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
    </Head>

    <div class="dynamic-page search-page">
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
                                <form @submit.prevent="applyFilter" class="filter-form">
                                    <div class="row g-3">
                                        <div class="col-md-6 col-lg-3">
                                            <SelectInfinityLoadingApi fieldName="upload_category_id" :form="searchForm"
                                                :apiUrl="route('search.upload-category-tree')"
                                                :error="searchForm.errors.upload_category_id"
                                                selectedLabelKey="indentation_name"
                                                :selectedItem="searchForm?.upload_category_id" selectedValueKey="id"
                                                apiLabelKey="indentation_name" apiValueKey="id" :multiple="false"
                                                placeholder="Select category" />
                                        </div>

                                        <div class="col-md-6 col-lg-3">
                                            <SelectInfinityLoadingApi fieldName="upload_tag_id" :form="searchForm"
                                                :apiUrl="route('search.upload-tags')"
                                                :error="searchForm.errors.upload_tag_id" selectedLabelKey="name"
                                                selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                                :multiple="false" :selectedItem="searchForm?.upload_tag_id"
                                                placeholder="Select tag" />
                                        </div>

                                        <div class="col-md-12 col-lg-5">
                                            <div class="row g-3">
                                                <div class="col-sm-4 col-md-4 col-lg-4">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            v-model="searchForm.is_trending">
                                                        <label class="form-check-label">Trending</label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4 col-md-4 col-lg-4">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            v-model="searchForm.is_populer">
                                                        <label class="form-check-label">Populer</label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4 col-md-4 col-lg-4">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            v-model="searchForm.is_latest_release">
                                                        <label class="form-check-label">New released</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-8 col-lg-8">
                                            <input type="search" v-model="searchForm.search" placeholder="Search ..."
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4 col-lg-4">
                                            <div class="d-flex justify-content-center">
                                                <button type="submit" :disabled="searchForm.processing"
                                                    class="btn btn-primary">
                                                    <span class="spinner-border spinner-border-sm me-2"
                                                        v-if="searchForm.processing" role="status"
                                                        aria-hidden="true"></span>
                                                    <FontAwesomeIcon icon="magnifying-glass" />
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="col">
                                <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION"
                                    :position="adPositions.BETWEEN" />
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

<style scoped>
.search-page :deep(.stars-viewport),
.search-page :deep(.rating-stars),
.search-page :deep(.star-rating),
.search-page :deep(.stars) {
    width: 112px;
    height: 24px;
    min-width: 112px;
    min-height: 24px;
    display: inline-flex;
    align-items: center;
    gap: 2px;
    line-height: 1;
    overflow: hidden;
    vertical-align: middle;
}

.search-page :deep(.stars-viewport svg),
.search-page :deep(.rating-stars svg),
.search-page :deep(.star-rating svg),
.search-page :deep(.stars svg),
.search-page :deep(.stars-viewport i),
.search-page :deep(.rating-stars i),
.search-page :deep(.star-rating i),
.search-page :deep(.stars i) {
    width: 20px;
    height: 20px;
    min-width: 20px;
    min-height: 20px;
    flex: 0 0 20px;
    line-height: 1;
}
</style>
