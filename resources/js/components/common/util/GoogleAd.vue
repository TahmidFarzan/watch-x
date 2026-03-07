<template>
    <div v-if="visible && !isBackOffice" class="ad-wrapper">

        <div class="ad-label">
            Ad
        </div>

        <div class="ad-inner">
            <ins ref="adRef" class="adsbygoogle" :style="computedStyle" :data-ad-client="computedClient"
                :data-ad-slot="computedSlot"></ins>
        </div>

    </div>
</template>

<script setup>
import { onMounted, onBeforeUnmount, nextTick, computed, watch, ref } from 'vue'
import { usePage } from '@inertiajs/vue3'

const page = usePage()

const props = defineProps({
    adSlot: { type: String, default: '' }
})

const adRef = ref(null)
const visible = ref(true)

let observer = null

const appEnv = import.meta.env.VITE_APP_ENV
const appDebug = import.meta.env.VITE_APP_DEBUG === 'true'

const testClientId = import.meta.env.VITE_GOOGLE_AD_TEST_CLIENT_ID
const testSlot = import.meta.env.VITE_GOOGLE_AD_TEST_AD_SLOT
const clientId = import.meta.env.VITE_GOOGLE_AD_CLIENT_ID

const isBackOffice = computed(() => {
    return page.url.includes('/back-office/')
})

const useTestAd =
    (appEnv === 'local') ||
    appDebug ||
    (testSlot === props.adSlot)

const screenWidth = ref(window.innerWidth)

const resizeHandler = () => {
    screenWidth.value = window.innerWidth
}

onMounted(() => {
    window.addEventListener('resize', resizeHandler)
})

onBeforeUnmount(() => {

    window.removeEventListener('resize', resizeHandler)

    if (observer) observer.disconnect()

})

const computedClient = computed(() =>
    useTestAd ? testClientId : clientId
)

const computedSlot = computed(() =>
    useTestAd ? testSlot : props.adSlot
)

const computedStyle = computed(() => {

    const w = screenWidth.value

    if (w < 576) {
        return 'display:inline-block;width:320px;height:100px'
    }

    if (w < 992) {
        return 'display:inline-block;width:468px;height:60px'
    }

    return 'display:inline-block;width:728px;height:90px'
})


const loadAd = async () => {

    if (isBackOffice.value) return

    await nextTick()

    try {

        if (window.adsbygoogle && window.adsbygoogle.push) {
            window.adsbygoogle.push({})
        }

    } catch (e) {
        console.warn('Adsense error:', e)
    }

    setTimeout(() => {

        if (adRef.value && adRef.value.innerHTML.trim() === '') {
            visible.value = false
        }

    }, 3500)

}


onMounted(() => {

    if (isBackOffice.value) {
        visible.value = false
        return
    }

    observer = new IntersectionObserver((entries) => {

        if (entries[0].isIntersecting) {

            loadAd()

            observer.disconnect()

        }

    }, {
        rootMargin: '200px'
    })

    if (adRef.value) {
        observer.observe(adRef.value)
    }

})


watch(() => page.url, (newUrl) => {

    if (newUrl.includes('/back-office/')) {
        visible.value = false
        return
    }

    visible.value = true
    loadAd()

})
</script>

<style scoped>
.ad-wrapper {
    border: 1px solid #e5e7eb;
    padding: 14px;
    border-radius: 8px;
    background: #fafafa;
    text-align: center;
    margin: 24px auto;
    position: relative;
}

.ad-label {
    position: absolute;
    top: -8px;
    left: 12px;
    font-size: 11px;
    background: #fafafa;
    padding: 0 6px;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.ad-inner {
    min-height: 90px;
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
