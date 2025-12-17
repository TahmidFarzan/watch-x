<template>
    <Head title="Home" />

    <div class="dynamic-page">
        <BRow class="g-3">
            <BCol md="12">
                <BRow class="g-3">
                    <BCol md="8" lg="9">
                        <Swiper
                            :slides-per-view="1"
                            :space-between="16"
                            :autoplay="{ delay: 3500, disableOnInteraction: false }"
                            :pagination="{ el: '.latest-pagination', clickable: true }"
                            :modules="[Autoplay, Pagination]"
                            @swiper="onLatestSwiper"
                            @slideChange="latestHasSlid = true"
                            @reachEnd="onLatestReachEnd"
                            @reachBeginning="onLatestReachBeginning"
                        >
                            <SwiperSlide
                                v-for="upload in currentLatestItems"
                                :key="upload.id"
                            >
                                <SingleItemCard2 :upload="upload" />
                            </SwiperSlide>
                        </Swiper>

                        <div class="swiper-pagination latest-pagination mb-2"></div>

                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <div>
                                <BButton
                                    v-if="showLatestPrev"
                                    size="sm"
                                    @click="prevLatestSet"
                                >
                                    Prev
                                </BButton>
                            </div>

                            <span>Set {{ latestSetIndex + 1 }}</span>

                            <div>
                                <BButton
                                    v-if="showLatestNext"
                                    size="sm"
                                    @click="nextLatestSet"
                                >
                                    Next
                                </BButton>

                                <BButton
                                    v-else-if="showLatestLoadMore"
                                    size="sm"
                                    variant="outline-primary"
                                    @click="nextLatestSet"
                                >
                                    Load More
                                </BButton>
                            </div>
                        </div>
                    </BCol>

                    <BCol md="4" lg="3">
                        <BListGroup>
                            <BListGroupItem
                                v-for="upload in populerUploads"
                                :key="upload.id"
                            >
                                {{ upload.name }}
                            </BListGroupItem>
                        </BListGroup>

                        <div class="text-center mt-2">
                            <BButton
                                v-if="showPopularLoadMore"
                                size="sm"
                                :disabled="populerLoading"
                                @click="loadMorePopular"
                            >
                                Load More
                            </BButton>
                        </div>
                    </BCol>
                </BRow>
            </BCol>

            <BCol md="12">
                <BCard title="Trending">
                    <Swiper
                        :slides-per-view="1"
                        :space-between="20"
                        :autoplay="{ delay: 4000, disableOnInteraction: false }"
                        :pagination="{ el: '.trending-pagination', clickable: true }"
                        :breakpoints="sliderBreakpoints"
                        :modules="[Autoplay, Pagination]"
                        @swiper="onTrendingSwiper"
                        @slideChange="trendingHasSlid = true"
                        @reachEnd="onTrendingReachEnd"
                        @reachBeginning="onTrendingReachBeginning"
                    >
                        <SwiperSlide
                            v-for="upload in currentTrendingItems"
                            :key="upload.id"
                        >
                            <SingleItemCard :upload="upload" />
                        </SwiperSlide>
                    </Swiper>

                    <div class="swiper-pagination trending-pagination mb-2"></div>

                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <div>
                            <BButton
                                v-if="showTrendingPrev"
                                size="sm"
                                @click="prevTrendingSet"
                            >
                                Prev
                            </BButton>
                        </div>

                        <span>Set {{ trendingSetIndex + 1 }}</span>

                        <div>
                            <BButton
                                v-if="showTrendingNext"
                                size="sm"
                                @click="nextTrendingSet"
                            >
                                Next
                            </BButton>

                            <BButton
                                v-else-if="showTrendingLoadMore"
                                size="sm"
                                variant="outline-primary"
                                @click="nextTrendingSet"
                            >
                                Load More
                            </BButton>
                        </div>
                    </div>
                </BCard>
            </BCol>

            <BCol md="12">
                <BCard title="Latest">
                    <BRow class="g-3" cols="1" cols-md="2" cols-lg="3">
                        <BCol
                            v-for="upload in latestReleaseUploads"
                            :key="upload.id"
                        >
                            <SingleItemCard :upload="upload" />
                        </BCol>
                    </BRow>

                    <div class="text-center mt-3">
                        <BButton
                            v-if="showLatestReleaseLoadMore"
                            size="sm"
                            :disabled="latestReleaseLoading"
                            @click="loadMoreLatestRelease"
                        >
                            Load More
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

import { Head } from '@inertiajs/vue3'
import { ref, computed, onMounted, nextTick, inject } from 'vue'
import { fetchFromApi } from '@/composables/useSystemApi'

import { Swiper, SwiperSlide } from 'swiper/vue'
import { Autoplay, Pagination } from 'swiper/modules'
import 'swiper/css'
import 'swiper/css/pagination'

defineOptions({ layout: Layout })

const pageReady = inject('pageReady')

const SLIDE_WAIT_DELAY = 1500

const sliderBreakpoints = {
    768: { slidesPerView: 2 },
    1200: { slidesPerView: 3 }
}

/* ===================== LATEST (Slider 1) ===================== */

const latestSets = ref([])
const latestCursor = ref(null)
const latestSetIndex = ref(0)
const latestSwiper = ref(null)
const latestSwitching = ref(false)
const latestHasSlid = ref(false)
let latestEndTimer = null

const currentLatestMeta = computed(() => latestSets.value[latestSetIndex.value] || {})
const currentLatestItems = computed(() => currentLatestMeta.value.items || [])

const showLatestPrev = computed(() => !!currentLatestMeta.value.prev_cursor)
const showLatestNext = computed(() => !!currentLatestMeta.value.next_cursor)
const showLatestLoadMore = computed(() => !currentLatestMeta.value.next_cursor && !!latestCursor.value)

function onLatestSwiper(swiper) {
    latestSwiper.value = swiper
}

async function loadLatestSet() {
    const res = await fetchFromApi(route('home'), {
        is_latest_added: true,
        per_page: 10,
        cursor: latestCursor.value
    })

    if (res?.data?.length) {
        latestSets.value.push({
            items: res.data,
            prev_cursor: res.prev_cursor ?? null,
            next_cursor: res.next_cursor ?? null
        })
        latestCursor.value = res.next_cursor ?? null
        return true
    }

    latestCursor.value = null
    return false
}

async function goLatestSet(index, { startAtEnd = false } = {}) {
    if (latestSwitching.value) return

    latestHasSlid.value = false
    latestSwitching.value = true
    latestSetIndex.value = index

    await nextTick()

    const s = latestSwiper.value
    if (s) {
        const lastIndex = Math.max(currentLatestItems.value.length - 1, 0)
        s.slideTo(startAtEnd ? lastIndex : 0, 0)
        s.autoplay?.stop()
        s.autoplay?.start()
    }

    await nextTick()
    latestSwitching.value = false
}

async function nextLatestSet() {
    if (latestSwitching.value) return

    if (latestSetIndex.value === latestSets.value.length - 1) {
        if (!latestCursor.value) return
        const loaded = await loadLatestSet()
        if (!loaded) return
    }

    if (latestSetIndex.value < latestSets.value.length - 1) {
        await goLatestSet(latestSetIndex.value + 1, { startAtEnd: false })
    }
}

async function prevLatestSet() {
    clearTimeout(latestEndTimer)
    if (latestSwitching.value) return

    if (latestSetIndex.value > 0) {
        await goLatestSet(latestSetIndex.value - 1, { startAtEnd: true })
    }
}

function onLatestReachEnd() {
    if (!latestHasSlid.value) return
    if (latestSwitching.value) return

    clearTimeout(latestEndTimer)

    latestEndTimer = setTimeout(() => {
        nextLatestSet()
    }, SLIDE_WAIT_DELAY)
}

function onLatestReachBeginning() {
    clearTimeout(latestEndTimer)
    prevLatestSet()
}

/* ===================== TRENDING (Slider 2) ===================== */

const trendingSets = ref([])
const trendingCursor = ref(null)
const trendingSetIndex = ref(0)
const trendingSwiper = ref(null)
const trendingSwitching = ref(false)
const trendingHasSlid = ref(false)
let trendingEndTimer = null

const currentTrendingMeta = computed(() => trendingSets.value[trendingSetIndex.value] || {})
const currentTrendingItems = computed(() => currentTrendingMeta.value.items || [])

const showTrendingPrev = computed(() => !!currentTrendingMeta.value.prev_cursor)
const showTrendingNext = computed(() => !!currentTrendingMeta.value.next_cursor)
const showTrendingLoadMore = computed(() => !currentTrendingMeta.value.next_cursor && !!trendingCursor.value)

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
        trendingSets.value.push({
            items: res.data,
            prev_cursor: res.prev_cursor ?? null,
            next_cursor: res.next_cursor ?? null
        })
        trendingCursor.value = res.next_cursor ?? null
        return true
    }

    trendingCursor.value = null
    return false
}

async function goTrendingSet(index, { startAtEnd = false } = {}) {
    if (trendingSwitching.value) return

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

    await nextTick()
    trendingSwitching.value = false
}

async function nextTrendingSet() {
    if (trendingSwitching.value) return

    if (trendingSetIndex.value === trendingSets.value.length - 1) {
        if (!trendingCursor.value) return
        const loaded = await loadTrendingSet()
        if (!loaded) return
    }

    if (trendingSetIndex.value < trendingSets.value.length - 1) {
        await goTrendingSet(trendingSetIndex.value + 1, { startAtEnd: false })
    }
}

async function prevTrendingSet() {
    clearTimeout(trendingEndTimer)
    if (trendingSwitching.value) return

    if (trendingSetIndex.value > 0) {
        await goTrendingSet(trendingSetIndex.value - 1, { startAtEnd: true })
    }
}

function onTrendingReachEnd() {
    if (!trendingHasSlid.value) return
    if (trendingSwitching.value) return

    clearTimeout(trendingEndTimer)

    trendingEndTimer = setTimeout(() => {
        nextTrendingSet()
    }, SLIDE_WAIT_DELAY)
}

function onTrendingReachBeginning() {
    clearTimeout(trendingEndTimer)
    prevTrendingSet()
}

/* ===================== POPULAR (Right list) ===================== */

const populerUploads = ref([])
const populerCursor = ref(null)
const populerLoading = ref(false)
const populerLoadedOnce = ref(false)

const showPopularLoadMore = computed(() => populerLoadedOnce.value && !!populerCursor.value)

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

/* ===================== LATEST RELEASE (Section 3 grid) ===================== */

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

/* ===================== MOUNT ===================== */

onMounted(async () => {
    await loadLatestSet()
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
</style>
