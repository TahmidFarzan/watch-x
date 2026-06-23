<template>
    <BNav pills vertical>
        <BNavItem :href="route('auth-user.dashboard.index')"
            :link-class="{ active: isCurrentPage('/auth-user/dashboard/*') }">
            <FontAwesomeIcon icon="gauge" />
            Dashboard
        </BNavItem>

        <!-- Upload Manager -->
        <BNavItem role="button" @click.prevent="toggleShowSubMenu('UploadManager')"
            class="d-flex justify-content-between align-items-center" v-if="authUser?.is_administrator">
            <FontAwesomeIcon icon="cloud" />
            Upload manager
            <FontAwesomeIcon :icon="isSubMenuVisible('UploadManager') ? 'chevron-up' : 'chevron-down'" />
        </BNavItem>
        <BCollapse :visible="isSubMenuVisible('UploadManager')" class="ms-3" v-if="authUser?.is_administrator">
            <BNav pills vertical>
                <BNavItem :href="route('back-office.upload-manager.categories.index')"
                    :link-class="{ active: isCurrentPage('/back-office/upload-manager/categories/*') }"
                    v-if="authUser?.is_administrator">
                    <FontAwesomeIcon icon="layer-group" />Categories
                </BNavItem>

                <BNavItem :href="route('back-office.upload-manager.tags.index')"
                    :link-class="{ active: isCurrentPage('/back-office/upload-manager/tags/*') }"
                    v-if="authUser?.is_administrator">
                    <FontAwesomeIcon icon="layer-group" />Tags
                </BNavItem>

                <BNavItem :href="route('back-office.upload-manager.download-resolutions.index')"
                    :link-class="{ active: isCurrentPage('/back-office/upload-manager/upload-download-resolutions/*') }"
                    v-if="authUser?.is_administrator">
                    <FontAwesomeIcon icon="box" /> Download resolution
                </BNavItem>

                <BNavItem :href="route('back-office.upload-manager.uploads.index')"
                    :link-class="{ active: isCurrentPage('/back-office/upload-manager/uploads/*') }"
                    v-if="authUser?.is_administrator">
                    <FontAwesomeIcon icon="box" /> Uploads
                </BNavItem>
            </BNav>
        </BCollapse>

        <BNavItem :href="route('back-office.menus.index')"
            :link-class="{ active: isCurrentPage('/back-office/menus/*') }" v-if="authUser?.is_administrator">
            <FontAwesomeIcon icon="bars" />
            Menus
        </BNavItem>

        <BNavItem :href="route('back-office.themes.index')"
            :link-class="{ active: isCurrentPage('/back-office/themes/*') }" v-if="authUser?.is_administrator">
            <FontAwesomeIcon icon="layer-group" />
            Themes
        </BNavItem>

        <!-- User Manager -->
        <BNavItem role="button" @click.prevent="toggleShowSubMenu('UserManager')"
            class="d-flex justify-content-between align-items-center" v-if="authUser?.is_administrator">
            <FontAwesomeIcon icon="users" />
            User Manager
            <FontAwesomeIcon :icon="isSubMenuVisible('UserManager') ? 'chevron-up' : 'chevron-down'" />
        </BNavItem>

        <BCollapse :visible="isSubMenuVisible('UserManager')" class="ms-3" v-if="authUser?.is_administrator">
            <BNav pills vertical>
                <BNavItem :href="route('back-office.users.index')"
                    :link-class="{ active: isCurrentPage('/back-office/user-manager/users/*') }">
                    <FontAwesomeIcon icon="user" />
                    Users
                </BNavItem>
            </BNav>
        </BCollapse>

        <BNavItem :href="route('back-office.google-adsences.index')"
            :link-class="{ active: isCurrentPage('/back-office/google-adsences/*') }" v-if="authUser?.is_administrator">
            <FontAwesomeIcon icon="bullhorn" />
            Google Adsences
        </BNavItem>

    </BNav>
</template>

<script setup>
import { ref } from "vue";
import { usePage } from "@inertiajs/vue3";

import { library } from "@fortawesome/fontawesome-svg-core";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

import {
    faBed, faBars, faUser, faUsers, faUserTag, faLayerGroup, faPhotoFilm,
    faChartLine, faBox, faGear, faChevronDown, faShop, faRectangleList,
    faMagnifyingGlass, faRightFromBracket, faFileInvoice, faCloud,
    faGauge, faBullhorn
} from "@fortawesome/free-solid-svg-icons";

library.add(
    faBed, faBars, faUser, faUsers, faUserTag, faLayerGroup, faGauge,
    faPhotoFilm, faChartLine, faBox, faGear, faChevronDown, faShop,
    faRectangleList, faMagnifyingGlass, faRightFromBracket, faFileInvoice,
    faCloud, faBullhorn
);

defineProps(["authUser"]);
const page = usePage();

const subMenus = ref({
    UserManager: false,
    Shop: false,
    Reports: false,
});

function toggleShowSubMenu(key) {
    subMenus.value[key] = !subMenus.value[key];
}

function isSubMenuVisible(key) {
    const routeMap = {
        UserManager: '/back-office/user-manager/*',
        Shop: '/back-office/shop/*',
        Reports: '/back-office/reports/*',
    };
    const inRoute = isCurrentPage(routeMap[key] || '');
    return subMenus.value[key] || inRoute;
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

</script>
