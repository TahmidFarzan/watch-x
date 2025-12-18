<template>
    <BCard title="Trending" class="trending-section">
        <Swiper :slides-per-view="1" :space-between="20" :autoplay="{ delay: 4000, disableOnInteraction: false }"
            :pagination="{ el: '.trending-pagination', clickable: true }" :breakpoints="breakpoints" :modules="modules"
            @swiper="onSwiper" @slideChange="hasSlid = true" @reachEnd="onReachEnd" @reachBeginning="onReachBeginning">
            <SwiperSlide v-for="upload in currentItems" :key="upload.id" class="p-1">
                <UploadSingleItemCard :upload="upload" :showTrendingBadge="false" />
            </SwiperSlide>
        </Swiper>

        <div class="swiper-pagination trending-pagination mb-2"></div>

        <div class="d-flex justify-content-between align-items-center mt-2">
            <BButton size="sm" @click="prevSet">
                <FontAwesomeIcon icon="angle-left" />
            </BButton>

            <span>Set {{ setIndex + 1 }}</span>

            <BButton size="sm" @click="nextSet">
                <FontAwesomeIcon icon="angle-right" />
            </BButton>
        </div>
    </BCard>
</template>

<script setup>
import { ref, computed, onMounted, nextTick } from 'vue'
import { fetchFromApi } from '@/composables/useSystemApi'

import UploadSingleItemCard from '@/components/common/page/upload/UploadSingleItemCard.vue'
import { Swiper, SwiperSlide } from 'swiper/vue'
import { Autoplay, Pagination } from 'swiper/modules'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faAngleDown, faAngleLeft, faAngleRight,} from '@fortawesome/free-solid-svg-icons'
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

/* --------------------------------------------------------------------------
| State
* -------------------------------------------------------------------------- */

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

/* --------------------------------------------------------------------------
| Logic
* -------------------------------------------------------------------------- */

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

/* --------------------------------------------------------------------------
| Init
* -------------------------------------------------------------------------- */

onMounted(async () => {
    await loadSet()
    emit('ready')
})
</script>

<style scoped>
.trending-section .swiper-pagination.trending-pagination {
    position: static !important;
    text-align: center;
}
</style>
