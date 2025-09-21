<template>
    <div class="auth-layout">
        <BNavbar type="dark" variant="light" container="fluid" class="fixed-top d-flex align-items-center px-3">

            <div class="d-flex align-items-center justify-content-between w-100">
                <BLink :href="route('home')" class="logo d-flex align-items-center text-decoration-none">
                    <img :src="appLogo" :alt="appName" loading="lazy" />
                    <span class="d-none d-lg-block ms-2">{{ appName }}</span>
                </BLink>

                <div class="d-flex align-items-center ms-2">
                    <BButton @click="toggleShowSidebar" variant="outline-info" class="btn-offcanvas me-2">
                        <FontAwesomeIcon :icon="showSidebar ? 'xmark' : 'bars'" />
                    </BButton>
                    <BButton variant="outline-secondary" class="me-2 btn-search" @click="showSearchModal = true">
                        <FontAwesomeIcon icon="magnifying-glass" />
                    </BButton>
                </div>

                <BNavbarNav class="ms-auto">
                    <li class="nav-item me-2 d-none d-lg-block"></li>

                    <BDropdown right variant="link" class="nav-item dropdown" toggle-class="nav-link">
                        <template #button-content>
                            <img :src="authUser.profile_image?.media_url || '/uploads/icons/auth/user.png'" alt="profile"
                                class="rounded-circle me-2" width="25" />
                        </template>

                        <BDropdownHeader>
                            <h6 class="mb-0">{{ authUser.name }}</h6>
                        </BDropdownHeader>

                        <BDropdownDivider />

                        <BDropdownItem :href="route('auth-user.profile.index')"
                            :link-class="{ active: isCurrentPage('/auth-user/profile/*'), 'dropdown-item text-dark': true }">
                            <FontAwesomeIcon icon="user" class="me-2" /> Profile
                        </BDropdownItem>

                        <BDropdownItem :href="route('auth-user.account.index')"
                            :link-class="{ active: isCurrentPage('/auth-user/account/*'), 'dropdown-item text-dark': true }">
                            <FontAwesomeIcon icon="user-gear" class="me-2" /> Account
                        </BDropdownItem>

                        <BDropdownDivider />

                        <BDropdownItem :href="route('back-office.settings.index')"
                            :class="{ active: isCurrentPage('back-office/setting/*') }" v-if="authUser?.is_administrator">
                            <FontAwesomeIcon icon="fa-gears" class="me-2" /> Setting
                        </BDropdownItem>

                        <BDropdownDivider />

                        <BDropdownItem :href="route('back-office.activity-logs.index')"
                            :link-class="{ active: isCurrentPage('/back-office/activity-logs/*'), 'dropdown-item text-dark': true }" v-if="authUser?.is_administrator">
                            <FontAwesomeIcon icon="chart-line" class="me-2" /> Activity logs
                        </BDropdownItem>

                        <BDropdownDivider />

                        <BDropdownItem :href="route('log-viewer.index')"
                            :class="{ active: isCurrentPage('/back-office/log-viewer/*') }" v-if="authUser?.is_administrator">
                            <FontAwesomeIcon icon="chart-line" class="me-2" /> Log viewer
                        </BDropdownItem>

                        <BDropdownDivider />

                        <BDropdownItem :href="route('back-office.queue-monitor.index')"
                            :class="{ active: isCurrentPage('/back-office/queue-monitor/*') }" v-if="authUser?.is_administrator">
                            <FontAwesomeIcon icon="chart-line" class="me-2" /> Queue monitor
                        </BDropdownItem>

                        <BDropdownDivider />

                        <BDropdownItem @click="showLogoutConfirmationModal = true">
                            <FontAwesomeIcon icon="right-from-bracket" class="me-2" />
                            Logout
                        </BDropdownItem>
                    </BDropdown>
                </BNavbarNav>
            </div>
        </BNavbar>

        <aside class="sidebar bg-light" :class="{ 'show': showSidebar, 'hide': !showSidebar }">
            <BNav pills vertical>
                <BNavItem :href="route('auth-user.dashboard.index')"
                    :link-class="{ active: isCurrentPage('/auth-user/dashboard/*') }">
                    <FontAwesomeIcon icon="gauge" class="me-2" />
                    Dashboard
                </BNavItem>

                <BNavItem :href="route('back-office.medias.index')"
                    :link-class="{ active: isCurrentPage('/back-office/media/*') }" v-if="authUser?.is_administrator">
                    <FontAwesomeIcon icon="photo-film" class="me-2" />
                    Media
                </BNavItem>

                <!-- Upload Manager -->
                <BNavItem role="button" @click.prevent="toggleShowSubMenu('UploadManager')"
                    class="d-flex justify-content-between align-items-center" v-if="authUser?.is_administrator">
                    <FontAwesomeIcon icon="cloud" class="me-2" />
                    Upload manager
                    <FontAwesomeIcon :icon="isSubMenuVisible('UploadManager') ? 'chevron-up' : 'chevron-down'" />
                </BNavItem>
                <BCollapse :visible="isSubMenuVisible('UploadManager')" class="ms-3" v-if="authUser?.is_administrator">
                    <BNav pills vertical>
                        <BNavItem :href="route('back-office.upload-manager.categories.index')"
                            :link-class="{ active: isCurrentPage('/back-office/upload-manager/categories/*') }" v-if="authUser?.is_administrator">
                            <FontAwesomeIcon icon="layer-group" class="me-2" />Categories
                        </BNavItem>

                        <BNavItem :href="route('back-office.upload-manager.uploads.index')"
                                :link-class="{ active: isCurrentPage('/back-office/upload-manager/uploads/*') }" v-if="authUser?.is_administrator">
                            <FontAwesomeIcon icon="box" class="me-2" /> Uploads
                        </BNavItem>
                    </BNav>
                </BCollapse>

                <!-- User Management -->
                <BNavItem role="button" @click.prevent="toggleShowSubMenu('UserManagement')"
                    class="d-flex justify-content-between align-items-center" v-if="authUser?.is_administrator">
                    <FontAwesomeIcon icon="users" class="me-2" />
                    User Management
                    <FontAwesomeIcon :icon="isSubMenuVisible('UserManagement') ? 'chevron-up' : 'chevron-down'" />
                </BNavItem>

                <BCollapse :visible="isSubMenuVisible('UserManagement')" class="ms-3" v-if="authUser?.is_administrator">
                    <BNav pills vertical>
                        <BNavItem :href="route('back-office.user-manager.users.index')"
                            :link-class="{ active: isCurrentPage('/back-office/user-management/users/*') }">
                            <FontAwesomeIcon icon="user" class="me-2" />
                            Users
                        </BNavItem>
                        <!-- <BNavItem href="#"
                            :link-class="{ active: isCurrentPage('/back-office/user-management/user-roles/*') }">
                            <FontAwesomeIcon icon="user-tag" class="me-2" />
                            User Roles
                        </BNavItem> -->
                    </BNav>
                </BCollapse>

            </BNav>
        </aside>

        <main class="main pt-4 mt-5" :class="{ 'shifted': showSidebar }">
            <div v-if="!pageReady" class="overlay d-flex justify-content-center align-items-center page-loader">
                <BSpinner variant="primary" label="Loading..." class="spinner" />
            </div>

            <div>
                <BBreadcrumb v-if="breadcrumbItems.length" class="border border-1 pt-3 mb-3 rounded rounded-2">
                    <BBreadcrumbItem v-for="(item, i) in breadcrumbItems" :key="i" :href="item.href"
                        :active="item.active" class="ps-2">
                        {{ item.text }}
                    </BBreadcrumbItem>
                </BBreadcrumb>

                <BAlert v-if="authUser && !authUser.email_verified_at"
                    :model-value="authUser && !authUser.email_verified_at" variant="warning" dismissible>
                    We've sent a verification email to your address. Please verify it to continue using all features.
                </BAlert>

                <slot />
            </div>

        </main>

        <footer class="footer py-3 border-top mt-4" :class="{ 'shifted': showSidebar }">
            <div class="text-center text-muted">
                &copy; {{ new Date().getFullYear() }} {{ appName }}. All rights reserved.
            </div>
        </footer>

        <BToastOrchestrator />

        <BModal v-if="authUser" v-model="showLogoutConfirmationModal" id="showLogoutConfirmationModal"
            title="Logout Confirmation" @ok="handleLogout" :ok-disabled="logoutProcessing" ok-title="Logout"
            cancel-title="Cancel" ok-variant="danger" cancel-variant="success">
            <template #ok-content>
                <BSpinner v-if="logoutProcessing" small class="me-2" label="Logging out..." />
                Logout
            </template>
            Are you sure you want to logout?
        </BModal>

        <BModal id="searchModal" v-model="showSearchModal" title="Search" @ok="handleSearch" ok-title="Search"
            cancel-title="Close" ok-variant="success" cancel-variant="danger">
            <BForm @submit.prevent="handleSearch">
                <BFormGroup label="Search" label-for="search" class="mb-3">
                    <BInputGroup>
                        <BFormInput id="search" v-model="searchForm.search" type="search" placeholder="Search..."
                            :state="searchForm.errors.search ? false : null" required autofocus />
                    </BInputGroup>
                    <BFormInvalidFeedback v-if="searchForm.errors.search">
                        {{ searchForm.errors.search }}
                    </BFormInvalidFeedback>
                </BFormGroup>
            </BForm>
        </BModal>
    </div>
</template>

<script setup>
import { usePage, router as intertiaJsRoute } from "@inertiajs/vue3";
import { useToastController } from "bootstrap-vue-next";
import { library } from "@fortawesome/fontawesome-svg-core";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import { ref, onMounted, onBeforeUnmount, computed, reactive, watch, provide } from "vue";

import {
    faBed, faBars, faUser, faXmark, faUsers, faGears, faGauge, faUserGear, faArrowUp,
    faUserTag, faLayerGroup, faPhotoFilm, faChevronUp, faChartLine, faBox, faGear,
    faChevronDown, faMagnifyingGlass, faRightFromBracket,
    faFileInvoice, faCreditCard, faChartBar, faList, faCloud
} from "@fortawesome/free-solid-svg-icons";

library.add(
    faBed, faBars, faUser, faXmark, faUsers, faGears, faGauge, faUserGear, faArrowUp,
    faUserTag, faLayerGroup, faPhotoFilm, faChevronUp, faChartLine, faBox, faGear,
    faChevronDown, faMagnifyingGlass, faRightFromBracket,faCloud,
    faFileInvoice, faCreditCard, faChartBar, faList
);

const pageReady = ref(false)

const showSearchModal = ref(false);
const logoutProcessing = ref(false);
const showLogoutConfirmationModal = ref(false);
const showSidebar = ref(window.innerWidth >= 1200);
const breadcrumbItems = ref([]);

provide("pageReady", pageReady)

const appName = import.meta.env.VITE_APP_NAME;
const appLogo = import.meta.env.VITE_APP_LOGO;

const { create: toastCreate } = useToastController();
const page = usePage();

const authUser = computed(() => page.props.auth?.user ?? null);
const flashMessage = computed(() => page.props.flashMessage);

const searchForm = reactive({ search: "", errors: {} });

const subMenus = ref({
    UploadManager: false,
    UserManagement: false,
});

function toggleShowSidebar() {
    showSidebar.value = !showSidebar.value;
}

function toggleShowSubMenu(key) {
    subMenus.value[key] = !subMenus.value[key];
}

function isSubMenuVisible(key) {
    const routeMap = {
        UploadManager: '/back-office/upload-manager/*',
        UserManagement: '/back-office/user-management/*',
    };
    const inRoute = isCurrentPage(routeMap[key] || '');
    return subMenus.value[key] || inRoute;
}

function adjustSidebarOnResize() {
    showSidebar.value = window.innerWidth >= 1200;
}

function setBreadcrumb(e) {
    breadcrumbItems.value = e.detail;
}

function isCurrentPage(url) {
    const currentUrl = typeof page.url === 'string' ? page.url.replace(/\/+$/, '') : '';
    const cleanUrl = url.replace(/\/+$/, '');
    if (cleanUrl.endsWith('/*')) {
        const basePattern = cleanUrl.slice(0, -2);
        return currentUrl === basePattern || currentUrl.startsWith(basePattern + '/');
    }
    return currentUrl === cleanUrl;
}

function handleLogout() {
    if (logoutProcessing.value) return;
    logoutProcessing.value = true;
    intertiaJsRoute.post(route("logout"), {}, {
        onSuccess: () => {
            logoutProcessing.value = false;
            showLogoutConfirmationModal.value = false;
        },
        onError: () => {
            logoutProcessing.value = false;
        },
    });
}

function handleSearch() {
    searchForm.errors = {};
    if (!searchForm.search.trim()) {
        searchForm.errors.search = "Search field is required.";
        return;
    }
    showSearchModal.value = false;
}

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

onMounted(() => {
    adjustSidebarOnResize();
    window.addEventListener("resize", adjustSidebarOnResize);
    window.addEventListener("set-breadcrumb", setBreadcrumb);
});

onBeforeUnmount(() => {
    window.removeEventListener("resize", adjustSidebarOnResize);
    window.removeEventListener("set-breadcrumb", setBreadcrumb);
});
</script>
