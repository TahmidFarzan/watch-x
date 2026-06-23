<template>

    <Head>

        <title>{{ uploadTag?.name }}</title>
        <meta name="title" :content="uploadTag?.seo_title" />
        <meta name="description" :content="uploadTag?.seo_brief" />
        <meta name="keywords" :content="uploadTag?.seo_keywords" />
        <link rel="canonical" :href="currentUrl" />

        <link v-if="uploadTag?.feeds_rss_url && uploadTag?.feeds_rss_url !== ''" rel="alternate"
            type="application/rss+xml" :title="`${uploadTag?.name} RSS Feed`" :href="uploadTag?.feeds_rss_url" />

        <link v-if="uploadTag?.feeds_atom_url && uploadTag?.feeds_atom_url !== ''" rel="alternate"
            type="application/atom+xml" :title="`${uploadTag?.name} Atom Feed`" :href="uploadTag?.feeds_atom_url" />
    </Head>


    <div class="dynamic-page">
        <BRow class="g-3">

            <BCol md="12">
                <BCard>
                    <BCol md="12">
                        <BRow class="g-2">
                            <BCol md="3">
                                <img src="/public/uploads/icons/upload/upload-tags.png" class="img-fluid img-thumbnail"
                                    :alt="uploadTag?.name" />
                            </BCol>
                            <BCol md="9">
                                <h4>{{ uploadTag?.name }}</h4>
                                <p v-if="uploadTag?.brief">{{ uploadTag?.brief }}</p>
                            </BCol>
                        </BRow>
                    </BCol>
                </BCard>
            </BCol>

            <BCol md="12">
                <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION" :position="adPositions.BETWEEN" />
            </BCol>

            <BCol md="12">
                <BCard>
                    <BRow class="g-3" cols="1" cols-md="1">

                        <BCol>
                            <BForm @submit.prevent="applyFilter" class="filter-form">
                                <BRow class="g-3">
                                    <BCol lg="4" md="4">
                                        <MultiSelectInfinityLoadingApi fieldName="upload_category_id" :form="filterForm"
                                            :apiUrl="route('search.upload-category-tree')"
                                            :error="filterForm.errors.upload_category_id"
                                            selectedLabelKey="indentation_name" selectedValueKey="id"
                                            apiLabelKey="indentation_name" apiValueKey="id" :multiple="false"
                                            :selectedItem="filterForm?.upload_category_id"
                                            placeholder="Select category" />
                                    </BCol>

                                    <BCol lg="4" md="4">
                                        <MultiSelectInfinityLoadingApi fieldName="upload_tag_ids" :form="filterForm"
                                            :apiUrl="route('search.upload-tags')"
                                            :error="filterForm.errors.upload_tag_ids" selectedLabelKey="name"
                                            selectedValueKey="id" apiLabelKey="name" apiValueKey="id" :multiple="true"
                                            :selectedItem="filterForm?.upload_tag_ids"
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
    faTrash, faFilter, faInfo, faPlus,
    faPen, faEye, faEyeSlash, faImages,
    faList
} from '@fortawesome/free-solid-svg-icons'

import { itemListFilterParameters } from '@/composables/useUtil'
import {
    fetchFromApi,
} from '@/composables/useSystemApi'
import { adTypes, adPositions } from '@/composables/useGoogleAdsence'


FontAwesomeLibrary.add(
    faTrash, faFilter, faInfo, faPlus, faPen,
    faEye, faEyeSlash, faImages,
    faList
)

defineOptions({ layout: Layout })

const { uploads, uploadTag } = defineProps({
    uploads: Object,
    uploadTag: Object,
})

const currentUrl = computed(() => window.location.href)
const showGoogleAd = inject('showGoogleAd', computed(() => false))

const filterForm = useForm({
    search: '',
    upload_category_id: '',
    upload_tag_ids: '',
    is_trending: null,
    is_latest_release: null,
    is_populer: null
})

const paginationOnly = computed(() => {
    if (!uploads) return {}
    const { data, ...rest } = uploads
    return rest
})

const applyFilter = () => {
    if (filterForm.processing) return

    const cleanParams = itemListFilterParameters(filterForm.data())
    intertiaJsRoute.get(route('upload-tag-uploads', { slug: uploadTag?.slug }), cleanParams, {
        replace: true,
        preserveScroll: true,
        preserveState: true,
        onFinish: () => {
            filterForm.processing = false
        },
    })
}

const breadcrumbSchema = computed(() => {
    if (!uploadTag?.nav_breadcrumbs?.length) return null
    return {
        '@context': 'https://schema.org/',
        '@type': 'BreadcrumbList',
        itemListElement: uploadTag.nav_breadcrumbs.map((crumb, index) => ({
            '@type': 'ListItem',
            position: index + 1,
            name: crumb.name,
            item: crumb.url
        }))
    }
})

function injectJsonLd(id, json) {
    let el = document.getElementById(id)
    if (!json) {
        if (el) el.remove()
        return
    }
    const data = JSON.stringify(json)
    if (!el) {
        el = document.createElement('script')
        el.type = 'application/ld+json'
        el.id = id
        document.head.appendChild(el)
    }
    el.textContent = data
}

watch([breadcrumbSchema], ([b]) => {
    injectJsonLd('breadcrumb-schema', b)
}, { immediate: true })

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
    filterForm.is_populer = urlParams.get('is_populer') === 'true' ? true : null

    await nextTick()
})
</script>
