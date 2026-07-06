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
        <div class="header-navbar admin-header-navbar fixed-top d-flex align-items-center pt-2 pb-2">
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
                        <nav v-if="breadcrumbItems.length" class="admin-breadcrumb px-3 py-2 mb-3 rounded-1"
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
.auth-layout {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    color: var(--cinema-text-soft);
    background:
        radial-gradient(circle at 12% 0%, rgba(37, 99, 235, 0.22), transparent 30%),
        radial-gradient(circle at 88% 12%, rgba(8, 145, 178, 0.16), transparent 28%),
        linear-gradient(180deg, #08111f 0%, #0a0f1a 48%, #060914 100%);
    font-family: var(--cinema-font-family);
    /* --bs-body-color: var(--cinema-text-soft);
    --bs-body-bg: #08111f; */
    --bs-border-color: var(--cinema-border);
    --bs-secondary-color: var(--cinema-text-muted);
}

.admin-header-navbar {
    z-index: 1040;
    color: var(--cinema-text);
    background: rgba(8, 13, 24, 0.94);
    border-bottom: 1px solid var(--cinema-border);
    box-shadow: var(--cinema-shadow-search);
    backdrop-filter: var(--cinema-glass-blur);
}

.logo {
    color: var(--cinema-text-strong);
    font-weight: 800;
    letter-spacing: 0;
}

.logo:hover {
    color: var(--cinema-sky);
}

.logo img {
    max-height: 34px;
}

.main-container {
    flex: 1 0 auto;
    color: var(--cinema-text-soft);
}

.admin-sidebar {
    background: var(--cinema-surface);
    border: 1px solid var(--cinema-border);
    border-radius: var(--cinema-radius);
    box-shadow: var(--cinema-shadow-card);
}

.admin-breadcrumb {
    color: var(--cinema-text-muted);
    background: var(--cinema-surface);
    border: 1px solid var(--cinema-border);
    box-shadow: var(--cinema-shadow-card);
}

.admin-breadcrumb a {
    color: var(--cinema-sky);
    text-decoration: none;
}

.admin-breadcrumb a:hover {
    color: var(--cinema-text-strong);
}

.breadcrumb-item.active,
.breadcrumb-item+.breadcrumb-item::before {
    color: var(--cinema-text-muted);
}

.admin-footer {
    color: var(--cinema-text-muted);
    background: rgba(8, 13, 24, 0.9);
    border-top: 1px solid var(--cinema-border);
    backdrop-filter: var(--cinema-glass-blur);
}

.admin-profile-toggle,
.btn-offcanvas {
    color: var(--cinema-text);
    background: var(--cinema-surface-faint);
    border: 1px solid var(--cinema-border-strong);
}

.admin-profile-toggle:hover,
.admin-profile-toggle:focus,
.btn-offcanvas:hover,
.btn-offcanvas:focus {
    color: var(--cinema-text-strong);
    background: var(--cinema-surface-hover);
    border-color: var(--cinema-blue-border);
    box-shadow: 0 0 0 0.2rem var(--cinema-blue-soft);
}

.dropdown-menu,
.modal-content,
.offcanvas {
    color: var(--cinema-text);
    background: var(--cinema-surface);
    border-color: var(--cinema-border);
    box-shadow: var(--cinema-shadow-panel);
}

.dropdown-header {
    color: var(--cinema-text-muted);
}

.dropdown-divider,
.modal-header,
.modal-footer {
    border-color: var(--cinema-border);
}

.dropdown-item {
    color: var(--cinema-text-soft);
}

.dropdown-item:hover,
.dropdown-item:focus,
.dropdown-item.active {
    color: var(--cinema-text-strong);
    background: var(--cinema-surface-hover);
}

.offcanvas .btn-close,
.modal .btn-close {
    filter: invert(1);
}

.auth-layout :deep(.card) {
    color: var(--cinema-text-soft);
    background: var(--cinema-surface);
    border-color: var(--cinema-border);
    box-shadow: var(--cinema-shadow-card);
}

.auth-layout :deep(.card-header),
.auth-layout :deep(.card-footer) {
    color: var(--cinema-text);
    background: var(--cinema-surface-faint);
    border-color: var(--cinema-border);
}

.auth-layout :deep(.table) {
    --bs-table-bg: transparent;
    --bs-table-color: var(--cinema-text-soft);
    --bs-table-border-color: var(--cinema-border);
    --bs-table-striped-bg: var(--cinema-surface-faint);
    --bs-table-striped-color: var(--cinema-text);
    --bs-table-hover-bg: var(--cinema-surface-hover);
    --bs-table-hover-color: var(--cinema-text-strong);
}

.auth-layout :deep(.form-control),
.auth-layout :deep(.form-select) {
    color: var(--cinema-text);
    background-color: var(--cinema-input-bg);
    border-color: var(--cinema-input-border);
}

.auth-layout :deep(.form-control:focus),
.auth-layout :deep(.form-select:focus) {
    color: var(--cinema-text-strong);
    background-color: var(--cinema-input-bg-focus);
    border-color: var(--cinema-blue-border);
    box-shadow: 0 0 0 0.2rem var(--cinema-blue-soft);
}

.auth-layout :deep(.form-control::placeholder) {
    color: var(--cinema-input-placeholder);
}

.auth-layout :deep(.list-group-item) {
    color: var(--cinema-text-soft);
    background: var(--cinema-surface);
    border-color: var(--cinema-border);
}

.auth-layout :deep(.btn-primary) {
    --bs-btn-bg: var(--cinema-blue);
    --bs-btn-border-color: var(--cinema-blue);
    --bs-btn-hover-bg: var(--cinema-cyan);
    --bs-btn-hover-border-color: var(--cinema-cyan);
    --bs-btn-active-bg: var(--cinema-blue);
    --bs-btn-active-border-color: var(--cinema-blue);
}

.auth-layout :deep(.btn-outline-secondary) {
    --bs-btn-color: var(--cinema-text-soft);
    --bs-btn-border-color: var(--cinema-border-strong);
    --bs-btn-hover-color: var(--cinema-text-strong);
    --bs-btn-hover-bg: var(--cinema-surface-hover);
    --bs-btn-hover-border-color: var(--cinema-border-strong);
}
</style>
