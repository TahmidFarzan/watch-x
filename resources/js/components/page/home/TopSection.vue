<script setup>
import { ref, computed, watch, nextTick, onMounted } from 'vue'

import UploadSingleItemCard2 from '@/components/page/upload/SingleItemCard2.vue'
import UploadSingleItemListItem from '@/components/page/upload/SingleItemListItem.vue'

import { Swiper, SwiperSlide } from 'swiper/vue'
import { Autoplay, Pagination } from 'swiper/modules'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library } from '@fortawesome/fontawesome-svg-core'
import { faAngleLeft, faAngleRight } from '@fortawesome/free-solid-svg-icons'

library.add(faAngleLeft, faAngleRight)

import 'swiper/css'
import 'swiper/css/pagination'

const modules = [Autoplay, Pagination]

const emit = defineEmits(['ready'])

const { latestAddedUploads, popularUploads } = defineProps({
    popularUploads: {
        type: Object,
        required: true,
    },
    latestAddedUploads: {
        type: Object,
        required: true,
    },
})

const latestItems = ref([])
const popularItems = ref([])
const latestSwiper = ref(null)

watch(
    () => latestAddedUploads,
    (val) => {
        latestItems.value = Array.isArray(val) ? val : []
    },
    { immediate: true, deep: true }
)

watch(
    () => popularUploads,
    (val) => {
        popularItems.value = Array.isArray(val) ? val : []
    },
    { immediate: true, deep: true }
)

const hasPopular = computed(() => popularItems.value.length > 0)
const canSlideLatest = computed(() => latestItems.value.length > 1)

const onLatestSwiper = (swiper) => {
    latestSwiper.value = swiper
}

const restartLatestSlider = async () => {
    await nextTick()
    if (!latestSwiper.value) return
    latestSwiper.value.update()

    if (canSlideLatest.value) {
        latestSwiper.value.autoplay?.stop()
        latestSwiper.value.autoplay?.start()
    }
}

const slidePrev = () => {
    latestSwiper.value?.slidePrev()
}

const slideNext = () => {
    latestSwiper.value?.slideNext()
}

onMounted(async () => {
    await restartLatestSlider()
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

                            <div class="latest-slider-shell">
                                <Swiper :slides-per-view="1" :slides-per-group="1" :space-between="16"
                                    :rewind="canSlideLatest" :loop="false" :autoplay="canSlideLatest ? {
                                        delay: 3500,
                                        disableOnInteraction: false,
                                        pauseOnMouseEnter: true
                                    } : false" :pagination="{
                                        el: '.latest-added-pagination',
                                        clickable: true
                                    }" :breakpoints="{
                                        0: {
                                            slidesPerView: 1,
                                            slidesPerGroup: 1,
                                            spaceBetween: 14
                                        },
                                        992: {
                                            slidesPerView: 2,
                                            slidesPerGroup: 2,
                                            spaceBetween: 18
                                        }
                                    }" :modules="modules" @swiper="onLatestSwiper">
                                    <SwiperSlide v-for="upload in latestItems" :key="upload.id" class="latest-slide">
                                        <div class="latest-slide-card">
                                            <UploadSingleItemCard2 :upload="upload" stableLayout imageLoading="eager"
                                                imageFetchPriority="high" />
                                        </div>
                                    </SwiperSlide>
                                </Swiper>
                            </div>

                            <div v-if="!latestItems.length" class="empty-state">
                                <h3>Nothing added yet</h3>
                                <p>New titles will appear here as soon as they are published.</p>
                            </div>

                            <div class="latest-slider-control">
                                <button @click="slidePrev" :disabled="!canSlideLatest"
                                    class="btn btn-primary btn-sm slider-arrow-btn" type="button">
                                    <FontAwesomeIcon icon="angle-left" />
                                </button>

                                <div class="swiper-pagination latest-added-pagination"></div>

                                <button @click="slideNext" :disabled="!canSlideLatest"
                                    class="btn btn-primary btn-sm slider-arrow-btn" type="button">
                                    <FontAwesomeIcon icon="angle-right" />
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

                <div v-if="hasPopular" class="col-md-4 col-lg-3">
                    <div class="card shadow-sm h-100 popular-section">
                        <div class="card-body">

                            <ul class="list-group popular-scroll">
                                <li v-for="upload in popularItems" :key="upload.id" class="list-group-item p-1">
                                    <UploadSingleItemListItem :upload="upload" />
                                </li>
                            </ul>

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

.top-section-card {
    min-height: 430px;
}

.top-section-card > .card-body {
    min-height: 428px;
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

.latest-slider-shell {
    position: relative;
    overflow: hidden;
    border-radius: calc(var(--cinema-radius) - 2px);
    min-height: 278px;
}

.latest-slider-shell :deep(.swiper) {
    width: 100%;
    min-height: 278px;
    padding: 2px 2px 10px;
}

.latest-slider-shell :deep(.swiper-wrapper) {
    align-items: stretch;
}

.latest-slide {
    height: auto;
    display: flex;
}

.latest-slide-card {
    width: 100%;
    height: 100%;
    display: flex;
    transform: translateY(0);
    transition: transform 0.28s ease, filter 0.28s ease;
}

.latest-slide-card>* {
    width: 100%;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.latest-slide-card:hover {
    transform: translateY(-4px);
    filter: brightness(1.04);
}

.latest-slider-control {
    display: grid;
    grid-template-columns: 36px 1fr 36px;
    align-items: center;
    gap: 0.75rem;
    margin-top: 0.85rem;
}

.slider-arrow-btn {
    width: 36px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.latest-slider-control .latest-added-pagination {
    position: static !important;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 18px;
    line-height: 1;
}

.latest-added-section :deep(.swiper-pagination-bullet) {
    background: var(--cinema-swiper-bullet);
    opacity: 1;
}

.latest-added-section :deep(.swiper-pagination-bullet-active) {
    background: var(--cinema-swiper-bullet-active);
}

.popular-section .popular-scroll {
    min-height: calc(3 * 72px);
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

@media (max-width: 991.98px) {
    .top-section-card,
    .top-section-card > .card-body {
        min-height: 0;
    }

    .latest-slider-control {
        grid-template-columns: 34px 1fr 34px;
    }

    .slider-arrow-btn {
        width: 34px;
        height: 31px;
    }
}

@media (max-width: 767.98px) {
    .latest-slider-shell,
    .latest-slider-shell :deep(.swiper) {
        min-height: 610px;
    }
}
</style>
