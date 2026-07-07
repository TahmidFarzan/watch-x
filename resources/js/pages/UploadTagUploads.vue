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
    faTrash, faFilter, faInfo, faPlus,
    faPen, faEye, faEyeSlash, faImages,
    faList
} from '@fortawesome/free-solid-svg-icons'

import { itemListFilterParameters } from '@/composables/useUtil'
import {
    fetchFromApi,
} from '@/composables/useSystemApi'
import { adTypes, adPositions } from '@/composables/useGoogleAdsence'
import { smartCacheKey, smartCacheTTL, useSmartCache } from '@/composables/useSmartCache'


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
const publicThemeReady = inject('publicThemeReady', computed(() => true))
const { rememberProps } = useSmartCache()

const filterForm = useForm({
    search: '',
    upload_category_id: '',
    upload_tag_id: '',
    is_trending: null,
    is_latest_release: null,
    is_populer: null
})

const paginationOnly = computed(() => {
    if (!uploads) return {}
    const { data, ...rest } = uploads
    return rest
})

const pageAdSlotVisible = computed(() => !publicThemeReady.value || showGoogleAd.value)
const uploadKey = (upload) => upload?.id ?? upload?.slug ?? upload?.public_url ?? upload?.name

const rememberTagPageProps = () => {
    const query = Object.fromEntries(new URLSearchParams(window.location.search).entries())

    return rememberProps(
        {
            route: 'upload-tag-uploads',
            slug: uploadTag?.slug,
            tagId: uploadTag?.id,
            query,
            page: uploads?.current_page ?? query.page ?? 1,
            filters: query,
        },
        () => ({
            uploads,
            uploadTag,
        }),
        {
            key: smartCacheKey.UPLOAD_TAG_PAGE_PROP,
            ttl: smartCacheTTL.SEARCH_FAST_CHANGING,
        }
    )
}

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

    await rememberTagPageProps()

    filterForm.upload_category_id = urlParams.get('upload_category_id') || ''
    filterForm.upload_tag_id = urlParams.get('upload_tag_id') || ''
    filterForm.search = urlParams.get('search') || ''

    filterForm.is_trending = urlParams.get('is_trending') === 'true' ? true : null
    filterForm.is_latest_release = urlParams.get('is_latest_release') === 'true' ? true : null
    filterForm.is_populer = urlParams.get('is_populer') === 'true' ? true : null

    if (filterForm.upload_category_id) {
        const rUploadCategory = await fetchFromApi(
            route('search.upload-category', { slugOrId: filterForm.upload_category_id })
        )
        filterForm.upload_category_id = rUploadCategory || null
    }

    if (filterForm.upload_tag_id) {
        const rUploadTag = await fetchFromApi(
            route('search.upload-tag', { slugOrId: filterForm.upload_tag_id })
        )
        filterForm.upload_tag_id = rUploadTag || null
    }
    await nextTick()
})
</script>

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


    <div class="dynamic-page upload-tag-uploads-page listing-page">
        <div class="row g-3">

            <div class="col-md-12">
                <div class="card taxonomy-hero">
                    <div class="card-body">
                        <div class="col-md-12">
                            <div class="row g-2">
                                <div class="col-md-3">
                                    <img :src="'/uploads/icons/upload/upload-tags.png'" class="img-fluid tag-icon"
                                        :alt="uploadTag?.name" width="320" height="190" loading="eager"
                                        fetchpriority="high" decoding="async" />
                                </div>
                                <div class="col-md-9">
                                    <p class="eyebrow">Tag</p>
                                    <h1>{{ uploadTag?.name }}</h1>
                                    <p v-if="uploadTag?.brief" class="hero-copy">{{ uploadTag?.brief }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="pageAdSlotVisible" class="col-md-12 page-ad-slot"
                :class="{ 'is-pending': !publicThemeReady }">
                <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION" :position="adPositions.BETWEEN" />
            </div>

            <div class="col-md-12">
                <div class="card filter-listing-card">
                    <div class="card-body">
                        <div class="row row-cols-1 row-cols-md-1 g-3">

                            <div class="col">
                                <form @submit.prevent="applyFilter" class="filter-form cinematic-filter">
                                    <div class="row g-3">
                                        <div class="col-md-6 col-lg-4">
                                            <SelectInfinityLoadingApi fieldName="upload_category_id" :form="filterForm"
                                                :apiUrl="route('search.upload-category-tree')"
                                                :error="filterForm.errors.upload_category_id"
                                                selectedLabelKey="indentation_name"
                                                :selectedItem="filterForm?.upload_category_id" selectedValueKey="id"
                                                apiLabelKey="indentation_name" apiValueKey="id" :multiple="false"
                                                :useDarkTheme="true" placeholder="Select category" />
                                        </div>

                                        <div class="col-md-6 col-lg-3">
                                            <SelectInfinityLoadingApi fieldName="upload_tag_id" :form="filterForm"
                                                :apiUrl="route('search.upload-tags')"
                                                :error="filterForm.errors.upload_tag_id" selectedLabelKey="name"
                                                selectedValueKey="id" apiLabelKey="name" apiValueKey="id"
                                                :multiple="false" :selectedItem="filterForm?.upload_tag_id"
                                                :useDarkTheme="true" placeholder="Select tag" />
                                        </div>

                                        <div class="col-md-12 col-lg-5">
                                            <div class="row g-3">
                                                <div class="col-sm-4 col-md-4 col-lg-4">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            v-model="filterForm.is_trending">
                                                        <label class="form-check-label">Trending</label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4 col-md-4 col-lg-4">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            v-model="filterForm.is_populer">
                                                        <label class="form-check-label">Populer</label>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4 col-md-4 col-lg-4">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            v-model="filterForm.is_latest_release">
                                                        <label class="form-check-label">New released</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-8 col-lg-8">
                                            <input type="search" v-model="filterForm.search" placeholder="Search this tag..."
                                                class="form-control">
                                        </div>

                                        <div class="col-md-4 col-lg-4">
                                            <div class="d-flex justify-content-center">
                                                <button type="submit" :disabled="filterForm.processing"
                                                    class="btn btn-primary">
                                                    <span class="spinner-border spinner-border-sm me-2"
                                                        v-if="filterForm.processing" role="status"
                                                        aria-hidden="true"></span>
                                                    <FontAwesomeIcon icon="filter" class="me-2" />
                                                    Filter
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="col">
                                <div v-if="uploads?.data?.length"
                                    class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 mb-2 upload-grid">
                                    <div v-for="(upload, index) in uploads.data" :key="uploadKey(upload)" class="col">
                                        <UploadSingleItemCard :upload="upload" stableLayout
                                            :imageLoading="index < 3 ? 'eager' : 'lazy'"
                                            :imageFetchPriority="index < 3 ? 'high' : 'auto'" />
                                    </div>
                                </div>
                                <div v-else class="empty-state">
                                    <h2>No uploads found</h2>
                                    <p>Try adjusting the filters or check this tag again later.</p>
                                </div>

                                <div class="pagination-reserve">
                                    <ModelPagination :pagination="paginationOnly" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.taxonomy-hero {
    overflow: hidden;
    color: var(--cinema-text);
    background: var(--cinema-surface);
    border: 1px solid var(--cinema-border);
    border-radius: var(--cinema-radius);
    box-shadow: var(--cinema-shadow-card);
    min-height: 236px;
}

.taxonomy-hero .card-body {
    min-height: 234px;
}

.filter-listing-card {
    color: var(--cinema-text);
    background: var(--cinema-surface);
    border: 1px solid var(--cinema-border);
    border-radius: var(--cinema-radius);
    box-shadow: var(--cinema-shadow-card);
}

.upload-tag-uploads-page .page-ad-slot {
    min-height: 156px;
    display: flow-root;
}

.upload-tag-uploads-page .page-ad-slot.is-pending {
    visibility: hidden;
}

.upload-tag-uploads-page .upload-grid > .col {
    display: flex;
}

.upload-tag-uploads-page .upload-grid > .col > * {
    width: 100%;
}

.upload-tag-uploads-page .pagination-reserve {
    min-height: 54px;
}

.tag-icon {
    width: 100%;
    aspect-ratio: 16 / 10;
    max-height: 190px;
    object-fit: contain;
    padding: 18px;
    border: 1px solid var(--cinema-border);
    border-radius: 8px;
    background: var(--cinema-surface-faint);
}

.eyebrow {
    margin-bottom: 0.45rem;
    color: var(--cinema-gold);
    font-size: 0.75rem;
    font-weight: 800;
    text-transform: uppercase;
}

.taxonomy-hero h1 {
    color: var(--cinema-text-strong);
    font-size: clamp(1.8rem, 4vw, 3.2rem);
    font-weight: 850;
    line-height: 1.08;
    margin-bottom: 0.5rem;
}

.hero-copy {
    color: var(--cinema-text-soft);
    line-height: 1.7;
    min-height: 28px;
}

.cinematic-filter {
    padding: 16px;
    border: 1px solid var(--cinema-border);
    border-radius: 8px;
    background: var(--cinema-surface-faint);
    min-height: 146px;
}

.cinematic-filter :deep(.multiselect),
.cinematic-filter .form-control,
.cinematic-filter .btn {
    min-height: 42px;
}

.cinematic-filter .form-check {
    min-height: 42px;
    display: flex;
    align-items: center;
}

.empty-state {
    color: var(--cinema-text-muted);
    text-align: center;
    padding: 46px 16px;
}

.empty-state h2 {
    color: var(--cinema-text);
    font-size: 1.2rem;
}

@media (max-width: 767.98px) {
    .taxonomy-hero,
    .taxonomy-hero .card-body,
    .cinematic-filter {
        min-height: 0;
    }
}
</style>
