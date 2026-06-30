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
                                    <BButton v-if="offcanvasSidebarEnable" @click="toggleOffcanvasSidebarShow"
                                        variant="outline-info" class="btn-offcanvas me-2">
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
                                            <h6 class="mb-0">
                                                {{ authUser.name }}
                                            </h6>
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

                                        <template v-if="authUser?.is_super_admin">
                                            <BDropdownDivider />

                                            <BDropdownItem :href="route('back-office.settings.index')">
                                                <FontAwesomeIcon icon="gears" class="me-2" />
                                                Setting
                                            </BDropdownItem>

                                            <BDropdownDivider />

                                            <BDropdownItem :href="route('back-office.activity-logs.index')">
                                                <FontAwesomeIcon icon="chart-line" class="me-2" />
                                                Activity logs
                                            </BDropdownItem>

                                            <BDropdownDivider />

                                            <BDropdownItem :href="route('log-viewer.index')">
                                                <FontAwesomeIcon icon="chart-line" class="me-2" />
                                                Log viewer
                                            </BDropdownItem>

                                            <BDropdownDivider />

                                            <BDropdownItem :href="route('back-office.queue-monitor.index')">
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
                    <BCol v-if="!offcanvasSidebarEnable" md="3" lg="2">
                        <div class="border-end h-100 p-2">
                            <LayoutAuthMenuItems :authUser="authUser" />
                        </div>
                    </BCol>

                    <BCol :md="offcanvasSidebarEnable ? 12 : 9" :lg="offcanvasSidebarEnable ? 12 : 10">
                        <BBreadcrumb v-if="breadcrumbItems.length" class="border pt-3 mb-3 rounded">
                            <BBreadcrumbItem v-for="(item, i) in breadcrumbItems" :key="i" :href="item.href"
                                :active="item.active">
                                {{ item.text }}
                            </BBreadcrumbItem>
                        </BBreadcrumb>

                        <BAlert v-if="authUser && !authUser.email_verified_at" variant="warning" dismissible
                            :model-value="true">
                            We've sent a verification email to your address.
                        </BAlert>

                        <slot />
                    </BCol>
                </BRow>
            </BContainer>
        </main>

        <footer class="footer py-3 border-top mt-4">
            <div class="text-center text-muted">
                © {{ currentYear }} {{ appName }}
            </div>
        </footer>

        <BOffcanvas v-if="offcanvasSidebarEnable" id="offcanvasMobileMenu" title="Menu" placement="start"
            v-model="offcanvasSidebarShow" backdrop body-scrolling>
            <LayoutAuthMenuItems :authUser="authUser" />
        </BOffcanvas>

        <FlashMessage />

        <BModal v-if="authUser" v-model="logoutShowConfirmationModal" title="Logout Confirmation" @ok="handleLogout"
            :ok-disabled="logoutProcessing" ok-title="Logout">
            Are you sure you want to logout?
        </BModal>
    </div>
</template>

<script setup>
import LayoutAuthMenuItems from '@/components/common/layout/AuthMenuItems.vue'
import FlashMessage from '@/components/common/layout/FlashMessage.vue'

import { usePage, router } from '@inertiajs/vue3'
import { library } from '@fortawesome/fontawesome-svg-core'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'

import {
    faBars,
    faUser,
    faXmark,
    faGears,
    faUserGear,
    faChartLine,
    faRightFromBracket
} from '@fortawesome/free-solid-svg-icons'

import {
    ref,
    computed,
    provide,
    onMounted,
    onBeforeUnmount
} from 'vue'

library.add(
    faBars,
    faUser,
    faXmark,
    faGears,
    faUserGear,
    faChartLine,
    faRightFromBracket
)

const page = usePage()

const appName = import.meta.env.VITE_APP_NAME
const appLogo = import.meta.env.VITE_APP_LOGO

const authUser = computed(
    () => page.props.auth?.user ?? null
)

provide('authUser', authUser)

const currentYear = new Date().getFullYear()

const breadcrumbItems = ref([])

const logoutProcessing = ref(false)
const logoutShowConfirmationModal = ref(false)

const offcanvasSidebarShow = ref(false)
const offcanvasSidebarEnable = ref(false)

function setBreadcrumb(event) {
    breadcrumbItems.value = event.detail || []
}

function toggleOffcanvasSidebarShow() {
    offcanvasSidebarShow.value =
        !offcanvasSidebarShow.value
}

function handlePageResize() {
    const mobile =
        window.innerWidth < 768

    if (!mobile) {
        offcanvasSidebarShow.value = false
    }

    offcanvasSidebarEnable.value = mobile
}

function isCurrentPage(url) {
    const current =
        page.url.replace(/\/+$/, '')

    const target =
        url.replace(/\/+$/, '')

    if (target.endsWith('/*')) {
        const base =
            target.slice(0, -2)

        return (
            current === base ||
            current.startsWith(base + '/')
        )
    }

    return current === target
}

function handleLogout() {
    if (logoutProcessing.value) {
        return
    }

    logoutProcessing.value = true

    router.post(
        route('logout'),
        {},
        {
            onSuccess() {
                logoutShowConfirmationModal.value = false
            },
            onFinish() {
                logoutProcessing.value = false
            }
        }
    )
}

onMounted(() => {
    handlePageResize()

    window.addEventListener(
        'resize',
        handlePageResize
    )

    window.addEventListener(
        'set-breadcrumb',
        setBreadcrumb
    )
})

onBeforeUnmount(() => {
    window.removeEventListener(
        'resize',
        handlePageResize
    )

    window.removeEventListener(
        'set-breadcrumb',
        setBreadcrumb
    )
})
</script>
