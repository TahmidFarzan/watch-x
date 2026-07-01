<script setup>
import { ref, computed, onMounted, nextTick } from 'vue'
import { fetchFromApi } from '@/composables/useSystemApi'

import UploadSingleItemCard2 from '@/components/page/upload/SingleItemCard2.vue'
import UploadSingleItemListItem from '@/components/page/upload/SingleItemListItem.vue'

import { Swiper, SwiperSlide } from 'swiper/vue'
import { Autoplay, Pagination } from 'swiper/modules'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faAngleDown, faAngleLeft, faAngleRight } from '@fortawesome/free-solid-svg-icons'
FontAwesomeLibrary.add(faAngleLeft, faAngleRight, faAngleDown)

import 'swiper/css'
import 'swiper/css/pagination'

const SLIDE_WAIT_DELAY = 1500
const modules = [Autoplay, Pagination]

const sets = ref([])
const cursor = ref(null)
const setIndex = ref(0)
const swiper = ref(null)
const switching = ref(false)
const hasSlid = ref(false)
let endTimer = null
const emit = defineEmits(['ready'])

const currentMeta = computed(
    () => sets.value[setIndex.value] || {}
)

const currentItems = computed(
    () => currentMeta.value.items || []
)

const popularItems = ref([])
const popularCursor = ref(null)
const popularLoading = ref(false)
const popularLoadedOnce = ref(false)

const hasPopular = computed(
    () => popularItems.value.length > 0
)

const showPopularLoadMore = computed(
    () => popularLoadedOnce.value && !!popularCursor.value
)

const onSwiper = s => {
    swiper.value = s
}

const loadSet = async () => {
    const res = await fetchFromApi(route('home'), {
        is_latest_added: true,
        per_page: 10,
        cursor: cursor.value
    })

    if (res?.data?.length) {
        sets.value.push({ items: res.data })
        cursor.value = res.next_cursor ?? null
        return true
    }

    cursor.value = null
    return false
}

const goSet = async (index, startAtEnd = false) => {
    if (switching.value) return

    hasSlid.value = false
    switching.value = true
    setIndex.value = index

    await nextTick()

    if (swiper.value) {
        const lastIndex = Math.max(currentItems.value.length - 1, 0)
        swiper.value.slideTo(startAtEnd ? lastIndex : 0, 0)
        swiper.value.autoplay?.stop()
        swiper.value.autoplay?.start()
    }

    switching.value = false
}

const nextSet = async () => {
    if (setIndex.value === sets.value.length - 1) {
        if (cursor.value && await loadSet()) {
            await goSet(setIndex.value + 1)
            return
        }
        await goSet(0)
        return
    }

    await goSet(setIndex.value + 1)
}

const prevSet = async () => {
    clearTimeout(endTimer)

    await goSet(
        setIndex.value === 0
            ? sets.value.length - 1
            : setIndex.value - 1,
        true
    )
}

const onReachEnd = () => {
    if (!hasSlid.value) return

    clearTimeout(endTimer)
    endTimer = setTimeout(nextSet, SLIDE_WAIT_DELAY)
}

const onReachBeginning = () => {
    clearTimeout(endTimer)
}

const loadMorePopular = async () => {
    if (popularLoading.value) return
    popularLoading.value = true

    const res = await fetchFromApi(route('home'), {
        is_populer: true,
        per_page: 10,
        cursor: popularCursor.value
    })

    if (!popularLoadedOnce.value) {
        popularLoadedOnce.value = true
    }

    if (res?.data?.length) {
        popularItems.value.push(...res.data)
        popularCursor.value = res.next_cursor ?? null
    } else {
        popularCursor.value = null
    }

    popularLoading.value = false
}

onMounted(async () => {
    await loadSet()
    await loadMorePopular()
    emit('ready')
})
</script>

<template>
    <section class="card home-section-card top-section-card">
        <div class="card-body">
            <div class="section-heading">
                <div>
                    <p class="section-kicker">Fresh queue</p>
                    <h2>Latest added</h2>
                </div>
                <span v-if="hasPopular" class="section-meta">Popular picks</span>
            </div>
            <div class="row g-3">

                <div :class="{
                    'col-md-8 col-lg-9': hasPopular,
                    'col-md-12 col-lg-12': !hasPopular
                }">
                    <div class="card shadow-sm h-100 latest-added-section">
                        <div class="card-body">
                            <Swiper :slides-per-view="1" :space-between="16"
                                :autoplay="{ delay: 3500, disableOnInteraction: false }"
                                :pagination="{ el: '.latest-pagination', clickable: true }" :modules="modules"
                                @swiper="onSwiper" @slideChange="hasSlid = true" @reachEnd="onReachEnd"
                                @reachBeginning="onReachBeginning">
                                <SwiperSlide v-for="upload in currentItems" :key="upload.id" class="p-1">
                                    <UploadSingleItemCard2 :upload="upload" />
                                </SwiperSlide>
                            </Swiper>

                            <div v-if="!currentItems.length" class="empty-state">
                                <h3>Nothing added yet</h3>
                                <p>New titles will appear here as soon as they are published.</p>
                            </div>

                            <div class="swiper-pagination latest-added-pagination mb-2"></div>

                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <button @click="prevSet" class="btn btn-primary btn-sm" type="button">
                                    <FontAwesomeIcon icon="angle-left" />
                                </button>

                                <span>Set {{ setIndex + 1 }}</span>

                                <button @click="nextSet" class="btn btn-primary btn-sm" type="button">
                                    <FontAwesomeIcon icon="angle-right" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>


                <div v-if="hasPopular" class="col-md-4 col-lg-3">
                    <div title="Popular" class="card shadow-sm h-100 popular-section">
                        <div class="card-body">
                            <ul class="list-group popular-scroll">
                                <li v-for="upload in popularItems" :key="upload.id" class="list-group-item p-1">
                                    <UploadSingleItemListItem :upload="upload" />
                                </li>
                            </ul>

                            <div class="text-center mt-2">
                                <button v-if="showPopularLoadMore" :disabled="popularLoading" @click="loadMorePopular"
                                    class="btn btn-primary btn-sm" type="button">
                                    <FontAwesomeIcon icon="angle-down" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.home-section-card,
.latest-added-section,
.popular-section {
    color: var(--cinema-text);
    background: var(--cinema-surface);
    border: 1px solid var(--cinema-border);
    border-radius: var(--cinema-radius);
    box-shadow: var(--cinema-shadow-card);
}

.section-heading {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 1rem;
    margin-bottom: 1rem;
}

.section-kicker {
    margin-bottom: 0.2rem;
    color: var(--cinema-gold);
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
}

.section-heading h2 {
    color: var(--cinema-text-strong);
    font-size: clamp(1.35rem, 3vw, 2rem);
    font-weight: 800;
    margin: 0;
}

.section-meta {
    color: var(--cinema-text-muted);
    font-size: 0.85rem;
}

.latest-added-section .swiper-pagination.latest-added-pagination {
    position: static !important;
    text-align: center;
}

.latest-added-section :deep(.swiper-pagination-bullet) {
    background: var(--cinema-swiper-bullet);
    opacity: 1;
}

.latest-added-section :deep(.swiper-pagination-bullet-active) {
    background: var(--cinema-swiper-bullet-active);
}

.popular-section .popular-scroll {
    max-height: calc(3 * 72px);
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: var(--cinema-scroll-thumb) transparent;
}

.popular-section .popular-scroll::-webkit-scrollbar {
    width: 6px;
}

.popular-section .popular-scroll::-webkit-scrollbar-track {
    background: transparent;
}

.popular-section .popular-scroll::-webkit-scrollbar-thumb {
    background-color: var(--cinema-scroll-thumb);
    border-radius: 6px;
}

.popular-section .popular-scroll::-webkit-scrollbar-thumb:hover {
    background-color: var(--cinema-scroll-thumb-hover);
}

.popular-section .list-group-item {
    background: transparent;
    border-color: var(--cinema-border);
}

.empty-state {
    color: var(--cinema-text-muted);
    text-align: center;
    padding: 42px 16px;
}

.empty-state h3 {
    color: var(--cinema-text);
    font-size: 1.1rem;
}
</style>
