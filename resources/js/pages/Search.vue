<template>

    <Head>
        <title>Latest</title>
        <meta name="title" content="Latest" />
        <meta name="description" content="" />
        <meta name="keywords" content="" />
        <link rel="canonical" :href="currentUrl" />

        <meta property="og:type" content="website" />
        <meta property="og:title" content="Latest" />
        <meta property="og:description" content="" />
        <meta property="og:url" :href="currentUrl" />
        <meta property="og:image" :content="appLogoUrl" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" content="Latest" />
        <meta name="twitter:description" content="" />
        <meta name="twitter:image" :content="appLogoUrl" />

        <link rel="alternate" type="application/rss+xml" :title="`Latest RSS Feed`"
            :href="route('feeds.latest-uploads', { feedType: 'rss' })" />
        <link rel="alternate" type="application/atom+xml" :title="`Latest Atom Feed`"
            :href="route('feeds.latest-uploads', { feedType: 'atom' })" />
    </Head>

    <div class="dynamic-page">
        <BRow class="g-3">


            <BCol md="12">
                <BCard>
                    <BRow class="g-3" cols="1" cols-md="1">

                        <BCol>
                            <BForm @submit.prevent="applyFilter" class="filter-form">
                                <BRow class="g-3">

                                    <BCol lg="4" md="4">
                                        <VSelectInfinityLoadingApi fieldName="upload_category_id" :form="filterForm"
                                            :apiUrl="route('search.upload-category-tree')"
                                            :error="filterForm.errors.upload_category_id"
                                            selectedLabelKey="indentation_name"
                                            :selectedItem="filterForm?.upload_category_id" selectedValueKey="id"
                                            apiLabelKey="indentation_name" apiValueKey="id" :multiple="false"
                                            v-if="pageReady" placeholder="Select category" />
                                    </BCol>

                                    <BCol lg="4" md="4">
                                        <VSelectInfinityLoadingApi fieldName="upload_tag_ids" :form="filterForm"
                                            :apiUrl="route('search.upload-tags')"
                                            :error="filterForm.errors.upload_tag_ids" selectedLabelKey="name"
                                            selectedValueKey="id" apiLabelKey="name" apiValueKey="id" :multiple="true"
                                            :selectedItem="filterForm?.upload_tag_ids" v-if="pageReady"
                                            placeholder="Select tags" />
                                    </BCol>

                                    <BCol lg="4" md="4">
                                        <div class="d-flex gap-3">
                                            <BFormCheckbox v-model="filterForm.is_trending" switch>
                                                Trending
                                            </BFormCheckbox>

                                            <BFormCheckbox v-model="filterForm.is_populer" switch>
                                                Populer
                                            </BFormCheckbox>

                                            <BFormCheckbox v-model="filterForm.is_latest_release" switch>
                                                New released
                                            </BFormCheckbox>
                                        </div>
                                    </BCol>

                                    <BCol lg="8" md="8">
                                        <BFormInput type="search" v-model="filterForm.search"
                                            placeholder="Search ..." />
                                    </BCol>

                                    <BCol lg="4" md="4">
                                        <div class="d-flex justify-content-center">
                                            <BButton type="submit" variant="primary" :disabled="filterForm.processing">
                                                <BSpinner small class="me-2" v-if="filterForm.processing" />
                                                <FontAwesomeIcon icon="filter" class="me-2" />
                                                Filter
                                            </BButton>
                                        </div>
                                    </BCol>
                                </BRow>
                            </BForm>
                        </BCol>

                        <BCol>
                            <BRow class="g-3 mb-2" cols="1" cols-md="2" cols-lg="3">
                                <BCol v-for="(upload, index) in uploads.data" :key="index">
                                    <SingleItemCard :upload="upload" />
                                </BCol>
                            </BRow>

                            <Pagination :pagination="paginationOnly" />
                        </BCol>
                    </BRow>
                </BCard>
            </BCol>
        </BRow>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/PublicLayout.vue'

import Pagination from '@/components/common/model/Pagination.vue'
import SingleItemCard from '@/components/common/upload/SingleItemCard.vue'
import VSelectInfinityLoadingApi from '@/components/common/v-select/VSelectInfinityLoadingApi.vue'

import { inject, onMounted, computed, nextTick, watch } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import {
    faTrash, faFilter, faInfo, faPlus,
    faPen, faEye, faEyeSlash, faImages,
    faList
} from '@fortawesome/free-solid-svg-icons'

import { itemListFilterParameters } from '@/composables/useUtil'
import {
    fetchFromApi,
} from '@/composables/useSystemApi'

FontAwesomeLibrary.add(
    faTrash, faFilter, faInfo, faPlus, faPen,
    faEye, faEyeSlash, faImages,
    faList
)

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")
const currentUrl = computed(() => window.location.href)
const appLogoUrl = import.meta.env.VITE_APP_LOGO

const { uploads } = defineProps({
    uploads: Object,
})

const filterForm = useForm({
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
    if (filterForm.processing) return
    const cleanParams = itemListFilterParameters(currentUrl.value, filterForm.data())

    intertiaJsRoute.get(route('latest'), cleanParams, {
        replace: true,
        preserveScroll: true,
        preserveState: true,
        onFinish: () => {
            filterForm.processing = false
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
            name: 'Latest',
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

    filterForm.upload_category_id = urlParams.get('upload_category_id') || ''
    filterForm.search = urlParams.get('search') || ''

    if (filterForm.upload_category_id) {
        const rUploadCategory = await fetchFromApi(
            route('search.upload-category', { slugOrId: filterForm.upload_category_id })
        )
        filterForm.upload_category_id = rUploadCategory || null
    }

    filterForm.is_trending = urlParams.get('is_trending') === 'true' ? true : null
    filterForm.is_latest_release = urlParams.get('is_latest_release') === 'true' ? true : null

    await nextTick()
    pageReady.value = true
})
</script>
