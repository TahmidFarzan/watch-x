<template>

    <Head title="Home" />

    <div class="dynamic-page">
        <BRow class="g-3">
            <BCol md="12">
                <BForm @submit.prevent="handleSearch" name="searchForm" value="searchForm">
                    <BInputGroup class="mt-3">
                        <BFormInput type="search" v-model="searchForm.search" placeholder="Search..." />
                        <BButton type="submit" variant="primary" :disabled="searchForm.processing">
                            <BSpinner small class="me-2" v-if="searchForm.processing" />
                            <FontAwesomeIcon icon="magnifying-glass"/>
                        </BButton>
                    </BInputGroup>
                </BForm>
            </BCol>

            <BCol md="12">
                <BCard>
                    <BRow class="g-3">
                        <BCol :md="hasPopular ? 8 : 12" :lg="hasPopular? 9 : 12">
                            <BCard class="h-100">
                                <Swiper :slides-per-view="1" :space-between="16"
                                    :autoplay="{ delay: 3500, disableOnInteraction: false }"
                                    :pagination="{ el: '.latest-pagination', clickable: true }"
                                    :modules="[Autoplay, Pagination]" @swiper="onLatestAddedSwiper"
                                    @slideChange="latestAddedHasSlide = true" @reachEnd="onLatestAddedReachEnd"
                                    @reachBeginning="onLatestAddedReachBeginning">
                                    <SwiperSlide v-for="upload in currentLatestAddedItems" :key="upload.id" class="p-1">
                                        <SingleItemCard2 :upload="upload" />
                                    </SwiperSlide>
                                </Swiper>

                                <div class="swiper-pagination latest-pagination mb-2"></div>

                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <div>
                                        <BButton v-if="showLatestAddedPrev" size="sm" @click="prevLatestAddedSet">
                                            <FontAwesomeIcon icon="angle-left" />
                                        </BButton>
                                    </div>

                                    <span>Set {{ latestAddedSetIndex + 1 }}</span>

                                    <div>
                                        <BButton v-if="showLatestAddedNext" size="sm" @click="nextLatestAddedSet">
                                            <FontAwesomeIcon icon="angle-right" />
                                        </BButton>
                                    </div>
                                </div>
                            </BCard>
                        </BCol>

                        <BCol v-if="hasPopular" md="4" lg="3">
                            <BCard title="Populer" class="h-100">
                                <BListGroup class="popular-scroll">
                                    <BListGroupItem v-for="upload in populerUploads" :key="upload.id" class="p-1">
                                        <SingleItemListItem :upload="upload" />
                                    </BListGroupItem>
                                </BListGroup>

                                <div class="text-center mt-2">
                                    <BButton v-if="showPopularLoadMore" size="sm" :disabled="populerLoading"
                                        @click="loadMorePopular">
                                        <FontAwesomeIcon icon="angle-down" />
                                    </BButton>
                                </div>
                            </BCard>
                        </BCol>
                    </BRow>
                </BCard>
            </BCol>

            <BCol md="12">
                <BCard title="Trending">
                    <Swiper :slides-per-view="1" :space-between="20"
                        :autoplay="{ delay: 4000, disableOnInteraction: false }"
                        :pagination="{ el: '.trending-pagination', clickable: true }" :breakpoints="sliderBreakpoints"
                        :modules="[Autoplay, Pagination]" @swiper="onTrendingSwiper"
                        @slideChange="trendingHasSlid = true" @reachEnd="onTrendingReachEnd"
                        @reachBeginning="onTrendingReachBeginning">
                        <SwiperSlide v-for="upload in currentTrendingItems" :key="upload.id" class="p-1">
                            <SingleItemCard :upload="upload" :showTrendingBadge="false" />
                        </SwiperSlide>
                    </Swiper>

                    <div class="swiper-pagination trending-pagination mb-2"></div>

                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <div>
                            <BButton v-if="showTrendingPrev" size="sm" @click="prevTrendingSet">
                                <FontAwesomeIcon icon="angle-left" />
                            </BButton>
                        </div>

                        <span>Set {{ trendingSetIndex + 1 }}</span>

                        <div>
                            <BButton v-if="showTrendingNext" size="sm" @click="nextTrendingSet">
                                <FontAwesomeIcon icon="angle-right" />
                            </BButton>
                        </div>
                    </div>
                </BCard>
            </BCol>

            <BCol md="12">
                <BCard title="Latest">
                    <BRow class="g-3" cols="1" cols-md="2" cols-lg="3">
                        <BCol v-for="upload in latestReleaseUploads" :key="upload.id">
                            <SingleItemCard :upload="upload" :showLatestReleaseBadge="false" />
                        </BCol>
                    </BRow>

                    <div class="text-center mt-3">
                        <BButton v-if="showLatestReleaseLoadMore" size="sm" :disabled="latestReleaseLoading"
                            @click="loadMoreLatestRelease">
                            <FontAwesomeIcon icon="angle-down" />
                        </BButton>
                    </div>
                </BCard>
            </BCol>
        </BRow>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/PublicLayout.vue'
import SingleItemCard from '@/components/common/upload/SingleItemCard.vue'
import SingleItemCard2 from '@/components/common/upload/SingleItemCard2.vue'
import SingleItemListItem from '@/components/common/upload/SingleItemListItem.vue'

import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'
import { ref, computed, onMounted, nextTick, inject } from 'vue'
import { fetchFromApi } from '@/composables/useSystemApi'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faAngleDown, faAngleLeft, faAngleRight, faMagnifyingGlass } from '@fortawesome/free-solid-svg-icons'

import { itemListFilterParameters } from '@/composables/useUtil'

import { Swiper, SwiperSlide } from 'swiper/vue'
import { Autoplay, Pagination } from 'swiper/modules'
import 'swiper/css'
import 'swiper/css/pagination'

FontAwesomeLibrary.add(faAngleLeft, faAngleRight, faAngleDown, faMagnifyingGlass)

defineOptions({ layout: Layout })

const pageReady = inject('pageReady')

const sliderBreakpoints = {
    768: { slidesPerView: 2 },
    1200: { slidesPerView: 3 }
}

const SLIDE_WAIT_DELAY = 1500
const currentUrl = computed(() => window.location.href)

const searchForm = useForm({
    search: null,
})

const handleSearch = () => {
    if (searchForm.processing) return

    const cleanParams = itemListFilterParameters(currentUrl, searchForm.data())
    intertiaJsRoute.get(route('search'), cleanParams, {
        replace: true,
        preserveScroll: true,
        preserveState: true,
        onFinish: () => {
            searchForm.processing = false
        },
    })
}

function isLastSet(index, sets) {
    return index === sets.length - 1
}

function getSlidesPerView(swiper) {
    if (!swiper) return 1
    const spv = swiper.params?.slidesPerView
    if (typeof spv === 'number') return spv
    if (typeof swiper.slidesPerViewDynamic === 'function') {
        const v = swiper.slidesPerViewDynamic()
        return typeof v === 'number' && v > 0 ? v : 1
    }
    return 1
}

const latestAddedSets = ref([])
const latestAddedCursor = ref(null)
const latestAddedSetIndex = ref(0)
const latestAddedSwiper = ref(null)
const latestAddedSwitching = ref(false)
const latestAddedHasSlide = ref(false)
let latestAddedEndTimer = null

const currentLatestAddedMeta = computed(() => latestAddedSets.value[latestAddedSetIndex.value] || {})
const currentLatestAddedItems = computed(() => currentLatestAddedMeta.value.items || [])

const showLatestAddedPrev = computed(() => true)
const showLatestAddedNext = computed(() => true)
const showLatestAddedLoadMore = computed(() => false)

function onLatestAddedSwiper(swiper) {
    latestAddedSwiper.value = swiper
}

async function loadLatestAddedSet() {
    const res = await fetchFromApi(route('home'), {
        is_latest_added: true,
        per_page: 10,
        cursor: latestAddedCursor.value
    })

    if (res?.data?.length) {
        latestAddedSets.value.push({ items: res.data })
        latestAddedCursor.value = res.next_cursor ?? null
        return true
    }

    latestAddedCursor.value = null
    return false
}

async function goLatestAddedSet(index, { startAtEnd = false } = {}) {
    if (latestAddedSwitching.value) return

    latestAddedHasSlide.value = false
    latestAddedSwitching.value = true
    latestAddedSetIndex.value = index

    await nextTick()

    const s = latestAddedSwiper.value
    if (s) {
        const lastIndex = Math.max(currentLatestAddedItems.value.length - 1, 0)
        s.slideTo(startAtEnd ? lastIndex : 0, 0)
        s.autoplay?.stop()
        s.autoplay?.start()
    }

    latestAddedSwitching.value = false
}

async function nextLatestAddedSet() {
    if (isLastSet(latestAddedSetIndex.value, latestAddedSets.value)) {
        if (latestAddedCursor.value && (await loadLatestAddedSet())) {
            await goLatestAddedSet(latestAddedSetIndex.value + 1)
            return
        }
        await goLatestAddedSet(0)
        return
    }

    await goLatestAddedSet(latestAddedSetIndex.value + 1)
}

async function prevLatestAddedSet() {
    clearTimeout(latestAddedEndTimer)
    await goLatestAddedSet(
        latestAddedSetIndex.value === 0
            ? latestAddedSets.value.length - 1
            : latestAddedSetIndex.value - 1,
        { startAtEnd: true }
    )
}

function onLatestAddedReachEnd() {
    if (!latestAddedHasSlide.value) return
    clearTimeout(latestAddedEndTimer)
    latestAddedEndTimer = setTimeout(nextLatestAddedSet, SLIDE_WAIT_DELAY)
}

function onLatestAddedReachBeginning() {
    clearTimeout(latestAddedEndTimer)
}

const trendingSets = ref([])
const trendingCursor = ref(null)
const trendingSetIndex = ref(0)
const trendingSwiper = ref(null)
const trendingSwitching = ref(false)
const trendingHasSlid = ref(false)
const trendingCycleStarted = ref(false)
let trendingEndTimer = null
let trendingShortSetTimer = null

const currentTrendingMeta = computed(() => trendingSets.value[trendingSetIndex.value] || {})
const currentTrendingItems = computed(() => currentTrendingMeta.value.items || [])

const showTrendingPrev = computed(() => true)
const showTrendingNext = computed(() => true)
const showTrendingLoadMore = computed(() => false)

function clearTrendingTimers() {
    clearTimeout(trendingEndTimer)
    clearTimeout(trendingShortSetTimer)
}

function maybeAutoAdvanceTrendingShortSet() {
    clearTimeout(trendingShortSetTimer)

    if (!trendingCycleStarted.value) return

    const s = trendingSwiper.value
    if (!s) return

    const itemsLen = currentTrendingItems.value.length
    if (!itemsLen) return

    const spv = getSlidesPerView(s)

    if (itemsLen <= spv) {
        const autoplayDelay =
            typeof s.params?.autoplay?.delay === 'number'
                ? s.params.autoplay.delay
                : 4000

        trendingShortSetTimer = setTimeout(() => {
            nextTrendingSet()
        }, autoplayDelay + SLIDE_WAIT_DELAY)
    }
}

function onTrendingSwiper(swiper) {
    trendingSwiper.value = swiper
}

async function loadTrendingSet() {
    const res = await fetchFromApi(route('home'), {
        is_trending: true,
        per_page: 10,
        cursor: trendingCursor.value
    })

    if (res?.data?.length) {
        trendingSets.value.push({ items: res.data })
        trendingCursor.value = res.next_cursor ?? null
        return true
    }

    trendingCursor.value = null
    return false
}

async function goTrendingSet(index, { startAtEnd = false } = {}) {
    if (trendingSwitching.value) return

    clearTrendingTimers()

    trendingHasSlid.value = false
    trendingSwitching.value = true
    trendingSetIndex.value = index

    await nextTick()

    const s = trendingSwiper.value
    if (s) {
        const lastIndex = Math.max(currentTrendingItems.value.length - 1, 0)
        s.slideTo(startAtEnd ? lastIndex : 0, 0)
        s.autoplay?.stop()
        s.autoplay?.start()
    }

    trendingSwitching.value = false

    await nextTick()
    maybeAutoAdvanceTrendingShortSet()
}

async function nextTrendingSet() {
    trendingCycleStarted.value = true

    if (isLastSet(trendingSetIndex.value, trendingSets.value)) {
        if (trendingCursor.value && (await loadTrendingSet())) {
            await goTrendingSet(trendingSetIndex.value + 1)
            return
        }
        await goTrendingSet(0)
        return
    }

    await goTrendingSet(trendingSetIndex.value + 1)
}

async function prevTrendingSet() {
    trendingCycleStarted.value = true
    clearTrendingTimers()

    await goTrendingSet(
        trendingSetIndex.value === 0
            ? trendingSets.value.length - 1
            : trendingSetIndex.value - 1,
        { startAtEnd: true }
    )
}

function onTrendingReachEnd() {
    trendingCycleStarted.value = true

    if (!trendingHasSlid.value) return
    clearTimeout(trendingEndTimer)
    trendingEndTimer = setTimeout(nextTrendingSet, SLIDE_WAIT_DELAY)
}

function onTrendingReachBeginning() {
    clearTrendingTimers()
}

const populerUploads = ref([])
const populerCursor = ref(null)
const populerLoading = ref(false)
const populerLoadedOnce = ref(false)
const hasPopular = computed(() => Array.isArray(populerUploads.value) && populerUploads.value.length > 0)

const showPopularLoadMore = computed(
    () => populerLoadedOnce.value && !!populerCursor.value
)

async function loadMorePopular() {
    if (populerLoading.value) return
    populerLoading.value = true

    const res = await fetchFromApi(route('home'), {
        is_populer: true,
        per_page: 10,
        cursor: populerCursor.value
    })

    if (!populerLoadedOnce.value) populerLoadedOnce.value = true

    if (res?.data?.length) {
        populerUploads.value.push(...res.data)
        populerCursor.value = res.next_cursor ?? null
    } else {
        populerCursor.value = null
    }

    populerLoading.value = false
}

const latestReleaseUploads = ref([])
const latestReleaseCursor = ref(null)
const latestReleaseLoading = ref(false)
const latestReleaseLoadedOnce = ref(false)

const showLatestReleaseLoadMore = computed(
    () => latestReleaseLoadedOnce.value && !!latestReleaseCursor.value
)

async function loadMoreLatestRelease() {
    if (latestReleaseLoading.value) return
    latestReleaseLoading.value = true

    const res = await fetchFromApi(route('home'), {
        is_latest_release: true,
        per_page: 12,
        cursor: latestReleaseCursor.value
    })

    if (!latestReleaseLoadedOnce.value) latestReleaseLoadedOnce.value = true

    if (res?.data?.length) {
        latestReleaseUploads.value.push(...res.data)
        latestReleaseCursor.value = res.next_cursor ?? null
    } else {
        latestReleaseCursor.value = null
    }

    latestReleaseLoading.value = false
}

onMounted(async () => {
    await loadLatestAddedSet()
    await loadTrendingSet()
    await loadMorePopular()
    await loadMoreLatestRelease()
    await nextTick()
    pageReady.value = true
})
</script>

<style scoped>
.dynamic-page .swiper-pagination {
    position: static !important;
    text-align: center;
}

.dynamic-page .popular-scroll {
    max-height: calc(3 * 72px);
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: #cfd4da transparent;
}

.dynamic-page .popular-scroll::-webkit-scrollbar {
    width: 6px;
}

.dynamic-page.popular-scroll::-webkit-scrollbar-track {
    background: transparent;
}

.dynamic-page .popular-scroll::-webkit-scrollbar-thumb {
    background-color: #cfd4da;
    border-radius: 6px;
}

.dynamic-page .popular-scroll::-webkit-scrollbar-thumb:hover {
    background-color: #adb5bd;
}
</style>
