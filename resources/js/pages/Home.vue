<template>
    <Head title="Home" />

    <BRow class="g-3">

        <BCol md="12">
            <BRow class="g-3">

                <BCol md="8" lg="9">
                    <Swiper
                        :slides-per-view="1"
                        :space-between="16"
                        :autoplay="{ delay: 3500, disableOnInteraction: false }"
                        :pagination="{ clickable: true }"
                        :breakpoints="sliderBreakpoints"
                        modules="[Autoplay, Pagination]"
                        @swiper="latestSwiper = $event"
                        @reachEnd="onLatestReachEnd"
                    >
                        <SwiperSlide
                            v-for="upload in currentLatestSet"
                            :key="upload.id"
                        >
                            <SingleItemCard2 :upload="upload" />
                        </SwiperSlide>
                    </Swiper>

                    <div class="d-flex justify-content-between mt-2">
                        <BButton size="sm" @click="prevLatestSet">Prev</BButton>
                        <span>Set {{ latestSetIndex + 1 }}</span>
                        <BButton size="sm" @click="nextLatestSet">Next</BButton>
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
                    :pagination="{ clickable: true }"
                    :breakpoints="sliderBreakpoints"
                    modules="[Autoplay, Pagination]"
                    @swiper="trendingSwiper = $event"
                    @reachEnd="onTrendingReachEnd"
                >
                    <SwiperSlide
                        v-for="upload in currentTrendingSet"
                        :key="upload.id"
                    >
                        <SingleItemCard :upload="upload" />
                    </SwiperSlide>
                </Swiper>

                <div class="d-flex justify-content-between mt-2">
                    <BButton size="sm" @click="prevTrendingSet">Prev</BButton>
                    <span>Set {{ trendingSetIndex + 1 }}</span>
                    <BButton size="sm" @click="nextTrendingSet">Next</BButton>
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

const sliderBreakpoints = {
    768: { slidesPerView: 2 },
    1200: { slidesPerView: 3 }
}

/* ---------- LATEST ADDED (DATASETS) ---------- */
const latestSets = ref([])
const latestCursor = ref(null)
const latestSetIndex = ref(0)
const latestSwiper = ref(null)

const currentLatestSet = computed(
    () => latestSets.value[latestSetIndex.value] || []
)

async function loadLatestSet() {
    const res = await fetchFromApi(route('home'), {
        is_latest_added: true,
        per_page: 10,
        cursor: latestCursor.value
    })

    if (res?.data?.length) {
        latestSets.value.push(res.data)
        latestCursor.value = res.next_cursor
    }
}

async function onLatestReachEnd() {
    if (latestSetIndex.value === latestSets.value.length - 1) {
        await loadLatestSet()
    }
    nextLatestSet()
}

function nextLatestSet() {
    if (latestSetIndex.value < latestSets.value.length - 1) {
        latestSetIndex.value++
        resetLatestSwiper()
    }
}

function prevLatestSet() {
    if (latestSetIndex.value > 0) {
        latestSetIndex.value--
        resetLatestSwiper()
    }
}

function resetLatestSwiper() {
    nextTick(() => {
        latestSwiper.value.slideTo(0, 0)
        latestSwiper.value.autoplay.stop()
        latestSwiper.value.autoplay.start()
    })
}

/* ---------- TRENDING (DATASETS) ---------- */
const trendingSets = ref([])
const trendingCursor = ref(null)
const trendingSetIndex = ref(0)
const trendingSwiper = ref(null)

const currentTrendingSet = computed(
    () => trendingSets.value[trendingSetIndex.value] || []
)

async function loadTrendingSet() {
    const res = await fetchFromApi(route('home'), {
        is_trending: true,
        per_page: 10,
        cursor: trendingCursor.value
    })

    if (res?.data?.length) {
        trendingSets.value.push(res.data)
        trendingCursor.value = res.next_cursor
    }
}

async function onTrendingReachEnd() {
    if (trendingSetIndex.value === trendingSets.value.length - 1) {
        await loadTrendingSet()
    }
    nextTrendingSet()
}

function nextTrendingSet() {
    if (trendingSetIndex.value < trendingSets.value.length - 1) {
        trendingSetIndex.value++
        resetTrendingSwiper()
    }
}

function prevTrendingSet() {
    if (trendingSetIndex.value > 0) {
        trendingSetIndex.value--
        resetTrendingSwiper()
    }
}

function resetTrendingSwiper() {
    nextTick(() => {
        trendingSwiper.value.slideTo(0, 0)
        trendingSwiper.value.autoplay.stop()
        trendingSwiper.value.autoplay.start()
    })
}

/* ---------- POPULAR ---------- */
const populerUploads = ref([])
const populerCursor = ref(null)
const populerLoading = ref(false)

async function loadMorePopular() {
    if (populerLoading.value) return
    populerLoading.value = true

    const res = await fetchFromApi(route('home'), {
        is_populer: true,
        per_page: 10,
        cursor: populerCursor.value
    })

    if (res?.data?.length) {
        populerUploads.value.push(...res.data)
        populerCursor.value = res.next_cursor
    }

    populerLoading.value = false
}

/* ---------- LATEST RELEASE ---------- */
const latestReleaseUploads = ref([])
const latestReleaseCursor = ref(null)
const latestReleaseLoading = ref(false)

async function loadMoreLatestRelease() {
    if (latestReleaseLoading.value) return
    latestReleaseLoading.value = true

    const res = await fetchFromApi(route('home'), {
        is_latest_release: true,
        per_page: 12,
        cursor: latestReleaseCursor.value
    })

    if (res?.data?.length) {
        latestReleaseUploads.value.push(...res.data)
        latestReleaseCursor.value = res.next_cursor
    }

    latestReleaseLoading.value = false
}

onMounted(async () => {
    await loadLatestSet()
    await loadTrendingSet()
    await loadMorePopular()
    await loadMoreLatestRelease()
    await nextTick()
    pageReady.value = true
})
</script>
