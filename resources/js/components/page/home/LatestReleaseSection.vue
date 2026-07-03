<script setup>
import { ref, computed, watch, onMounted } from 'vue'

import UploadSingleItemCard from '@/components/page/upload/SingleItemCard.vue'

import { Swiper, SwiperSlide } from 'swiper/vue'
import { Navigation, Autoplay } from 'swiper/modules'

import 'swiper/css'
import 'swiper/css/navigation'

const modules = [Navigation, Autoplay]

const emit = defineEmits(['ready'])

const { latestReleaseUploads } = defineProps({
    latestReleaseUploads: {
        type: Object,
        required: true,
    }
})

const items = ref([])
const loading = ref(false)

watch(
    () => latestReleaseUploads,
    (val) => {
        items.value = Array.isArray(val) ? val : []
    },
    { immediate: true, deep: true }
)
const breakpoints = {
    0: { slidesPerView: 1 },
    768: { slidesPerView: 2 },
    992: { slidesPerView: 3 },
    1200: { slidesPerView: 4 }
}

const hasItems = computed(() => items.value.length > 0)

onMounted(() => {
    emit('ready')
})
</script>
<template>
    <section title="Latest" class="card home-section-card latest-release-section">
        <div class="card-body">

            <div class="section-heading">
                <p class="section-kicker">Recently released</p>
                <h2>Latest releases</h2>
            </div>

            <Swiper :modules="modules" :slides-per-view="4" :space-between="16" :loop="true" :autoplay="{ delay: 4000 }"
                navigation :breakpoints="breakpoints">
                <SwiperSlide v-for="upload in items" :key="upload.id">
                    <UploadSingleItemCard :upload="upload" :showLatestReleaseBadge="false" stableLayout />
                </SwiperSlide>
            </Swiper>

            <div v-if="!items.length" class="empty-state">
                <h3>No latest releases yet</h3>
                <p>Release cards will show up here shortly.</p>
            </div>

        </div>
    </section>
</template>

<style scoped>
.latest-release-section {
    color: var(--cinema-text);
    background: var(--cinema-surface);
    border: 1px solid var(--cinema-border);
    border-radius: var(--cinema-radius);
    box-shadow: var(--cinema-shadow-card);
    min-height: 548px;
}

.latest-release-section :deep(.swiper) {
    min-height: 446px;
}

.latest-release-section :deep(.swiper-wrapper) {
    align-items: stretch;
}

.latest-release-section :deep(.swiper-slide) {
    height: auto;
    display: flex;
}

.latest-release-section :deep(.swiper-slide > *) {
    width: 100%;
}

.latest-release-section :deep(.swiper-button-prev),
.latest-release-section :deep(.swiper-button-next) {
    color: var(--cinema-text-strong);
}

.section-heading {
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

.empty-state {
    color: var(--cinema-text-muted);
    text-align: center;
    padding: 42px 16px;
}

.empty-state h3 {
    color: var(--cinema-text);
    font-size: 1.1rem;
}

@media (max-width: 767.98px) {
    .latest-release-section {
        min-height: 658px;
    }

    .latest-release-section :deep(.swiper) {
        min-height: 556px;
    }
}

@media (min-width: 768px) and (max-width: 991.98px) {
    .latest-release-section {
        min-height: 600px;
    }

    .latest-release-section :deep(.swiper) {
        min-height: 498px;
    }
}
</style>
