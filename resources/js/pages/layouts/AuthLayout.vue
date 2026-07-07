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

<template>
    <div class="auth-layout">
        <div class="header-navbar admin-header-navbar fixed-top bg-dark d-flex align-items-center pt-2 pb-2">
            <div class="container-fluid">
                <div class="row g-2 align-items-center">
                    <div class="col">
                        <a :href="route('home')" class="logo d-flex align-items-center text-decoration-none">
                            <img :src="appLogo" :alt="appName" loading="lazy" />
                            <span class="ms-2">{{ appName }}</span>
                        </a>
                    </div>

                    <div class="col">
                        <div class="row g-2 align-items-center">
                            <div class="col">
                                <div class="d-flex justify-content-end">
                                    <button v-if="offcanvasSidebarEnable" @click="toggleOffcanvasSidebarShow"
                                        class="btn btn-outline-info btn-offcanvas me-2" type="button">
                                        <FontAwesomeIcon :icon="offcanvasSidebarShow ? 'xmark' : 'bars'" />
                                    </button>
                                </div>
                            </div>

                            <div class="col">
                                <ul class="navbar-nav align-items-end">
                                    <div class="dropdown">
                                        <button type="button" class="btn admin-profile-toggle dropdown-toggle"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <img :src="authUser?.profile_image_url || '/uploads/icons/auth/user.png'"
                                                alt="profile" class="rounded-circle me-2" width="25" />
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <h6 class="dropdown-header mb-0">
                                                    {{ authUser.name }}
                                                </h6>
                                            </li>

                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>

                                            <li>
                                                <a class="dropdown-item" :class="{
                                                    active: isCurrentPage('/auth-user/profile/*')
                                                }" :href="route('auth-user.profile.index')">
                                                    <FontAwesomeIcon icon="user" class="me-2" />
                                                    Profile
                                                </a>
                                            </li>

                                            <li>
                                                <a class="dropdown-item" :class="{
                                                    active: isCurrentPage('/auth-user/account/*')
                                                }" :href="route('auth-user.account.index')">
                                                    <FontAwesomeIcon icon="user-gear" class="me-2" />
                                                    Account
                                                </a>
                                            </li>

                                            <template v-if="authUser?.is_super_admin">
                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>

                                                <li>
                                                    <a class="dropdown-item"
                                                        :href="route('back-office.settings.index')">
                                                        <FontAwesomeIcon icon="gears" class="me-2" />
                                                        Setting
                                                    </a>
                                                </li>

                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>

                                                <li>
                                                    <a class="dropdown-item"
                                                        :href="route('back-office.activity-logs.index')">
                                                        <FontAwesomeIcon icon="chart-line" class="me-2" />
                                                        Activity logs
                                                    </a>
                                                </li>

                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>

                                                <li>
                                                    <a class="dropdown-item" :href="route('log-viewer.index')">
                                                        <FontAwesomeIcon icon="chart-line" class="me-2" />
                                                        Log viewer
                                                    </a>
                                                </li>

                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>

                                                <li>
                                                    <a class="dropdown-item"
                                                        :href="route('back-office.queue-monitor.index')">
                                                        <FontAwesomeIcon icon="chart-line" class="me-2" />
                                                        Queue monitor
                                                    </a>
                                                </li>
                                            </template>

                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>

                                            <li>
                                                <button type="button" class="dropdown-item"
                                                    @click="logoutShowConfirmationModal = true">
                                                    <FontAwesomeIcon icon="right-from-bracket" class="me-2" />
                                                    Logout
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <main class="main-container pt-4 mt-5">
            <div class="container-fluid">
                <div class="row">
                    <div v-if="!offcanvasSidebarEnable" class="col-md-3 col-lg-2">
                        <div class="admin-sidebar h-100 p-2">
                            <LayoutAuthMenuItems :authUser="authUser" />
                        </div>
                    </div>

                    <div :class="offcanvasSidebarEnable ? 'col-md-12 col-lg-12' : 'col-md-9 col-lg-10'">
                        <nav v-if="breadcrumbItems.length" class="bg-light px-3 py-2 mb-3 rounded-1"
                            aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li v-for="(item, i) in breadcrumbItems" :key="i" class="breadcrumb-item"
                                    :class="{ active: item.active }">
                                    <a v-if="item.href && !item.active" :href="item.href">{{ item.text }}</a>
                                    <span v-else>{{ item.text }}</span>
                                </li>
                            </ol>
                        </nav>

                        <div v-if="authUser && !authUser.email_verified_at" class="alert alert-warning" role="alert">
                            We've sent a verification email to your address.
                        </div>

                        <slot />
                    </div>
                </div>
            </div>
        </main>

        <footer class="footer admin-footer py-3 mt-4">
            <div class="text-center">
                © {{ currentYear }} {{ appName }}
            </div>
        </footer>

        <div v-if="offcanvasSidebarShow" class="offcanvas offcanvas-start show" tabindex="-1"
            style="visibility: visible;">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title">Menu</h5>
                <button type="button" class="btn-close" aria-label="Close"
                    @click="offcanvasSidebarShow = false"></button>
            </div>
            <div class="offcanvas-body">
                <LayoutAuthMenuItems :authUser="authUser" />
            </div>
        </div>
        <div v-if="offcanvasSidebarShow" class="offcanvas-backdrop fade show" @click="offcanvasSidebarShow = false">
        </div>

        <FlashMessage />

        <div v-if="logoutShowConfirmationModal" class="modal fade show d-block" tabindex="-1" role="dialog"
            aria-modal="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow">
                    <div class="modal-header">
                        <h5 class="modal-title">Logout Confirmation</h5>
                        <button type="button" class="btn-close" aria-label="Close"
                            @click="logoutShowConfirmationModal = false"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to logout?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary"
                            @click="logoutShowConfirmationModal = false">Cancel</button>
                        <button type="button" class="btn btn-primary" :disabled="logoutProcessing"
                            @click="handleLogout">Logout</button>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="logoutShowConfirmationModal" class="modal-backdrop fade show"></div>
    </div>
</template>

<style scoped>
.auth-layout .admin-header-navbar .logo {
    color: var(--cinema-text-strong);
    font-weight: 800;
    letter-spacing: 0;
}

.auth-layout .admin-header-navbar .logo:hover {
    color: var(--cinema-sky);
}

.auth-layout .admin-header-navbar .logo img {
    max-height: 34px;
}

.auth-layout .main-container {
    min-height: 100vh;
    color: var(--cinema-text-soft);
}

.auth-layout .main-container .admin-breadcrumb {
    color: var(--cinema-text-muted);
}

</style>
