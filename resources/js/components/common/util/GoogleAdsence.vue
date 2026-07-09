<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue'

import { fetchFromApi } from '@/composables/useSystemApi'
import { smartCacheKey,smartCacheTTL } from '@/composables/useApiSmartCache'
import { adTypes, adPositions } from '@/composables/useGoogleAdsence'

const {
    type,
    position,
} = defineProps({
    type: {
        type: String,
        default: adTypes.SECTION,
    },
    position: {
        type: String,
        default: adPositions.TOP,
    },
})

const ads = ref([])
const wrapperRef = ref(null)
const screenWidth = ref(window.innerWidth)

let observer = null
let adsLoaded = false

const isFullWidthResponsive = (ad) => {
    return ['1', 1, true, 'true', 'yes', 'on'].includes(ad?.use_full_width_responsive)
}

const getAdStyle = (ad) => {
    if (isFullWidthResponsive(ad)) {
        return 'display:block'
    }

    const width = screenWidth.value

    if (width < 576) {
        return 'display:inline-block;width:320px;height:100px'
    }

    if (width < 992) {
        return 'display:inline-block;width:468px;height:60px'
    }

    return 'display:inline-block;width:728px;height:90px'
}

const resizeHandler = () => {
    screenWidth.value = window.innerWidth
}

const fetchAds = async () => {
    const response = await fetchFromApi(
        route('site.google-adsences', {
            type,
            position,
        }),
        {},
        {
            key: `${smartCacheKey.API_LAYOUT_GOOGLE_ADSENCE}:${type}:${position}`,
            ttl: smartCacheTTL.GOOGLE_ADSENCE,
        }
    )

    const rows = Array.isArray(response)
        ? response
        : response?.data ?? response?.items ?? []

    ads.value = rows.filter((row) => {
        return row?.client_id && row?.slot_id
    })

    adsLoaded = false

    await nextTick()

    observeAds()
}


const loadAds = async () => {
    if (adsLoaded) return

    adsLoaded = true

    await nextTick()

    try {
        window.adsbygoogle = window.adsbygoogle || []

        ads.value.forEach(() => {
            window.adsbygoogle.push({})
        })
    } catch (error) {
        console.warn('Adsense error:', error)
    }
}

const observeAds = () => {
    if (observer) {
        observer.disconnect()
        observer = null
    }

    if (!wrapperRef.value) return

    observer = new IntersectionObserver((entries) => {
        if (!entries[0]?.isIntersecting) return

        loadAds()

        observer.disconnect()
        observer = null
    }, {
        rootMargin: '200px',
    })

    observer.observe(wrapperRef.value)
}

watch(
    () => [type, position],
    async () => {
        await fetchAds()
    }
)

onMounted(async () => {
    window.addEventListener('resize', resizeHandler)

    await fetchAds()
})

onBeforeUnmount(() => {
    window.removeEventListener('resize', resizeHandler)

    if (observer) {
        observer.disconnect()
        observer = null
    }
})
</script>

<template>
    <div ref="wrapperRef" class="ad-wrapper">
        <div class="ad-label">
            Ad
        </div>

        <div class="ad-inner">
            <ins v-for="ad in ads" :key="ad.id ?? `${ad.client_id}-${ad.slot_id}`" class="adsbygoogle"
                :style="getAdStyle(ad)" :data-ad-client="ad.client_id" :data-ad-slot="ad.slot_id"
                :data-ad-format="isFullWidthResponsive(ad) ? 'auto' : null"
                :data-full-width-responsive="isFullWidthResponsive(ad) ? 'true' : null"></ins>
        </div>
    </div>
</template>

<style scoped>
.ad-wrapper {
    border: 1px solid var(--cinema-border);
    padding: 14px;
    border-radius: var(--cinema-radius);
    background: var(--cinema-surface-faint);
    text-align: center;
    margin: var(--cinema-ad-space-y) auto;
    position: relative;
}

.ad-label {
    position: absolute;
    top: -8px;
    left: 12px;
    font-size: 11px;
    background: var(--cinema-bg);
    padding: 0 6px;
    color: var(--cinema-text-muted);
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.ad-inner {
    min-height: 90px;
}

.ad-inner :deep(.adsbygoogle) {
    margin-left: auto;
    margin-right: auto;
}

@media (max-width: 575px) {
    .ad-inner {
        min-height: 100px;
    }
}

@media (min-width: 576px) and (max-width: 991px) {
    .ad-inner {
        min-height: 60px;
    }
}
</style>
