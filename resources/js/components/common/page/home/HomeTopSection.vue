<template>
    <BCard >
        <BRow class="g-3">
            <!-- Latest Added -->
            <BCol :md="hasPopular ? 8 : 12" :lg="hasPopular ? 9 : 12">
                <BCard class="h-100 latest-added-section">
                    <Swiper :slides-per-view="1" :space-between="16"
                        :autoplay="{ delay: 3500, disableOnInteraction: false }"
                        :pagination="{ el: '.latest-pagination', clickable: true }" :modules="modules"
                        @swiper="onSwiper" @slideChange="hasSlid = true" @reachEnd="onReachEnd"
                        @reachBeginning="onReachBeginning">
                        <SwiperSlide v-for="upload in currentItems" :key="upload.id" class="p-1">
                            <UploadSingleItemCard2 :upload="upload" />
                        </SwiperSlide>
                    </Swiper>

                    <div class="swiper-pagination latest-added-pagination mb-2"></div>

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
            </BCol>

            <!-- Popular -->
            <BCol v-if="hasPopular" md="4" lg="3">
                <BCard title="Popular" class="h-100 popular-section">
                    <BListGroup class="popular-scroll">
                        <BListGroupItem v-for="upload in popularItems" :key="upload.id" class="p-1">
                            <UploadSingleItemListItem :upload="upload" />
                        </BListGroupItem>
                    </BListGroup>

                    <div class="text-center mt-2">
                        <BButton v-if="showPopularLoadMore" size="sm" :disabled="popularLoading"
                            @click="loadMorePopular">
                            <FontAwesomeIcon icon="angle-down" />
                        </BButton>
                    </div>
                </BCard>
            </BCol>
        </BRow>
    </BCard>
</template>

<script setup>
import { ref, computed, onMounted, nextTick } from 'vue'
import { fetchFromApi } from '@/composables/useSystemApi'

import UploadSingleItemCard2 from '@/components/common/page/upload/UploadSingleItemCard2.vue'
import UploadSingleItemListItem from '@/components/common/page/upload/UploadSingleItemListItem.vue'

import { Swiper, SwiperSlide } from 'swiper/vue'
import { Autoplay, Pagination } from 'swiper/modules'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faAngleDown, faAngleLeft, faAngleRight} from '@fortawesome/free-solid-svg-icons'
FontAwesomeLibrary.add(faAngleLeft, faAngleRight, faAngleDown)

import 'swiper/css'
import 'swiper/css/pagination'

const SLIDE_WAIT_DELAY = 1500
const modules = [Autoplay, Pagination]

/* --------------------------------------------------------------------------
| Latest Added State
* -------------------------------------------------------------------------- */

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

/* --------------------------------------------------------------------------
| Popular State
* -------------------------------------------------------------------------- */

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

/* --------------------------------------------------------------------------
| Latest Added Logic
* -------------------------------------------------------------------------- */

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

/* --------------------------------------------------------------------------
| Popular Logic
* -------------------------------------------------------------------------- */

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

<style scoped>
.latest-added-section .swiper-pagination.latest-added-pagination {
    position: static !important;
    text-align: center;
}

.popular-section .popular-scroll {
    max-height: calc(3 * 72px);
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: #cfd4da transparent;
}

.popular-section .popular-scroll::-webkit-scrollbar {
    width: 6px;
}

.popular-section .popular-scroll::-webkit-scrollbar-track {
    background: transparent;
}

.popular-section .popular-scroll::-webkit-scrollbar-thumb {
    background-color: #cfd4da;
    border-radius: 6px;
}

.popular-section .popular-scroll::-webkit-scrollbar-thumb:hover {
    background-color: #adb5bd;
}
</style>
