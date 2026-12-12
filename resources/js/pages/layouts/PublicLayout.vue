<script setup>
import GoogleAdsence from '@/components/common/util/GoogleAdsence.vue'
import LayoutHeaderMenuItem from '@/components/common/layout/HeaderMenuItem.vue'
import LayoutOffcanvasMenuItem from '@/components/common/layout/OffcanvasMenuItem.vue'
import FlashMessage from '@/components/common/layout/FlashMessage.vue'

import { ref, onMounted, onBeforeUnmount, computed, nextTick, provide } from "vue";
import { usePage, router as intertiaJsRoute } from '@inertiajs/vue3'
import { library } from '@fortawesome/fontawesome-svg-core'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'

import { fetchFromApi } from '@/composables/useApiClient'
import { apiCacheKey, apiCacheTTL, useApiCache } from '@/composables/useApiCache'
import { useTheme } from '@/composables/useSetting'
import { adTypes, adPositions } from '@/composables/useGoogleAdsence'

// uses useSetting (Newstra-style settings module) for public theme config

import { faHouse, faUser, faChevronDown, faGauge, faRightFromBracket, faArrowUp, faUserGear, faGears, faChartLine, faBars, faXmark } from '@fortawesome/free-solid-svg-icons'
import { faFacebook, faYoutube } from '@fortawesome/free-brands-svg-icons'
library.add(faHouse, faUser, faChevronDown, faGauge, faRightFromBracket, faArrowUp, faChartLine, faGears, faUserGear, faFacebook, faYoutube, faBars, faXmark)


const siteThemes = ref([])
const topbarMenus = ref([])
const headerMenus = ref([])
const footerMenus = ref([])
const headerNavbar = ref(null)
const dropdownPortalEl = ref(null)
const themeReady = ref(false)
const showOffcanvasMenu = ref(false)
const showLogoutModal = ref(false)
const publicModeStorageKey = 'watchx_public_visual_mode'
const publicModeTtlMs = 7 * 24 * 60 * 60 * 1000
const publicModes = [
    {
        value: 'cinematic',
        label: 'Cinematic',
        shortLabel: 'Browse',
        bestFor: 'General browsing',
        hint: 'Balanced cinematic browsing experience',
    },
    {
        value: 'spotlight',
        label: 'Spotlight',
        shortLabel: 'Focus',
        bestFor: 'Featured content',
        hint: 'Enhanced focus on posters and featured content',
    },
    {
        value: 'compact',
        label: 'Compact',
        shortLabel: 'Fast',
        bestFor: 'Large catalogs',
        hint: 'Denser layout for faster browsing',
    },
]
const publicModeValues = publicModes.map((mode) => mode.value)
const selectedPublicMode = ref('cinematic')
const { set: setApiCache } = useApiCache()

const page = usePage()
const year = new Date().getFullYear()

const appName = import.meta.env.VITE_APP_NAME

const authUser = computed(() => page.props.auth?.user ?? null)
const publicModeClass = computed(() => `mode-${selectedPublicMode.value}`)
const selectedPublicModeMeta = computed(() => {
    return publicModes.find((mode) => mode.value === selectedPublicMode.value) ?? publicModes[0]
})
const selectedPublicModeLabel = computed(() => {
    return selectedPublicModeMeta.value.label
})
const recommendedPublicMode = computed(() => {
    const currentPath = String(page.url ?? '').toLowerCase()

    if (
        currentPath.includes('category') ||
        currentPath.includes('tag') ||
        currentPath.includes('search')
    ) {
        return 'compact'
    }

    if (
        currentPath.includes('latest') ||
        currentPath.includes('trending') ||
        currentPath.includes('upload')
    ) {
        return 'spotlight'
    }

    return 'cinematic'
})

const toggleOffcanvasMenu = () => showOffcanvasMenu.value = !showOffcanvasMenu.value
const logoutHandler = () => { showLogoutModal.value = false; intertiaJsRoute.post(route('logout')) }

const isValidPublicMode = (value) => publicModeValues.includes(value)

const resetStoredPublicMode = () => {
    if (typeof window === 'undefined') return

    window.localStorage.removeItem(publicModeStorageKey)
}

const readStoredPublicMode = () => {
    if (typeof window === 'undefined') return 'cinematic'

    const fallbackMode = 'cinematic'
    const storedValue = window.localStorage.getItem(publicModeStorageKey)

    if (!storedValue) return fallbackMode

    try {
        const parsedValue = JSON.parse(storedValue)
        const expired = !parsedValue?.expiresAt || Date.now() > parsedValue.expiresAt

        if (expired || !isValidPublicMode(parsedValue?.value)) {
            resetStoredPublicMode()
            return fallbackMode
        }

        return parsedValue.value
    } catch {
        resetStoredPublicMode()
        return fallbackMode
    }
}

const persistPublicMode = (mode) => {
    if (typeof window === 'undefined') return

    window.localStorage.setItem(
        publicModeStorageKey,
        JSON.stringify({
            value: mode,
            expiresAt: Date.now() + publicModeTtlMs,
        })
    )
}

const selectPublicMode = (mode) => {
    if (!isValidPublicMode(mode)) {
        selectedPublicMode.value = 'cinematic'
        resetStoredPublicMode()
        return
    }

    selectedPublicMode.value = mode
    persistPublicMode(mode)
}

const {
    themeGroup,
    themeOptionInputs,
    isTruthyValue,
} = useTheme()

const fetchTheme = async () => {
    try {
        const siteThemeResponse = await fetchFromApi(route('site.themes'), {}, {
            key: apiCacheKey.API_LAYOUT_THEME,
            ttl: apiCacheTTL.SYSTEM_MEDIUM,
        })

        siteThemes.value = Array.isArray(siteThemeResponse)
            ? siteThemeResponse
            : siteThemeResponse?.data ?? []

        const [topbarMenusRes, headerMenusRes, footerMenusRes] = await Promise.all([
            fetchFromApi(route('site.topbar-menu-items'), {}, {
                key: apiCacheKey.API_LAYOUT_TOPBAR_MENU,
                ttl: apiCacheTTL.LAYOUT_TOPBAR,
            }),
            fetchFromApi(route('site.header-menu-items'), {}, {
                key: apiCacheKey.API_LAYOUT_HEADER_MENU,
                ttl: apiCacheTTL.LAYOUT_MENU,
            }),
            fetchFromApi(route('site.footer-menu-items'), {}, {
                key: apiCacheKey.API_LAYOUT_FOOTER_MENU,
                ttl: apiCacheTTL.LAYOUT_FOOTER_MENU,
            }),
        ])

        topbarMenus.value = topbarMenusRes?.items ?? []
        headerMenus.value = headerMenusRes.items ?? []
        footerMenus.value = footerMenusRes?.items ?? []

        setApiCache(apiCacheKey.API_LAYOUT_CANVAS_MENU, headerMenusRes, {
            ttl: apiCacheTTL.LAYOUT_CANVAS_MENU,
        })
    } finally {
        themeReady.value = true
    }
}

const handlePageScroll = () => {
    if (!headerNavbar.value) return

    if (window.scrollY > 0) {
        headerNavbar.value.classList.add('is-scrolled')
    } else {
        headerNavbar.value.classList.remove('is-scrolled')
    }
}

const normalizeText = (value) => {
    return String(value ?? '').trim().toLowerCase()
}

const getTheme = (field, group = null) => {
    return siteThemes.value.find((theme) => {
        const matchedField =
            normalizeText(theme?.key) === normalizeText(field) ||
            normalizeText(theme?.label) === normalizeText(field)

        const matchedGroup =
            !group ||
            normalizeText(theme?.group) === normalizeText(group) ||
            normalizeText(theme?.group_label) === normalizeText(group)

        return matchedField && matchedGroup
    }) ?? null
}

const showTopbarMenu = computed(() => {
    return getTheme(themeOptionInputs.SHOW_TOPBAR_MENU, themeGroup.TOPBAR_FOOTER_MENU)
})

const showFooterMenu = computed(() => {
    return getTheme(themeOptionInputs.SHOW_FOOTER_MENU, themeGroup.TOPBAR_FOOTER_MENU)
})

const facebookTheme = computed(() => {
    return getTheme(themeOptionInputs.FB_SOCIAL_LINK, themeGroup.SOCIAL_LINK)
})

const youtubeTheme = computed(() => {
    return getTheme(themeOptionInputs.YOUTUBE_SOCIAL_LINK, themeGroup.SOCIAL_LINK)
})

const showGoogleAd = computed(() => {
    const theme = getTheme(themeOptionInputs.GOOGLE_AD_ENABLE, themeGroup.GOOGLE_AD)
    return isTruthyValue(theme?.value)
})

provide('showGoogleAd', showGoogleAd)
provide('publicThemeReady', computed(() => themeReady.value))

selectedPublicMode.value = readStoredPublicMode()

onMounted(async () => {
    await nextTick()
    fetchTheme()

    const enableGrabScroll = (selector) => {
        const scrollContainer = document.querySelector(selector)
        if (!scrollContainer) return

        let isDown = false
        let startX
        let scrollLeft
        let touchStartX = 0
        let touchScrollLeft = 0

        scrollContainer.addEventListener('mousedown', (e) => {
            isDown = true
            scrollContainer.classList.add('active')
            startX = e.pageX - scrollContainer.offsetLeft
            scrollLeft = scrollContainer.scrollLeft
        })

        scrollContainer.addEventListener('mouseleave', () => {
            isDown = false
            scrollContainer.classList.remove('active')
        })

        scrollContainer.addEventListener('mouseup', () => {
            isDown = false
            scrollContainer.classList.remove('active')
        })

        scrollContainer.addEventListener('mousemove', (e) => {
            if (!isDown) return
            e.preventDefault()
            const x = e.pageX - scrollContainer.offsetLeft
            const walk = (x - startX) * 1.5
            scrollContainer.scrollLeft = scrollLeft - walk
        })

        scrollContainer.addEventListener('wheel', (e) => {
            if (Math.abs(e.deltaY) > Math.abs(e.deltaX)) {
                e.preventDefault()
                scrollContainer.scrollLeft += e.deltaY
            }
        }, { passive: false })


        scrollContainer.addEventListener('touchstart', (e) => {
            touchStartX = e.touches[0].pageX
            touchScrollLeft = scrollContainer.scrollLeft
        })

        scrollContainer.addEventListener('touchmove', (e) => {
            const moveX = e.touches[0].pageX
            const diff = (moveX - touchStartX) * 1.3
            scrollContainer.scrollLeft = touchScrollLeft - diff
        })
    }

    enableGrabScroll('.guest-layout .topbar .overflow-x-auto')
    enableGrabScroll('.guest-layout .header-navbar .overflow-x-auto')
    enableGrabScroll('.guest-layout .footer .overflow-x-auto')

    window.addEventListener('scroll', handlePageScroll)
})

onBeforeUnmount(() => {
    window.removeEventListener('scroll', handlePageScroll)
})

</script>

<template>
    <div class="guest-layout cinematic-public-layout" :class="publicModeClass">

        <div class="topbar text-white">
            <div class="container">
                <div class="row g-2 align-items-center">
                    <div class="col-lg-4">
                        <div class="topbar-socials d-flex align-items-center">
                            <a v-if="facebookTheme?.value" :href="facebookTheme.value"
                                class="btn btn-link text-white text-decoration-none" target="_blank" rel="noopener noreferrer">
                                <FontAwesomeIcon :icon="['fab', 'facebook']" />
                            </a>
                            <a v-if="youtubeTheme?.value" :href="youtubeTheme.value"
                                class="btn btn-link text-white text-decoration-none" target="_blank" rel="noopener noreferrer">
                                <FontAwesomeIcon :icon="['fab', 'youtube']" />
                            </a>

                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="topbar-utilities d-flex align-items-center justify-content-lg-end gap-2 flex-wrap">
                            <div class="dropdown visual-mode-dropdown">
                                <button type="button" class="btn visual-mode-toggle dropdown-toggle"
                                    data-bs-toggle="dropdown" data-bs-boundary="viewport" aria-expanded="false">
                                    <span class="visual-mode-label">Mode</span>
                                    <span class="visual-mode-current">{{ selectedPublicModeLabel }}</span>
                                </button>
                                <ul class="dropdown-menu visual-mode-menu">
                                    <li v-for="mode in publicModes" :key="mode.value">
                                        <button type="button" class="dropdown-item visual-mode-option" :class="{
                                            active: selectedPublicMode === mode.value,
                                            recommended: recommendedPublicMode === mode.value
                                        }" @click="selectPublicMode(mode.value)">
                                            <span class="visual-mode-option-main">
                                                <span class="visual-mode-option-name">{{ mode.label }}</span>
                                                <span v-if="recommendedPublicMode === mode.value"
                                                    class="visual-mode-recommendation">Suggested</span>
                                            </span>
                                            <span class="visual-mode-option-meta">{{ mode.shortLabel }} / {{
                                                mode.bestFor }}</span>
                                            <span class="visual-mode-option-hint">{{ mode.hint }}</span>
                                        </button>
                                    </li>
                                </ul>
                            </div>

                            <div v-if="isTruthyValue(showTopbarMenu?.value)" class="overflow-y-hidden overflow-x-auto">
                                <div class="d-flex align-items-center gap-2">
                                    <template v-for="item in topbarMenus" :key="item.id">
                                        <a :href="item.public_url"
                                            class="btn btn-link text-secondary text-decoration-none text-nowrap">
                                            {{ item.name }}
                                        </a>
                                    </template>
                                </div>
                            </div>

                            <div v-if="authUser" class="dropdown d-inline-block">
                                <button type="button" class="btn btn-white btn-sm dropdown-toggle"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <FontAwesomeIcon icon="user" class="text-white" />
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <p class="dropdown-header mb-0 text-black">
                                            {{ authUser.name }}
                                        </p>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <a class="dropdown-item" :href="route('auth-user.dashboard.index')">
                                            <FontAwesomeIcon icon="gauge" class="me-1" /> Dashboard
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" :href="route('auth-user.profile.index')">
                                            <FontAwesomeIcon icon="user" class="me-2" /> Profile
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" :href="route('auth-user.account.index')">
                                            <FontAwesomeIcon icon="user-gear" class="me-2" /> Account
                                        </a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <button type="button" class="dropdown-item"
                                            @click.prevent="showLogoutModal = true">
                                            <FontAwesomeIcon icon="right-from-bracket" class="me-2" />
                                            Logout
                                        </button>
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="header-navbar text-white shadow-sm pt-1 pb-1 sticky-top" ref="headerNavbar">
            <div class="container">
                <div class="row g-2 align-items-center">
                    <div class="col-md-3 d-none d-md-block">
                        <a :href="route('home')" class="brand-link text-white text-decoration-none">
                            {{ appName }}
                        </a>
                    </div>

                    <div class="col-md-9 d-none d-md-block">
                        <div class="overflow-y-hidden overflow-x-auto">
                            <ul class="d-none d-md-flex flex-row flex-nowrap align-items-center list-unstyled m-0 p-0 ">
                                <template v-for="menu in headerMenus" :key="menu.id">
                                    <LayoutHeaderMenuItem :menu="menu" :dropdownPortalEl="dropdownPortalEl" />
                                </template>
                            </ul>
                        </div>
                    </div>

                    <div class="col d-md-none">
                        <a :href="route('home')" class="brand-link text-white text-decoration-none float-start">
                            {{ appName }}
                        </a>
                    </div>

                    <div class="col-auto d-md-none">
                        <button class="btn btn-dark btn-sm" @click="toggleOffcanvasMenu" type="button">
                            <FontAwesomeIcon icon="bars" />
                        </button>
                    </div>

                </div>

            </div>

            <div class="dropdown-portal" ref="dropdownPortalEl"></div>
        </div>


        <div v-if="showOffcanvasMenu" class="offcanvas offcanvas-start show" tabindex="-1" style="visibility: visible;">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title">Menu</h5>
                <button type="button" class="btn-close" aria-label="Close" @click="showOffcanvasMenu = false"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="list-unstyled mb-0">
                    <template v-for="menu in headerMenus" :key="menu.id">
                        <LayoutOffcanvasMenuItem :menu="menu" />
                    </template>
                </ul>
            </div>
        </div>

        <div v-if="showOffcanvasMenu" class="offcanvas-backdrop fade show" @click="showOffcanvasMenu = false"></div>

        <FlashMessage />

        <main class="container flex-grow-1 main-container">
            <slot />

            <div v-if="showGoogleAd" class="layout-ad-slot bottom-ad-slot">
                <GoogleAdsence :type="adTypes.SECTION" :position="adPositions.BOTTOM" />
            </div>
        </main>


        <footer class="footer py-3 mt-4">
            <div class="container">
                <div class="row g-3 align-items-center">
                    <div class="col-md-8">
                        Â© {{ year }} {{ appName }}. All rights reserved.
                    </div>

                    <div class="col-md-4">
                        <div v-if="isTruthyValue(showFooterMenu?.value)" class="overflow-y-hidden overflow-x-auto float-md-end">
                            <div class="d-flex align-items-center gap-2">
                                <template v-for="item in footerMenus" :key="item.id">
                                    <a :href="item.public_url"
                                        class="btn btn-link text-secondary text-decoration-none text-nowrap">
                                        {{ item.name }}
                                    </a>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <template v-if="authUser">
            <div v-if="showLogoutModal" class="modal fade show d-block" tabindex="-1" role="dialog" aria-modal="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content shadow">
                        <div class="modal-header">
                            <h5 class="modal-title">Logout Confirmation</h5>
                            <button type="button" class="btn-close" aria-label="Close"
                                @click="showLogoutModal = false"></button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to logout?
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary"
                                @click="showLogoutModal = false">Cancel</button>
                            <button type="button" class="btn btn-danger" @click="logoutHandler">Logout</button>
                        </div>
                    </div>
                </div>
            </div>
            <div v-if="showLogoutModal" class="modal-backdrop fade show"></div>
        </template>

    </div>
</template>

<style scoped>
.guest-layout {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    color: var(--cinema-text);
    background: var(--cinema-body-gradient);
    font-family: var(--cinema-font-family);
    transition: background var(--cinema-mode-transition), color var(--cinema-mode-transition);
    --bs-body-color: var(--cinema-text);
    --bs-body-bg: var(--cinema-bg);
    --bs-border-color: var(--cinema-border);
    --bs-secondary-color: var(--cinema-text-muted);
    --header-navbar-height: 53px;
    --topbar-min-height: 48px;
    --public-ad-slot-height: 156px;
}

.topbar,
.header-navbar {
    background: var(--cinema-navbar-bg);
    border-color: var(--cinema-border);
    backdrop-filter: var(--cinema-glass-blur);
}

.topbar {
    position: relative;
    z-index: 1060;
    overflow: visible;
    border-bottom: 1px solid var(--cinema-border-soft);
    min-height: var(--topbar-min-height);
}

.topbar-socials,
.topbar-utilities {
    min-width: 0;
}

.topbar-utilities {
    position: relative;
    overflow: visible;
}

.topbar-utilities>.overflow-x-auto {
    max-width: 100%;
    min-width: 0;
}

.guest-layout .header-navbar {
    z-index: 1040;
    border-bottom: 1px solid var(--cinema-border);
    min-height: var(--header-navbar-height);
    transition: box-shadow 0.3s ease;
}

.guest-layout .header-navbar .row {
    min-height: 43px;
}

.guest-layout .header-navbar .btn-sm {
    min-width: 32px;
    min-height: 31px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.guest-layout .brand-link {
    display: inline-flex;
    align-items: center;
    min-height: 42px;
    font-size: 1.05rem;
    font-weight: 800;
    letter-spacing: 0;
    text-transform: uppercase;
}

.guest-layout .brand-link::before {
    content: "";
    width: 10px;
    height: 24px;
    margin-right: 10px;
    border-radius: 2px;
    background: linear-gradient(180deg, var(--cinema-accent), var(--cinema-orange));
    box-shadow: 0 0 18px var(--cinema-accent-glow);
}

.guest-layout .visual-mode-dropdown {
    flex: 0 0 auto;
    position: relative;
    z-index: 1070;
}

.guest-layout .visual-mode-toggle {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    min-height: 31px;
    padding: 0 0.7rem;
    color: var(--cinema-text);
    font-size: 0.78rem;
    font-weight: 700;
    white-space: nowrap;
    border: 1px solid var(--cinema-border-strong);
    border-radius: 999px;
    background: var(--cinema-surface-faint);
    box-shadow: inset 0 1px 0 var(--cinema-border-soft);
    transition: color var(--cinema-mode-transition), background var(--cinema-mode-transition), border-color var(--cinema-mode-transition), box-shadow var(--cinema-mode-transition);
}

.guest-layout .visual-mode-toggle:hover,
.guest-layout .visual-mode-toggle:focus-visible,
.guest-layout .visual-mode-toggle.show {
    color: var(--cinema-text-strong);
    background: var(--cinema-surface-hover);
    border-color: var(--cinema-accent-border);
    box-shadow: 0 10px 24px var(--cinema-accent-glow);
}

.guest-layout .visual-mode-toggle:focus-visible {
    outline: 0;
}

.guest-layout .visual-mode-label {
    color: var(--cinema-text-muted);
    font-weight: 600;
}

.guest-layout .visual-mode-current {
    color: var(--cinema-text-strong);
}

.guest-layout .visual-mode-menu {
    z-index: 4000;
    min-width: 292px;
    max-width: min(340px, calc(100vw - 28px));
    padding: 0.45rem;
    border-color: var(--cinema-border-strong);
    box-shadow: var(--cinema-shadow-panel);
}

.guest-layout .visual-mode-option {
    display: flex;
    flex-direction: column;
    gap: 0.15rem;
    padding: 0.55rem 0.65rem;
    border-radius: var(--cinema-radius-sm);
    font-size: 0.86rem;
    white-space: normal;
}

.guest-layout .visual-mode-option-main {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.65rem;
}

.guest-layout .visual-mode-option-name {
    color: var(--cinema-text-strong);
    font-weight: 800;
}

.guest-layout .visual-mode-option-meta,
.guest-layout .visual-mode-option-hint {
    display: block;
    color: var(--cinema-text-muted);
    font-size: 0.74rem;
    line-height: 1.35;
}

.guest-layout .visual-mode-option-hint {
    color: var(--cinema-text-subtle);
}

.guest-layout .visual-mode-recommendation {
    flex: 0 0 auto;
    padding: 0.12rem 0.42rem;
    color: var(--cinema-blue-text);
    font-size: 0.66rem;
    font-weight: 800;
    border: 1px solid var(--cinema-blue-border);
    border-radius: 999px;
    background: var(--cinema-blue-soft);
}

.guest-layout .visual-mode-option.active {
    color: var(--cinema-text-strong) !important;
    background: var(--cinema-accent) !important;
}

.guest-layout .visual-mode-option.active .visual-mode-option-name,
.guest-layout .visual-mode-option.active .visual-mode-option-meta,
.guest-layout .visual-mode-option.active .visual-mode-option-hint {
    color: var(--cinema-text-strong);
}

.guest-layout .visual-mode-option.active .visual-mode-recommendation {
    color: var(--cinema-text-strong);
    border-color: var(--cinema-border-strong);
    background: var(--cinema-surface-faint);
}

.guest-layout .visual-mode-option.recommended:not(.active) {
    box-shadow: inset 0 0 0 1px var(--cinema-blue-border);
}

.guest-layout .main-container {
    width: 100%;
    padding-top: var(--cinema-space-page-y);
    padding-bottom: var(--cinema-space-page-bottom);
    min-height: 100vh;
    transition: padding var(--cinema-mode-transition);
}

.guest-layout .layout-ad-slot {
    min-height: var(--public-ad-slot-height);
    display: flow-root;
}

.guest-layout .layout-ad-slot.is-pending {
    visibility: hidden;
}

.guest-layout :deep(.dynamic-page > .row) {
    --bs-gutter-y: 1.25rem;
}

.guest-layout :deep(.btn-primary) {
    --bs-btn-bg: var(--cinema-accent);
    --bs-btn-border-color: var(--cinema-accent);
    --bs-btn-hover-bg: var(--cinema-accent-hover);
    --bs-btn-hover-border-color: var(--cinema-accent-hover);
    --bs-btn-active-bg: var(--cinema-accent-active);
    --bs-btn-active-border-color: var(--cinema-accent-active);
    box-shadow: 0 10px 24px var(--cinema-accent-glow);
}

.guest-layout :deep(.btn-outline-primary) {
    --bs-btn-color: var(--cinema-text);
    --bs-btn-border-color: var(--cinema-border-strong);
    --bs-btn-hover-bg: var(--cinema-accent);
    --bs-btn-hover-border-color: var(--cinema-accent);
}

.guest-layout :deep(.form-control),
.guest-layout :deep(.form-select) {
    color: var(--cinema-text);
    background: var(--cinema-input-bg);
    border-color: var(--cinema-input-border);
}

.guest-layout :deep(.form-control:focus),
.guest-layout :deep(.form-select:focus) {
    color: var(--cinema-text-strong);
    background: var(--cinema-input-bg-focus);
    border-color: var(--cinema-focus-ring);
    box-shadow: var(--cinema-shadow-focus);
}

.guest-layout :deep(.form-control::placeholder) {
    color: var(--cinema-input-placeholder);
}

.guest-layout :deep(.text-muted),
.guest-layout :deep(.form-check-label) {
    color: var(--cinema-text-muted) !important;
}

.guest-layout .topbar a,
.guest-layout .footer a {
    color: var(--cinema-link-muted) !important;
}

.guest-layout .topbar a:hover,
.guest-layout .footer a:hover {
    color: var(--cinema-text-strong) !important;
}

.guest-layout .topbar .overflow-x-auto,
.guest-layout .header-navbar .overflow-x-auto,
.guest-layout .footer .overflow-x-auto {
    cursor: grab;
    overflow-x: auto;
    overflow-y: hidden;
    -webkit-overflow-scrolling: touch;
    scroll-behavior: smooth;
    scrollbar-width: thin;
    scrollbar-color: var(--cinema-swiper-bullet) transparent;
}

.guest-layout .topbar .overflow-x-auto:active,
.guest-layout .header-navbar .overflow-x-auto:active,
.guest-layout .footer .overflow-x-auto:active {
    cursor: grabbing;
}

.guest-layout .topbar .overflow-x-auto::-webkit-scrollbar,
.guest-layout .header-navbar .overflow-x-auto::-webkit-scrollbar,
.guest-layout .footer .overflow-x-auto::-webkit-scrollbar {
    height: 1px;
}

.guest-layout .topbar .overflow-x-auto::-webkit-scrollbar-track,
.guest-layout .header-navbar .overflow-x-auto::-webkit-scrollbar-track,
.guest-layout .footer .overflow-x-auto::-webkit-scrollbar-track {
    background: var(--cinema-surface-faint);
}

.guest-layout .topbar .overflow-x-auto::-webkit-scrollbar-thumb,
.guest-layout .header-navbar .overflow-x-auto::-webkit-scrollbar-thumb,
.guest-layout .footer .overflow-x-auto::-webkit-scrollbar-thumb {
    background-color: var(--cinema-swiper-bullet);
    border-radius: 10px;
}

.guest-layout .footer {
    color: var(--cinema-text-muted);
    background: var(--cinema-footer-bg);
    border-top: 1px solid var(--cinema-border);
    backdrop-filter: var(--cinema-glass-blur);
}

.guest-layout .dropdown-menu,
.guest-layout .modal-content,
.guest-layout .offcanvas {
    color: var(--cinema-text);
    background: var(--cinema-surface);
    border-color: var(--cinema-border);
}

.guest-layout .dropdown-item,
.guest-layout .dropdown-header {
    color: var(--cinema-text-soft) !important;
}

.guest-layout .dropdown-item:hover,
.guest-layout .dropdown-item:focus {
    color: var(--cinema-text-strong) !important;
    background: var(--cinema-surface-hover);
}

.guest-layout .modal-header,
.guest-layout .modal-footer {
    border-color: var(--cinema-border);
}

.guest-layout .offcanvas .btn-close {
    filter: invert(1);
}

.guest-layout .mode-spotlight {
    background: var(--cinema-spotlight-bg);
    --cinema-navbar-bg: rgba(2, 3, 7, 0.92);
    --cinema-footer-bg: rgba(2, 3, 7, 0.92);
    --cinema-surface: var(--cinema-spotlight-panel);
    --cinema-border: var(--cinema-spotlight-border);
    --cinema-body-gradient: var(--cinema-spotlight-bg);
}

.mode-spotlight .header-navbar {
    box-shadow: 0 18px 52px rgba(0, 0, 0, 0.42);
}

.mode-spotlight .brand-link::before {
    height: 28px;
    box-shadow: 0 0 28px var(--cinema-accent-glow);
}

.mode-spotlight .visual-mode-toggle {
    background: rgba(255, 255, 255, 0.06);
    border-color: var(--cinema-spotlight-border);
}

.mode-spotlight :deep(.home-hero),
.mode-spotlight :deep(.listing-hero),
.mode-spotlight :deep(.taxonomy-hero),
.mode-spotlight :deep(.upload-detail-hero),
.mode-spotlight :deep(.article-shell) {
    border-color: var(--cinema-spotlight-border);
    box-shadow: var(--cinema-spotlight-shadow);
}

.mode-spotlight :deep(.home-section-card),
.mode-spotlight :deep(.listing-card),
.mode-spotlight :deep(.filter-listing-card) {
    background: var(--cinema-spotlight-panel);
    border-color: var(--cinema-spotlight-border);
    box-shadow: var(--cinema-spotlight-shadow);
}

.mode-spotlight :deep(.upload-card),
.mode-spotlight :deep(.upload-card-2) {
    border-color: var(--cinema-spotlight-border);
    box-shadow: var(--cinema-shadow-card);
}

.mode-spotlight :deep(.upload-card:hover),
.mode-spotlight :deep(.upload-card-2:hover) {
    box-shadow: var(--cinema-spotlight-shadow);
}

.mode-compact .main-container {
    padding-top: var(--cinema-compact-space-y);
    padding-bottom: clamp(22px, 3vw, 38px);
}

.mode-compact :deep(.dynamic-page > .row) {
    --bs-gutter-y: 0.85rem;
}

.mode-compact :deep(.home-hero),
.mode-compact :deep(.listing-hero),
.mode-compact :deep(.taxonomy-hero),
.mode-compact :deep(.upload-detail-hero),
.mode-compact :deep(.article-shell),
.mode-compact :deep(.home-section-card),
.mode-compact :deep(.listing-card),
.mode-compact :deep(.filter-listing-card) {
    padding-top: clamp(18px, 3vw, 30px);
    padding-bottom: clamp(18px, 3vw, 30px);
}

.mode-compact :deep(.upload-card .content-stack),
.mode-compact :deep(.upload-card-2 .content-stack) {
    gap: 0.35rem;
}

.guest-layout .header-navbar .dropdown-portal {
    position: absolute;
    top: 0;
    left: 0;
    pointer-events: none;
    width: 100%;
    height: 100%;
    z-index: 3000;
}

@media (max-width: 575px) {
    .guest-layout .container {
        padding-left: 14px;
        padding-right: 14px;
    }

    .guest-layout .topbar-socials,
    .guest-layout .topbar-utilities {
        justify-content: center;
    }

    .guest-layout .topbar-utilities {
        row-gap: 0.35rem;
    }

    .guest-layout .visual-mode-menu {
        min-width: 210px;
    }

    .guest-layout .visual-mode-option-meta,
    .guest-layout .visual-mode-option-hint,
    .guest-layout .visual-mode-recommendation {
        display: none;
    }
}

@media (min-width: 576px) and (max-width: 991px) {
    .guest-layout .visual-mode-menu {
        min-width: 250px;
    }

    .guest-layout .visual-mode-option-hint {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
}
</style>






