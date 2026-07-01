<script setup>
import { ref, onMounted } from 'vue'
import { fetchFromApi } from '@/composables/useSystemApi'
import UploadSingleItemCard from '@/components/page/upload/SingleItemCard.vue'

import { Swiper, SwiperSlide } from 'swiper/vue'
import { Navigation, Autoplay } from 'swiper/modules'

import 'swiper/css'
import 'swiper/css/navigation'

const modules = [Navigation, Autoplay]

const items = ref([])
const cursor = ref(null)

const breakpoints = {
    0: {
        slidesPerView: 1
    },
    768: {
        slidesPerView: 2
    },
    1200: {
        slidesPerView: 3
    }
}

const loadMore = async () => {
    const res = await fetchFromApi(route('home'), {
        is_latest_release: true,
        per_page: 6,
        cursor: cursor.value
    })

    if (res?.data?.length) {
        items.value.push(...res.data)
        cursor.value = res.next_cursor ?? null
    }
}

onMounted(async () => {
    await loadMore()
})
</script>

<template>
    <div title="Latest" class="card shadow-sm">
        <div class="card-body">
            <Swiper :modules="modules" :slides-per-view="3" :space-between="16" :loop="true" :autoplay="{ delay: 4000 }"
                navigation :breakpoints="breakpoints" @reachEnd="loadMore">
                <SwiperSlide v-for="upload in items" :key="upload.id">
                    <UploadSingleItemCard :upload="upload" :showLatestReleaseBadge="false" />
                </SwiperSlide>
            </Swiper>
        </div>
    </div>
</template>
