<template>
    <div class="guest-layout">


        <div class="topbar bg-dark text-white">
            <div class="container">
                <div class="pt-2 pb-2">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex">
                                <a v-if="facebookTheme?.value" :href="facebookTheme.value"
                                    class="btn btn-link text-white text-decoration-none" target="_blank">
                                    <FontAwesomeIcon :icon="['fab', 'facebook']" />
                                </a>
                                <a v-if="youtubeTheme?.value" :href="youtubeTheme.value"
                                    class="btn btn-link text-white text-decoration-none" target="_blank">
                                    <FontAwesomeIcon :icon="['fab', 'linkedin']" />
                                </a>

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="row g-2 align-items-center">
                                <div class="col-sm-11">
                                    <div class="overflow-y-hidden overflow-x-auto float-md-end">
                                        <div class="d-flex align-items-center gap-2">
                                            <template v-if="isTruthyValue(showTopbarMenu?.value)"
                                                v-for="item in topbarMenus" :key="item.id">
                                                <a :href="item.menu_url"
                                                    class="btn btn-link text-secondary text-decoration-none">
                                                    {{ item.name }}
                                                </a>
                                            </template>
                                        </div>
                                    </div>
                                </div>

                                <div v-if="authUser" class="col-sm-1">
                                    <div class="d-flex">
                                        <div class="dropdown d-inline-block">
                                            <button type="button" class="btn btn-white btn-sm dropdown-toggle"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                <FontAwesomeIcon icon="user" class="text-white" />
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <h6 class="dropdown-header">
                                                        <h6 class="mb-0 text-black">{{ authUser.name }}</h6>
                                                    </h6>
                                                </li>
                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>
                                                <li><a class="dropdown-item" :href="route('auth-user.dashboard.index')">
                                                        <FontAwesomeIcon icon="gauge" class="me-1" /> Dashboard
                                                    </a></li>
                                                <li><a class="dropdown-item" :href="route('auth-user.profile.index')">
                                                        <FontAwesomeIcon icon="user" class="me-2" /> Profile
                                                    </a></li>
                                                <li><a class="dropdown-item" :href="route('auth-user.account.index')">
                                                        <FontAwesomeIcon icon="user-gear" class="me-2" /> Account
                                                    </a></li>
                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>
                                                <li><button type="button" class="dropdown-item"
                                                        @click.prevent="showLogoutModal = true">
                                                        <FontAwesomeIcon icon="right-from-bracket" class="me-2" />
                                                        Logout
                                                    </button></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="header-navbar bg-dark text-white shadow-sm pt-1 pb-1" ref="headerNavbar">
            <div class="container">
                <div class="row g-2 align-items-center">
                    <div class="col-md-3 d-none d-md-block">
                        <a :href="route('home')" class="btn btn-link text-white text-decoration-none">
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
                        <a :href="route('home')" class="btn btn-link text-white text-decoration-none float-start">
                            {{ appName }}
                        </a>
                    </div>

                    <div class="col d-md-none">
                        <button class="btn btn-dark btn-sm float-end" @click="toggleOffcanvasMenu" type="button">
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



        <div class="container my-3 flex-grow-1 main-container">

            <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION" :position="adPositions.TOP" />

            <slot />

            <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION" :position="adPositions.BOTTOM" />

        </div>


        <footer class="footer bg-light py-2 mt-1">
            <div class="container">
                <div class="row g-3 align-items-center">
                    <div class="col-md-8">
                        © {{ year }} {{ appName }}. All rights reserved.
                    </div>

                    <div class="col-md-4">
                        <div class="overflow-y-hidden overflow-x-auto float-md-end">
                            <div class="d-flex align-items-center gap-2">
                                <template v-for="item in footerMenus" :key="item.id">
                                    <a :href="item.menu_url"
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

<script setup>
import GoogleAdsence from '@/components/common/util/GoogleAdsence.vue'
import LayoutHeaderMenuItem from '@/components/common/layout/HeaderMenuItem.vue'
import LayoutOffcanvasMenuItem from '@/components/common/layout/OffcanvasMenuItem.vue'
import FlashMessage from '@/components/common/layout/FlashMessage.vue'

import { ref, onMounted, onBeforeUnmount, computed, nextTick, provide } from "vue";
import { usePage, router as intertiaJsRoute } from '@inertiajs/vue3'
import { library } from '@fortawesome/fontawesome-svg-core'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'

import { fetchFromApi } from '@/composables/useSystemApi'
import { useTheme } from '@/composables/useTheme'
import { adTypes, adPositions } from '@/composables/useGoogleAdsence'

import { faHouse, faUser, faChevronDown, faGauge, faRightFromBracket, faArrowUp, faUserGear, faGears, faChartLine, faBars, faXmark } from '@fortawesome/free-solid-svg-icons'
import { faFacebook, faLinkedin, faGoogle } from '@fortawesome/free-brands-svg-icons'
library.add(faHouse, faUser, faChevronDown, faGauge, faRightFromBracket, faArrowUp, faChartLine, faGears, faUserGear, faFacebook, faLinkedin, faGoogle, faBars, faXmark)


const siteThemes = ref([])
const topbarMenus = ref([])
const headerMenus = ref([])
const footerMenus = ref([])
const headerNavbar = ref(null)
const dropdownPortalEl = ref(null)
const showOffcanvasMenu = ref(false)
const showLogoutModal = ref(false)

const page = usePage()
const year = new Date().getFullYear()

const appName = import.meta.env.VITE_APP_NAME

const authUser = computed(() => page.props.auth?.user ?? null)

const toggleOffcanvasMenu = () => showOffcanvasMenu.value = !showOffcanvasMenu.value
const logoutHandler = () => { showLogoutModal.value = false; intertiaJsRoute.post(route('logout')) }

const {
    themeGroups,
    themeOptions,
    isTruthyValue,
} = useTheme()

const fetchTheme = async () => {
    const siteThemeResponse = await fetchFromApi(route('site.themes'))

    siteThemes.value = Array.isArray(siteThemeResponse)
        ? siteThemeResponse
        : siteThemeResponse?.data ?? []

    const topbarMenusRes = await fetchFromApi(route('site.topbar-tree'))
    const headerMenusRes = await fetchFromApi(route('site.header-tree'))
    const footerMenusRes = await fetchFromApi(route('site.footer-tree'))

    topbarMenus.value = topbarMenusRes?.items ?? []
    headerMenus.value = headerMenusRes.items ?? []
    footerMenus.value = footerMenusRes?.items ?? []
}

const handlePageScroll = () => {
    if (!headerNavbar.value) return

    if (window.scrollY > 0) {
        headerNavbar.value.classList.add('sticky-top')
    } else {
        headerNavbar.value.classList.remove('sticky-top')
    }
}

const getTheme = (field, group = null) => {
    return siteThemes.value.find((theme) => {
        const matchedField =
            normalizeText(theme?.key) === normalizeText(field) ||
            normalizeText(theme?.label) === normalizeText(field)

        const matchedGroup =
            !group || normalizeText(theme?.group) === normalizeText(group)

        return matchedField && matchedGroup
    }) ?? null
}

const normalizeText = (value) => {
    return String(value ?? '').trim().toLowerCase()
}

const showTopbarMenu = computed(() => {
    return getTheme(themeOptions.SHOW_TOPBAR_MENU, themeGroups.MENU)
})

const showFooterMenu = computed(() => {
    return getTheme(themeOptions.SHOW_FOOTER_MENU, themeGroups.MENU)
})

const facebookTheme = computed(() => {
    return getTheme(themeOptions.FB_SOCIAL_LINK, themeGroups.SOCIAL_LINK)
})

const youtubeTheme = computed(() => {
    return getTheme(themeOptions.YOUTUBE_SOCIAL_LINK, themeGroups.SOCIAL_LINK)
})

const showGoogleAd = computed(() => {
    const theme = getTheme(themeOptions.SHOW_GOOGLE_AD, themeGroups.App)
    return isTruthyValue(theme?.value)
})

provide('showGoogleAd', showGoogleAd)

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
            const walk = (x - startX) * 1.5 // scroll speed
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

<style scoped>
.guest-layout .topbar .overflow-x-auto {
    cursor: grab;
    overflow-x: auto;
    overflow-y: hidden;
    -webkit-overflow-scrolling: touch;
    scroll-behavior: smooth;
    scrollbar-width: thin;
    scrollbar-color: rgba(255, 255, 255, 0.35) rgba(255, 255, 255, 0.05);
}

.guest-layout .topbar .overflow-x-auto:active {
    cursor: grabbing;
}

.guest-layout .topbar .overflow-x-auto::-webkit-scrollbar {
    height: 1px;
}

.guest-layout .topbar .overflow-x-auto::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.08);
}

.guest-layout .topbar .overflow-x-auto::-webkit-scrollbar-thumb {
    background-color: rgba(255, 255, 255, 0.35);
    border-radius: 10px;
}

.guest-layout .header-navbar {
    transition: box-shadow 0.3s ease;
}

.guest-layout .header-navbar .overflow-x-auto {
    cursor: grab;
    overflow-x: auto;
    overflow-y: hidden;
    -webkit-overflow-scrolling: touch;
    scroll-behavior: smooth;
    scrollbar-width: thin;
    scrollbar-color: rgba(255, 255, 255, 0.35) rgba(255, 255, 255, 0.05);
}

.guest-layout .header-navbar .overflow-x-auto:active {
    cursor: grabbing;
}

.guest-layout .header-navbar .overflow-x-auto::-webkit-scrollbar {
    height: 1px;
}

.guest-layout .header-navbar .overflow-x-auto::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.08);
}

.guest-layout .header-navbar .overflow-x-auto::-webkit-scrollbar-thumb {
    background-color: rgba(255, 255, 255, 0.35);
    border-radius: 10px;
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

.guest-layout .footer .overflow-x-auto {
    cursor: grab;
    overflow-x: auto;
    overflow-y: hidden;
    -webkit-overflow-scrolling: touch;
    scroll-behavior: smooth;
    scrollbar-width: thin;
    scrollbar-color: rgba(255, 255, 255, 0.35) rgba(255, 255, 255, 0.05);
}

.guest-layout .footer .overflow-x-auto:active {
    cursor: grabbing;
}

.guest-layout .footer .overflow-x-auto::-webkit-scrollbar {
    height: 1px;
}

.guest-layout .footer .overflow-x-auto::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.08);
}

.guest-layout .footer .overflow-x-auto::-webkit-scrollbar-thumb {
    background-color: rgba(255, 255, 255, 0.35);
    border-radius: 10px;
}
</style>
