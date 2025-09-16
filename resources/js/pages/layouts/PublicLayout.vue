<template>
    <div class="guest-layout">

        <BNavbar container="" toggleable="md" variant="dark" class="main-nav shadow-sm" v-b-color-mode="'dark'"
            ref="navbar">
            <BNavbarBrand :href="route('home')">
                <FontAwesomeIcon icon="house" class="me-2" />
                {{ appName }}
            </BNavbarBrand>

            <BNavbarToggle target="nav-collapse" />

            <BCollapse id="nav-collapse" is-nav>
                <BNavbarNav>
                    <BNavItem :href="route('home')" :link-class="{ active: isCurrentPage('/home/*') }">
                        Home
                    </BNavItem>
                </BNavbarNav>

                <BNavbarNav class="ms-auto">
                    <template v-if="authUser">

                        <BDropdown variant="link" class="nav-item dropdown" toggle-class="nav-link">
                            <template #button-content>
                                <img :src="authUser.profile_image?.media_url || '/uploads/icons/auth/user.png'" alt="profile"
                                    class="rounded-circle me-2" width="25" />
                            </template>

                            <BDropdownHeader>
                                <h6 class="mb-0 text-white">{{ authUser.name }}</h6>
                            </BDropdownHeader>

                            <BDropdownDivider />

                            <BDropdownItem :href="route('auth-user.dashboard.index')"
                                :link-class="{ active: isCurrentPage('/auth-user/dashboard/*') }">
                                <FontAwesomeIcon icon="gauge" class="me-1" /> Dashboard
                            </BDropdownItem>

                            <BDropdownDivider />

                            <BDropdownItem :href="route('auth-user.profile.index')"
                                :link-class="{ active: isCurrentPage('/auth-user/profile/*'), 'dropdown-item': true }">
                                <FontAwesomeIcon icon="user" class="me-2" /> Profile
                            </BDropdownItem>

                            <BDropdownItem :href="route('auth-user.account.index')"
                                :link-class="{ active: isCurrentPage('/auth-user/account/*'), 'dropdown-item': true }">
                                <FontAwesomeIcon icon="user-gear" class="me-2" /> Account
                            </BDropdownItem>

                            <BDropdownDivider />

                            <BDropdownItem :href="route('back-office.settings.index')"
                                :class="{ active: isCurrentPage('back-office/setting/*') }" v-if="authUser?.is_administrator">
                                <FontAwesomeIcon icon="fa-gears" class="me-2" /> Setting
                            </BDropdownItem>

                            <BDropdownDivider />

                            <BDropdownItem :href="route('back-office.activity-logs.index')"
                                :link-class="{ active: isCurrentPage('/back-office/activity-logs/*'), 'dropdown-item': true }" v-if="authUser?.is_administrator">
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

                            <BDropdownItem @click.prevent="showLogoutModal = true">
                                <FontAwesomeIcon icon="right-from-bracket" class="me-2" />
                                Logout
                            </BDropdownItem>

                        </BDropdown>
                    </template>

                    <template v-else>
                        <BNavItem :href="route('login')" :link-class="{ active: isCurrentPage('/login/*') }" v-if="appEnv =='local'">
                            Login
                        </BNavItem>
                        <BNavItem :href="route('register')" :link-class="{ active: isCurrentPage('/register/*') }" v-if="appEnv =='local'">
                            Register
                        </BNavItem>
                    </template>
                </BNavbarNav>
            </BCollapse>
        </BNavbar>

        <BContainer class="my-3 flex-grow-1 main-container">
            <div v-if="!pageReady" class="overlay d-flex justify-content-center align-items-center page-loader">
                <BSpinner variant="primary" label="Loading..."  class="spinner"/>
            </div>

            <slot />

        </BContainer>

        <footer class="bg-light py-2 mt-1">
            <BContainer class="flex-grow-1">
                <div class="text-center">
                    © {{ year }} {{ appName }}. All rights reserved.
                </div>
            </BContainer>
        </footer>

        <BToastOrchestrator />

        <template v-if="authUser">
            <BModal v-model="showLogoutModal" title="Logout Confirmation" ok-title="Logout" ok-variant="danger"
                cancel-title="Cancel" @ok="logoutHandler">
                Are you sure you want to logout?
            </BModal>
        </template>
    </div>
</template>

<script setup>
import { usePage ,router as intertiaJsRoute } from '@inertiajs/vue3';
import { ref, computed, onMounted, onBeforeUnmount, watch, provide } from 'vue';
import { useToastController } from 'bootstrap-vue-next';
import { library } from '@fortawesome/fontawesome-svg-core';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import {
    faHouse,
    faUser,
    faChevronDown,
    faGauge,
    faRightFromBracket,
    faArrowUp,
    faUserGear,
    faGears,
    faChartLine
} from '@fortawesome/free-solid-svg-icons';

library.add(faHouse, faUser, faChevronDown, faGauge, faRightFromBracket, faArrowUp, faChartLine, faGears, faUserGear);

const pageReady = ref(false)

const navbar = ref(null);
const showLogoutModal = ref(false);

const { create: toastCreate } = useToastController();

const page = usePage();
const year = new Date().getFullYear();

const authUser = computed(() => page.props.auth?.user ?? null);
const flashMessage = computed(() => page.props.flashMessage);

provide("pageReady", pageReady)

const appName = import.meta.env.VITE_APP_NAME;
const appEnv = import.meta.env.VITE_APP_ENV;
const appLogo = import.meta.env.VITE_APP_LOGO;

function isCurrentPage(url) {
    const currentUrl = typeof page.url === 'string' ? page.url.replace(/\/+$/, '') : '';
    const cleanUrl = url.replace(/\/+$/, '');
    if (cleanUrl.endsWith('/*')) {
        const basePattern = cleanUrl.slice(0, -2);
        return currentUrl === basePattern || currentUrl.startsWith(basePattern + '/');
    }
    return currentUrl === cleanUrl;
}

const scrollHandler = () => {
    const scrollY = window.scrollY;
    if (navbar.value?.$el) {
        if (scrollY > 10) {
            navbar.value.$el.classList.add('fixed-top');
        } else {
            navbar.value.$el.classList.remove('fixed-top');
        }
    }
};

const logoutHandler = () => {
    showLogoutModal.value = false;
    intertiaJsRoute.post(route('logout'));
};

watch(flashMessage, (newVal) => {
    if (newVal && newVal.message) {
        let variant = 'primary';
        let title = 'Notification';

        switch (newVal.status) {
            case 'success':
                variant = 'success'; title = 'Success'; break;
            case 'error':
                variant = 'danger'; title = 'Error'; break;
            case 'warning':
                variant = 'warning'; title = 'Warning'; break;
            case 'info':
                variant = 'info'; title = 'Info'; break;
        }

        toastCreate({
            title,
            body: newVal.message,
            variant,
            solid: true,
            autoHideDelay: 3000,
        });

        page.props.flashMessage = null;
    }
}, { immediate: true });

onMounted(() => {
    window.addEventListener('scroll', scrollHandler);
});

onBeforeUnmount(() => {
    window.removeEventListener('scroll', scrollHandler);
});
</script>
