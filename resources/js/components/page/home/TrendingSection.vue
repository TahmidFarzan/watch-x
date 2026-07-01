<script setup>
import { ref, computed, onMounted, nextTick } from 'vue'
import { fetchFromApi } from '@/composables/useSystemApi'

import UploadSingleItemCard from '@/components/page/upload/SingleItemCard.vue'
import { Swiper, SwiperSlide } from 'swiper/vue'
import { Autoplay, Pagination } from 'swiper/modules'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faAngleDown, faAngleLeft, faAngleRight, } from '@fortawesome/free-solid-svg-icons'
FontAwesomeLibrary.add(faAngleLeft, faAngleRight)

import 'swiper/css'
import 'swiper/css/pagination'

const SLIDE_WAIT_DELAY = 1500
const modules = [Autoplay, Pagination]
const emit = defineEmits(['ready'])

const breakpoints = {
    768: { slidesPerView: 2 },
    1200: { slidesPerView: 3 }
}

const sets = ref([])
const cursor = ref(null)
const setIndex = ref(0)
const swiper = ref(null)
const switching = ref(false)
const hasSlid = ref(false)

let endTimer = null

const currentMeta = computed(
    () => sets.value[setIndex.value] || {}
)

const currentItems = computed(
    () => currentMeta.value.items || []
)


const onSwiper = s => {
    swiper.value = s
}

const loadSet = async () => {
    const res = await fetchFromApi(route('home'), {
        is_trending: true,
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

    scheduleNextIfCannotSlide()
    switching.value = false
}

const nextSet = async () => {
    if (switching.value) return

    const lastSetIndex = sets.value.length - 1

    if (setIndex.value >= lastSetIndex) {

        if (cursor.value) {
            const loaded = await loadSet()

            if (loaded) {
                await goSet(lastSetIndex + 1)
                return
            }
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

const scheduleNextIfCannotSlide = () => {
    clearTimeout(endTimer)

    if (!swiper.value) return

    const spv = Number(swiper.value.params?.slidesPerView) || 1
    const total = currentItems.value.length

    if (total <= spv) {
        endTimer = setTimeout(() => {
            nextSet()
        }, SLIDE_WAIT_DELAY)
    }
}

const onReachEnd = () => {
    if (!hasSlid.value) return

    clearTimeout(endTimer)
    endTimer = setTimeout(nextSet, SLIDE_WAIT_DELAY)
}

const onReachBeginning = () => {
    clearTimeout(endTimer)
}

onMounted(async () => {
    await loadSet()
    emit('ready')
})
</script>

<template>
    <section title="Trending" class="card trending-section home-section-card">
        <div class="card-body">
            <div class="section-heading">
                <div>
                    <p class="section-kicker">Audience heat</p>
                    <h2>Trending now</h2>
                </div>
                <span>Set {{ setIndex + 1 }}</span>
            </div>
            <Swiper :slides-per-view="1" :space-between="20" :autoplay="{ delay: 4000, disableOnInteraction: false }"
                :pagination="{ el: '.trending-pagination', clickable: true }" :breakpoints="breakpoints"
                :modules="modules" @swiper="onSwiper" @slideChange="hasSlid = true" @reachEnd="onReachEnd"
                @reachBeginning="onReachBeginning">
                <SwiperSlide v-for="upload in currentItems" :key="upload.id" class="p-1">
                    <UploadSingleItemCard :upload="upload" :showTrendingBadge="false" />
                </SwiperSlide>
            </Swiper>

            <div v-if="!currentItems.length" class="empty-state">
                <h3>No trending titles yet</h3>
                <p>Check back when the audience starts moving.</p>
            </div>

            <div class="swiper-pagination trending-pagination mb-2"></div>

            <div class="d-flex justify-content-between align-items-center mt-2">
                <button @click="prevSet" class="btn btn-primary btn-sm" type="button">
                    <FontAwesomeIcon icon="angle-left" />
                </button>

                <span class="d-none d-sm-inline">Browse sets</span>

                <button @click="nextSet" class="btn btn-primary btn-sm" type="button">
                    <FontAwesomeIcon icon="angle-right" />
                </button>
            </div>
        </div>
    </section>
</template>

<style scoped>
.trending-section {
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

.section-heading span {
    color: var(--cinema-text-muted);
    font-size: 0.85rem;
}

.trending-section .swiper-pagination.trending-pagination {
    position: static !important;
    text-align: center;
}

.trending-section :deep(.swiper-pagination-bullet) {
    background: var(--cinema-swiper-bullet);
    opacity: 1;
}

.trending-section :deep(.swiper-pagination-bullet-active) {
    background: var(--cinema-swiper-bullet-active);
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
