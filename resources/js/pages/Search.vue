<template>

    <Head>
        <title>Search</title>
        <meta name="title" content="Search" />
        <meta name="description" content="" />
        <meta name="keywords" content="" />
        <link rel="canonical" :href="currentUrl" />

        <meta property="og:type" content="website" />
        <meta property="og:title" content="Search" />
        <meta property="og:description" content="" />
        <meta property="og:url" :href="currentUrl" />
        <meta property="og:image" :content="appLogoUrl" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" content="Search" />
        <meta name="twitter:description" content="" />
        <meta name="twitter:image" :content="appLogoUrl" />
    </Head>

    <div class="dynamic-page">
        <BRow class="g-3">
            <BCol md="12">
                <BCard>
                    <BRow class="g-3" cols="1" cols-md="1">

                        <BCol>
                            <BForm @submit.prevent="applyFilter" class="filter-form">
                                <BRow class="g-3">
                                    <BCol lg="12" md="12">
                                        <BFormInput type="search" v-model="searchForm.search"
                                            placeholder="Search ..." />
                                    </BCol>

                                    <BCol lg="3" md="3">
                                        <MultiSelectInfinityLoadingApi fieldName="upload_category_id" :form="searchForm"
                                            :apiUrl="route('search.upload-category-tree')"
                                            :error="searchForm.errors.upload_category_id"
                                            selectedLabelKey="indentation_name"
                                            :selectedItem="searchForm?.upload_category_id" selectedValueKey="id"
                                            apiLabelKey="indentation_name" apiValueKey="id" :multiple="false"
                                            placeholder="Select category" />
                                    </BCol>

                                    <BCol lg="3" md="3">
                                        <MultiSelectInfinityLoadingApi fieldName="upload_tag_ids" :form="searchForm"
                                            :apiUrl="route('search.upload-tags')"
                                            :error="searchForm.errors.upload_tag_ids" selectedLabelKey="name"
                                            selectedValueKey="id" apiLabelKey="name" apiValueKey="id" :multiple="true"
                                            :selectedItem="searchForm?.upload_tag_ids"
                                            placeholder="Select tags" />
                                    </BCol>

                                    <BCol lg="4" md="4">
                                        <div class="d-flex gap-3">
                                            <BFormCheckbox v-model="searchForm.is_trending" switch>
                                                Trending
                                            </BFormCheckbox>

                                            <BFormCheckbox v-model="searchForm.is_populer" switch>
                                                Populer
                                            </BFormCheckbox>

                                            <BFormCheckbox v-model="searchForm.is_latest_release" switch>
                                                New released
                                            </BFormCheckbox>
                                        </div>
                                    </BCol>

                                    <BCol lg="2" md="2">
                                        <div class="d-flex justify-content-center">
                                            <BButton type="submit" variant="primary" :disabled="searchForm.processing">
                                                <BSpinner small class="me-2" v-if="searchForm.processing" />
                                                <FontAwesomeIcon icon="magnifying-glass"/>
                                            </BButton>
                                        </div>
                                    </BCol>
                                </BRow>
                            </BForm>
                        </BCol>

                        <BCol>
                            <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION" :position="adPositions.BETWEEN" />
                        </BCol>

                        <BCol>
                            <BRow class="g-3 mb-2" cols="1" cols-md="2" cols-lg="3">
                                <BCol v-for="(upload, index) in uploads.data" :key="index">
                                    <UploadSingleItemCard :upload="upload" />
                                </BCol>
                            </BRow>

                            <ModelPagination :pagination="paginationOnly" />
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
import MultiSelectInfinityLoadingApi from '@/components/common/multi-select/InfinityLoadingApi.vue'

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

const currentUrl = computed(() => window.location.href)
const appLogoUrl = import.meta.env.VITE_APP_LOGO
const showGoogleAd = inject('showGoogleAd', computed(() => false))

const { uploads } = defineProps({
    uploads: Object,
})

const searchForm = useForm({
    search: '',
    upload_category_id: '',
    upload_tag_ids: '',
    is_trending: null,
    is_latest_release: null,
})

const paginationOnly = computed(() => {
    if (!uploads) return {}
    const { data, ...rest } = uploads
    return rest
})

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

const breadcrumbSchema = computed(() => ({
    '@context': 'https://schema.org',
    '@type': 'BreadcrumbList',
    itemListElement: [
        {
            '@type': 'ListItem',
            position: 1,
            name: 'Home',
            item: route('home')
        },
        {
            '@type': 'ListItem',
            position: 2,
            name: 'Search',
            item: currentUrl.value
        }
    ]
}))

function injectJsonLd(id, json) {
    let el = document.getElementById(id)

    if (!json) {
        if (el) el.remove()
        return
    }

    if (!el) {
        el = document.createElement('script')
        el.type = 'application/ld+json'
        el.id = id
        document.head.appendChild(el)
    }

    el.textContent = JSON.stringify(json)
}

watch(
    breadcrumbSchema,
    (schema) => {
        injectJsonLd('breadcrumb-schema', schema)
    },
    { immediate: true }
)

onMounted(async () => {
    const urlParams = new URLSearchParams(window.location.search)

    searchForm.upload_category_id = urlParams.get('upload_category_id') || ''
    searchForm.search = urlParams.get('search') || ''

    if (searchForm.upload_category_id) {
        const rUploadCategory = await fetchFromApi(
            route('search.upload-category', { slugOrId: searchForm.upload_category_id })
        )
        searchForm.upload_category_id = rUploadCategory || null
    }

    searchForm.is_trending = urlParams.get('is_trending') === 'true' ? true : null
    searchForm.is_latest_release = urlParams.get('is_latest_release') === 'true' ? true : null

    await nextTick()
})
</script>
