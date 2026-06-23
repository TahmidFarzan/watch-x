<template>
    <div class="guest-layout">

        <!-- Topbar -->
        <div class="topbar bg-dark text-white">
            <BContainer>
                <div class="pt-2 pb-2">
                    <BRow class="g-2 align-items-center">
                        <BCol md="6">
                            <div v-if="isTruthyValue(showTopbarMenu?.value)" class="d-flex">
                                <BLink v-if="facebookTheme?.value" :href="facebookTheme.value"
                                    class="btn btn-link text-white text-decoration-none" target="_blank">
                                    <FontAwesomeIcon :icon="['fab', 'facebook']" />
                                </BLink>
                                <BLink v-if="youtubeTheme?.value" :href="youtubeTheme.value"
                                    class="btn btn-link text-white text-decoration-none" target="_blank">
                                    <FontAwesomeIcon :icon="['fab', 'linkedin']" />
                                </BLink>

                            </div>
                        </BCol>

                        <BCol md="6">
                            <BRow class="g-2 align-items-center">
                                <BCol sm="11">
                                    <div class="overflow-y-hidden overflow-x-auto float-md-end">
                                        <div class="d-flex align-items-center gap-2">
                                            <template v-for="item in topbarMenus" :key="item.id">
                                                <BLink
                                                    v-if="(!item.is_only_guest && !item.is_only_auth) || (item.is_only_guest && !authUser) || (item.is_only_auth && authUser)"
                                                    :href="item.menu_url"
                                                    class="btn btn-link text-secondary text-decoration-none">
                                                    {{ item.name }}
                                                </BLink>
                                            </template>
                                        </div>
                                    </div>
                                </BCol>

                                <BCol sm="1" v-if="authUser">
                                    <div class="d-flex">
                                        <BDropdown variant="white" size="sm">
                                            <template #button-content>
                                                <FontAwesomeIcon icon="user" class="text-white" />
                                            </template>
                                            <BDropdownHeader>
                                                <h6 class="mb-0 text-white">{{ authUser.name }}</h6>
                                            </BDropdownHeader>
                                            <BDropdownDivider />
                                            <BDropdownItem :href="route('auth-user.dashboard.index')">
                                                <FontAwesomeIcon icon="gauge" class="me-1" /> Dashboard
                                            </BDropdownItem>
                                            <BDropdownItem :href="route('auth-user.profile.index')">
                                                <FontAwesomeIcon icon="user" class="me-2" /> Profile
                                            </BDropdownItem>
                                            <BDropdownItem :href="route('auth-user.account.index')">
                                                <FontAwesomeIcon icon="user-gear" class="me-2" /> Account
                                            </BDropdownItem>
                                            <BDropdownDivider />
                                            <BDropdownItem :href="route('back-office.settings.index')"
                                                v-if="authUser?.is_administrator">
                                                <FontAwesomeIcon icon="fa-gears" class="me-2" /> Setting
                                            </BDropdownItem>
                                            <BDropdownDivider />
                                            <BDropdownItem @click.prevent="showLogoutModal = true">
                                                <FontAwesomeIcon icon="right-from-bracket" class="me-2" /> Logout
                                            </BDropdownItem>
                                        </BDropdown>
                                    </div>
                                </BCol>

                            </BRow>
                        </BCol>
                    </BRow>
                </div>
            </BContainer>
        </div>

        <!-- Header/Navbar -->
        <div class="header-navbar bg-dark text-white shadow-sm pt-1 pb-1" ref="headerNavbar">
            <BContainer>
                <BRow class="g-2 align-items-center">
                    <BCol md="3" class="d-none d-md-block">
                        <BLink :href="route('home')" class="btn btn-link text-white text-decoration-none">
                            {{ appName }}
                        </BLink>
                    </BCol>

                    <BCol md="9" class="d-none d-md-block">
                        <div class="overflow-y-hidden overflow-x-auto">
                            <ul class="d-none d-md-flex flex-row flex-nowrap align-items-center list-unstyled m-0 p-0 ">
                                <template v-for="menu in headerMenus" :key="menu.id">
                                    <LayoutHeaderMenuItem :menu="menu" :dropdownPortalEl="dropdownPortalEl" />
                                </template>
                            </ul>
                        </div>
                    </BCol>

                    <BCol class="d-md-none">
                        <BLink :href="route('home')" class="btn btn-link text-white text-decoration-none float-start">
                            {{ appName }}
                        </BLink>
                    </BCol>

                    <BCol class="d-md-none">
                        <BButton class="float-end" variant="dark" @click="toggleOffcanvasMenu" size="sm">
                            <FontAwesomeIcon icon="bars" />
                        </BButton>
                    </BCol>

                </BRow>

            </BContainer>


            <div class="dropdown-portal" ref="dropdownPortalEl"></div>
        </div>

        <!-- Offcanvas Menu -->
        <BOffcanvas id="offcanvasMobileMenu" title="Menu" placement="start" v-model="showOffcanvasMenu" backdrop
            body-scrolling>
            <ul class="list-unstyled mb-0">
                <template v-for="menu in headerMenus" :key="menu.id">
                    <LayoutOffcanvasMenuItem :menu="menu" />
                </template>
            </ul>
        </BOffcanvas>


        <!-- Main -->
        <BContainer class="my-3 flex-grow-1 main-container">

            <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION" :position="adPositions.TOP" />

            <slot />

            <GoogleAdsence v-if="showGoogleAd" :type="adTypes.SECTION" :position="adPositions.BOTTOM" />

        </BContainer>

        <!-- Footer -->
        <footer class="footer bg-light py-2 mt-1">
            <BContainer>
                <BRow class="g-3 align-items-center">
                    <BCol md="8">
                        © {{ year }} {{ appName }}. All rights reserved.
                    </BCol>

                    <BCol md="4">
                        <div class="overflow-y-hidden overflow-x-auto float-md-end">
                            <div class="d-flex align-items-center gap-2">
                                <template v-for="item in footerMenus" :key="item.id">
                                    <BLink
                                        v-if="(!item.is_only_guest && !item.is_only_auth) || (item.is_only_guest && !authUser) || (item.is_only_auth && authUser)"
                                        :href="item.menu_url"
                                        class="btn btn-link text-secondary text-decoration-none text-nowrap">
                                        {{ item.name }}
                                    </BLink>
                                </template>
                            </div>
                        </div>
                    </BCol>
                </BRow>
            </BContainer>
        </footer>

        <BToastOrchestrator />

        <!-- Logout Modal -->
        <template v-if="authUser">
            <BModal v-model="showLogoutModal" title="Logout Confirmation" ok-title="Logout" ok-variant="danger"
                cancel-title="Cancel" @ok="logoutHandler">
                Are you sure you want to logout?
            </BModal>
        </template>

    </div>
</template>

<script setup>
import GoogleAdsence from '@/components/common/util/GoogleAdsence.vue'
import LayoutHeaderMenuItem from '@/components/common/layout/HeaderMenuItem.vue'
import LayoutOffcanvasMenuItem from '@/components/common/layout/OffcanvasMenuItem.vue'

import { ref, onMounted, onBeforeUnmount, computed, nextTick, watch, provide } from "vue";
import { usePage, router as intertiaJsRoute } from '@inertiajs/vue3'
import { useToastController } from 'bootstrap-vue-next'
import { library } from '@fortawesome/fontawesome-svg-core'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'

import { fetchFromApi } from '@/composables/useSystemApi'
import { useTheme } from '@/composables/useTheme'
import { adTypes, adPositions } from '@/composables/useGoogleAdsence'

import { faHouse, faUser, faChevronDown, faGauge, faRightFromBracket, faArrowUp, faUserGear, faGears, faChartLine, faBars, faXmark } from '@fortawesome/free-solid-svg-icons'
import { faFacebook, faLinkedin, faGoogle } from '@fortawesome/free-brands-svg-icons'
library.add(faHouse, faUser, faChevronDown, faGauge, faRightFromBracket, faArrowUp, faChartLine, faGears, faUserGear, faFacebook, faLinkedin, faGoogle, faBars, faXmark)

/* state */
const siteThemes = ref([])
const topbarMenus = ref([])
const headerMenus = ref([])
const footerMenus = ref([])
const headerNavbar = ref(null)
const dropdownPortalEl = ref(null)
const showOffcanvasMenu = ref(false)
const showLogoutModal = ref(false)

const { create: toastCreate } = useToastController()

const page = usePage()
const year = new Date().getFullYear()

const appName = import.meta.env.VITE_APP_NAME

const authUser = computed(() => page.props.auth?.user ?? null)
const flashMessage = computed(() => page.props.flashMessage)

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

    const topbarMenus = await fetchFromApi(route('site.topbar-tree'))
    const headerMenusRes = await fetchFromApi(route('site.header-tree'))
    const footerMenusRes = await fetchFromApi(route('site.footer-tree'))

    topbarMenus.value = topbarMenus?.items ?? []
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

watch(flashMessage, (newVal) => {
    if (newVal && newVal.message) {
        let variant = 'primary';
        let title = 'Notification';
        switch (newVal.status) {
            case 'success': variant = 'success'; title = 'Success'; break;
            case 'error': variant = 'danger'; title = 'Error'; break;
            case 'warning': variant = 'warning'; title = 'Warning'; break;
            case 'info': variant = 'info'; title = 'Info'; break;
        }
        toastCreate({
            title,
            body: newVal.message,
            variant,
            solid: true,
            autoHideDelay: 3000
        });
        page.props.flashMessage = null;
    }
}, { immediate: true });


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


.guest-layout .main-container .page-loader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(255, 255, 255, 0.9);
    z-index: 9999;
}
</style>
