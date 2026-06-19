<template>
    <div class="auth-layout">
        <div class="header-navbar fixed-top d-flex align-items-center pt-2 pb-2 bg-light">
            <BContainer fluid>
                <BRow class="g-2 align-items-center">
                    <BCol>
                        <BLink :href="route('home')" class="logo d-flex align-items-center text-decoration-none">
                            <img :src="appLogo" :alt="appName" loading="lazy" />
                            <span class="ms-2">{{ appName }}</span>
                        </BLink>
                    </BCol>

                    <BCol>
                        <BRow class="g-2 align-items-center">
                            <BCol>
                                <div class="d-flex justify-content-end">
                                    <BButton v-if="!offcanvasSidebarShow" @click="toggleOffcanvasSidebarShow"
                                        variant="outline-info" class="btn-offcanvas d-block d-md-none me-2">
                                        <FontAwesomeIcon :icon="offcanvasSidebarShow ? 'xmark' : 'bars'" />
                                    </BButton>
                                </div>
                            </BCol>

                            <BCol>
                                <BNavbarNav>
                                    <BDropdown end variant="link" class="nav-item ms-auto" toggle-class="nav-link">
                                        <template #button-content>
                                            <img :src="authUser?.profile_image_url || '/uploads/icons/auth/user.png'"
                                                alt="profile" class="rounded-circle me-2" width="25" />
                                        </template>

                                        <BDropdownHeader v-if="authUser">
                                            <h6 class="mb-0">{{ authUser.name }}</h6>
                                        </BDropdownHeader>

                                        <BDropdownDivider />

                                        <BDropdownItem :href="route('auth-user.profile.index')" :link-class="{
                                            active: isCurrentPage('/auth-user/profile/*'),
                                            'dropdown-item text-dark': true
                                        }">
                                            <FontAwesomeIcon icon="user" class="me-2" />
                                            Profile
                                        </BDropdownItem>

                                        <BDropdownItem :href="route('auth-user.account.index')" :link-class="{
                                            active: isCurrentPage('/auth-user/account/*'),
                                            'dropdown-item text-dark': true
                                        }">
                                            <FontAwesomeIcon icon="user-gear" class="me-2" />
                                            Account
                                        </BDropdownItem>

                                        <template v-if="authUser?.is_administrator">
                                            <BDropdownDivider />

                                            <BDropdownItem :href="route('back-office.settings.index')" :link-class="{
                                                active: isCurrentPage('/back-office/settings/*'),
                                                'dropdown-item text-dark': true
                                            }">
                                                <FontAwesomeIcon icon="gears" class="me-2" />
                                                Setting
                                            </BDropdownItem>

                                            <BDropdownDivider />

                                            <BDropdownItem :href="route('back-office.activity-logs.index')" :link-class="{
                                                active: isCurrentPage('/back-office/activity-logs/*'),
                                                'dropdown-item text-dark': true
                                            }">
                                                <FontAwesomeIcon icon="chart-line" class="me-2" />
                                                Activity logs
                                            </BDropdownItem>

                                            <BDropdownDivider />

                                            <BDropdownItem :href="route('log-viewer.index')" :link-class="{
                                                active: isCurrentPage('/back-office/log-viewer/*'),
                                                'dropdown-item text-dark': true
                                            }">
                                                <FontAwesomeIcon icon="chart-line" class="me-2" />
                                                Log viewer
                                            </BDropdownItem>

                                            <BDropdownDivider />

                                            <BDropdownItem :href="route('back-office.queue-monitor.index')" :link-class="{
                                                active: isCurrentPage('/back-office/queue-monitor/*'),
                                                'dropdown-item text-dark': true
                                            }">
                                                <FontAwesomeIcon icon="chart-line" class="me-2" />
                                                Queue monitor
                                            </BDropdownItem>
                                        </template>

                                        <BDropdownDivider />

                                        <BDropdownItem @click="logoutShowConfirmationModal = true">
                                            <FontAwesomeIcon icon="right-from-bracket" class="me-2" />
                                            Logout
                                        </BDropdownItem>
                                    </BDropdown>
                                </BNavbarNav>
                            </BCol>
                        </BRow>
                    </BCol>
                </BRow>
            </BContainer>
        </div>

        <main class="main-container pt-4 mt-5">
            <BContainer fluid>
                <BRow>
                    <BCol md="3" lg="2" :class="{ 'd-none d-md-block': offcanvasSidebarEnable }">
                        <div class="border-end h-100 p-2" :class="{ 'd-none d-md-block': offcanvasSidebarEnable }">
                            <LayoutAuthMenuItems :authUser="authUser" />
                        </div>
                    </BCol>

                    <BCol :md="offcanvasSidebarEnable ? 12 : 9" :lg="offcanvasSidebarEnable ? 12 : 10">
                        <div v-if="!pageReady"
                            class="overlay d-flex justify-content-center align-items-center page-loader">
                            <BSpinner variant="primary" label="Loading..." class="spinner" />
                        </div>

                        <div>
                            <BBreadcrumb v-if="breadcrumbItems.length"
                                class="border border-1 pt-3 mb-3 rounded rounded-2">
                                <BBreadcrumbItem v-for="(item, i) in breadcrumbItems" :key="i" :href="item.href"
                                    :active="item.active" class="ps-2">
                                    {{ item.text }}
                                </BBreadcrumbItem>
                            </BBreadcrumb>

                            <BAlert v-if="authUser && !authUser.email_verified_at"
                                :model-value="authUser && !authUser.email_verified_at" variant="warning" dismissible>
                                We've sent a verification email to your address. Please verify it to continue using all
                                features.
                            </BAlert>

                            <slot />
                        </div>
                    </BCol>
                </BRow>
            </BContainer>
        </main>

        <footer class="footer py-3 border-top mt-4">
            <div class="text-center text-muted">
                &copy; {{ currentYear }} {{ appName }}. All rights reserved.
            </div>
        </footer>

        <BOffcanvas id="offcanvasMobileMenu" title="Menu" placement="start" v-model="offcanvasSidebarShow" backdrop
            body-scrolling class="p-sm-1 d-md-none" responsive="md">
            <LayoutAuthMenuItems :authUser="authUser" />
        </BOffcanvas>

        <BToastOrchestrator />

        <BModal v-if="authUser" v-model="logoutShowConfirmationModal" id="logoutShowConfirmationModal"
            title="Logout Confirmation" @ok="handleLogout" :ok-disabled="logoutProcessing" ok-title="Logout"
            cancel-title="Cancel" ok-variant="danger" cancel-variant="success">
            <template #ok-content>
                <BSpinner v-if="logoutProcessing" small class="me-2" label="Logging out..." />
                Logout
            </template>

            Are you sure you want to logout?
        </BModal>
    </div>
</template>

<script setup>
import LayoutAuthMenuItems from '@/components/common/layout/AuthMenuItems.vue'

import { usePage, router as inertiaRouter } from '@inertiajs/vue3'
import { useToastController } from 'bootstrap-vue-next'
import { library } from '@fortawesome/fontawesome-svg-core'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { ref, onMounted, onBeforeUnmount, computed, watch, provide } from 'vue'

import {
    faBars,
    faUser,
    faXmark,
    faGears,
    faUserGear,
    faArrowUp,
    faChevronUp,
    faChartLine,
    faGear,
    faRightFromBracket
} from '@fortawesome/free-solid-svg-icons'

library.add(
    faBars,
    faUser,
    faXmark,
    faGears,
    faUserGear,
    faArrowUp,
    faChevronUp,
    faChartLine,
    faGear,
    faRightFromBracket
)

const pageReady = ref(false)
const logoutProcessing = ref(false)
const logoutShowConfirmationModal = ref(false)
const breadcrumbItems = ref([])
const offcanvasSidebarShow = ref(false)
const offcanvasSidebarEnable = ref(typeof window !== 'undefined' ? window.innerWidth < 768 : false)

provide('pageReady', pageReady)

const appName = import.meta.env.VITE_APP_NAME
const appLogo = import.meta.env.VITE_APP_LOGO
const currentYear = new Date().getFullYear()

const { create: toastCreate } = useToastController()
const page = usePage()

const authUser = computed(() => page.props.auth?.user ?? null)
const flashMessage = computed(() => page.props.flashMessage)

function setBreadcrumb(event) {
    breadcrumbItems.value = event.detail || []
}

function toggleOffcanvasSidebarShow() {
    offcanvasSidebarShow.value = !offcanvasSidebarShow.value
}

function handlePageResize() {
    offcanvasSidebarEnable.value = window.innerWidth < 768

    if (!offcanvasSidebarEnable.value) {
        offcanvasSidebarShow.value = false
    }
}

function isCurrentPage(url) {
    const currentUrl = typeof page.url === 'string' ? page.url.replace(/\/+$/, '') : ''
    const cleanUrl = url.replace(/\/+$/, '')

    if (cleanUrl.endsWith('/*')) {
        const basePattern = cleanUrl.slice(0, -2)
        return currentUrl === basePattern || currentUrl.startsWith(basePattern + '/')
    }

    return currentUrl === cleanUrl
}

function handleLogout() {
    if (logoutProcessing.value) return

    logoutProcessing.value = true

    inertiaRouter.post(route('logout'), {}, {
        onSuccess: () => {
            logoutProcessing.value = false
            logoutShowConfirmationModal.value = false
        },
        onError: () => {
            logoutProcessing.value = false
        },
        onFinish: () => {
            logoutProcessing.value = false
        }
    })
}

watch(
    flashMessage,
    newVal => {
        if (!newVal?.message) return

        let variant = 'primary'
        let title = 'Notification'

        switch (newVal.status) {
            case 'success':
                variant = 'success'
                title = 'Success'
                break
            case 'error':
                variant = 'danger'
                title = 'Error'
                break
            case 'warning':
                variant = 'warning'
                title = 'Warning'
                break
            case 'info':
                variant = 'info'
                title = 'Info'
                break
        }

        toastCreate({
            title,
            body: newVal.message,
            variant,
            solid: true,
            autoHideDelay: 3000
        })

        page.props.flashMessage = null
    },
    { immediate: true }
)

watch(pageReady, ready => {
    document.body.style.overflow = ready ? '' : 'hidden'
})

onMounted(() => {
    handlePageResize()

    window.addEventListener('resize', handlePageResize)
    window.addEventListener('set-breadcrumb', setBreadcrumb)
})

onBeforeUnmount(() => {
    window.removeEventListener('resize', handlePageResize)
    window.removeEventListener('set-breadcrumb', setBreadcrumb)

    document.body.style.overflow = ''
})
</script>

<style scoped>
.auth-layout .main-container .page-loader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(255, 255, 255, 0.9);
    z-index: 9999;
}
</style>
