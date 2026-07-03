<script setup>
import { ref, computed, watch, nextTick, onMounted } from 'vue'

import UploadSingleItemCard from '@/components/page/upload/SingleItemCard.vue'
import { Swiper, SwiperSlide } from 'swiper/vue'

import {
    Autoplay,
    Pagination,
    Navigation,
    EffectCoverflow
} from 'swiper/modules'

import 'swiper/css'
import 'swiper/css/pagination'
import 'swiper/css/navigation'
import 'swiper/css/effect-coverflow'

const modules = [Autoplay, Pagination, Navigation, EffectCoverflow]

const emit = defineEmits(['ready'])

const { trendingUploads } = defineProps({
    trendingUploads: {
        type: Object,
        required: true,
    }
})

const items = ref([])

watch(
    () => trendingUploads,
    (val) => {
        items.value = Array.isArray(val) ? val : []
    },
    { immediate: true, deep: true }
)

const hasItems = computed(() => items.value.length > 0)

onMounted(() => {
    emit('ready')
})
</script>

<template>
    <section class="card trending-section home-section-card">
        <div class="card-body">

            <div class="section-heading">
                <div>
                    <p class="section-kicker">Audience heat</p>
                    <h2>Trending now</h2>
                </div>
            </div>

            <Swiper :slides-per-view="4" :space-between="20" :loop="true" :autoplay="{
                delay: 1800,
                disableOnInteraction: false,
                pauseOnMouseEnter: true
            }" :navigation="true" :pagination="{ clickable: true }" :breakpoints="{
                0: { slidesPerView: 1 },
                768: { slidesPerView: 2 },
                992: { slidesPerView: 3 },
                1200: { slidesPerView: 4 }
            }" :effect="'coverflow'" :coverflowEffect="{
                    rotate: 25,
                    stretch: 0,
                    depth: 180,
                    modifier: 1,
                    slideShadows: true
                }" :modules="modules">
                <SwiperSlide v-for="upload in items" :key="upload.id" class="slide-item">
                    <UploadSingleItemCard :upload="upload" :showTrendingBadge="false" stableLayout />
                </SwiperSlide>
            </Swiper>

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
    min-height: 548px;
}

.trending-section :deep(.swiper) {
    min-height: 446px;
    padding-bottom: 34px;
}

.trending-section :deep(.swiper-wrapper) {
    align-items: stretch;
}

.trending-section :deep(.swiper-slide) {
    height: auto;
    display: flex;
}

.trending-section :deep(.swiper-slide > *) {
    width: 100%;
}

.section-heading {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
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

/* 3D EFFECT */
:deep(.swiper-slide) {
    transition: transform 0.4s ease;
}

:deep(.swiper-slide-active) {
    transform: scale(1.08);
    z-index: 3;
}

:deep(.swiper-slide-prev),
:deep(.swiper-slide-next) {
    transform: scale(0.92);
    opacity: 0.8;
}

@media (max-width: 767.98px) {
    .trending-section {
        min-height: 658px;
    }

    .trending-section :deep(.swiper) {
        min-height: 556px;
    }
}

@media (min-width: 768px) and (max-width: 991.98px) {
    .trending-section {
        min-height: 600px;
    }

    .trending-section :deep(.swiper) {
        min-height: 498px;
    }
}
</style>
