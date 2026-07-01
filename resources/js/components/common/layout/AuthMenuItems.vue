<script setup>
import { computed, ref } from 'vue'
import { usePage } from '@inertiajs/vue3'

import { library } from '@fortawesome/fontawesome-svg-core'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'

import {
    faBars,
    faUser,
    faUsers,
    faLayerGroup,
    faBox,
    faChevronDown,
    faChevronUp,
    faCloud,
    faGauge,
    faBullhorn
} from '@fortawesome/free-solid-svg-icons'

library.add(
    faBars,
    faUser,
    faUsers,
    faLayerGroup,
    faBox,
    faChevronDown,
    faChevronUp,
    faCloud,
    faGauge,
    faBullhorn
)

import {
    canAccessUser,
    canAccessUpload,
    canAccessUploadDownloadResolution,
    canAccessPage,
    canAccessMenu,
    canAccessTheme,
    canAccessGoogleAdsence,
    canAccessUploadCategory,
    canAccessUploadTag,
} from '@/composables/useUserPermissions'

const { authUser } = defineProps({
    authUser: Object
})

const page = usePage()

const subMenus = ref({
    UploadManager: false,
    UserManager: false,
})

const canShowUploadManager = computed(() => {
    return (
        canAccessUploadCategory(authUser) ||
        canAccessUploadTag(authUser) ||
        canAccessUpload(authUser) ||
        canAccessUploadDownloadResolution(authUser)
    )
})

function toggleShowSubMenu(key) {
    subMenus.value[key] = !subMenus.value[key]
}

function isSubMenuVisible(key) {
    const routeMap = {
        UploadManager: '/back-office/upload-manager/*',
        UserManager: '/back-office/user-manager/*',
    }

    return (
        subMenus.value[key] ||
        isCurrentPage(routeMap[key] || '')
    )
}

function isCurrentPage(url) {
    const current =
        typeof page.url === 'string'
            ? page.url.replace(/\/+$/, '')
            : ''

    const target =
        url.replace(/\/+$/, '')

    if (target.endsWith('/*')) {
        const base = target.slice(0, -2)

        return (
            current === base ||
            current.startsWith(base + '/')
        )
    }

    return current === target
}
</script>

<template>
    <ul class="nav nav-pills flex-column gap-1">

        <li class="nav-item">
            <a class="nav-link" :class="{ active: isCurrentPage('/auth-user/dashboard/*') }"
                :href="route('auth-user.dashboard.index')">
                <FontAwesomeIcon icon="gauge" />
                Dashboard
            </a>
        </li>

        <template v-if="canShowUploadManager">

            <li class="nav-item">
                <a href="#" class="nav-link d-flex align-items-center justify-content-between"
                    @click.prevent="toggleShowSubMenu('UploadManager')">
                    <span>
                        <FontAwesomeIcon icon="cloud" />
                        Upload manager
                    </span>

                    <FontAwesomeIcon :icon="isSubMenuVisible('UploadManager')
                        ? 'chevron-up'
                        : 'chevron-down'" />
                </a>
            </li>

            <div v-show="isSubMenuVisible('UploadManager')" class="ms-3">

                <ul class="nav nav-pills flex-column gap-1">

                    <li v-if="canAccessUploadCategory(authUser)" class="nav-item">
                        <a class="nav-link" :class="{
                            active: isCurrentPage('/back-office/upload-manager/categories/*')
                        }" :href="route('back-office.upload-manager.categories.index')">
                            <FontAwesomeIcon icon="layer-group" />
                            Categories
                        </a>
                    </li>

                    <li v-if="canAccessUploadTag(authUser)" class="nav-item">
                        <a class="nav-link" :class="{
                            active: isCurrentPage('/back-office/upload-manager/tags/*')
                        }" :href="route('back-office.upload-manager.tags.index')">
                            <FontAwesomeIcon icon="layer-group" />
                            Tags
                        </a>
                    </li>

                    <li v-if="canAccessUploadDownloadResolution(authUser)" class="nav-item">
                        <a class="nav-link" :class="{
                            active: isCurrentPage('/back-office/upload-manager/upload-download-resolutions/*')
                        }" :href="route('back-office.upload-manager.download-resolutions.index')">
                            <FontAwesomeIcon icon="box" />
                            Download resolution
                        </a>
                    </li>

                    <li v-if="canAccessUpload(authUser)" class="nav-item">
                        <a class="nav-link" :class="{
                            active: isCurrentPage('/back-office/upload-manager/uploads/*')
                        }" :href="route('back-office.upload-manager.uploads.index')">
                            <FontAwesomeIcon icon="box" />
                            Uploads
                        </a>
                    </li>

                </ul>

            </div>

        </template>

        <li v-if="canAccessMenu(authUser)" class="nav-item">
            <a class="nav-link" :class="{ active: isCurrentPage('/back-office/menus/*') }"
                :href="route('back-office.menus.index')">
                <FontAwesomeIcon icon="bars" />
                Menus
            </a>
        </li>

        <li v-if="canAccessTheme(authUser)" class="nav-item">
            <a class="nav-link" :class="{ active: isCurrentPage('/back-office/themes/*') }"
                :href="route('back-office.themes.index')">
                <FontAwesomeIcon icon="layer-group" />
                Themes
            </a>
        </li>

        <li v-if="canAccessPage(authUser)" class="nav-item">
            <a class="nav-link" :class="{ active: isCurrentPage('/back-office/pages/*') }"
                :href="route('back-office.pages.index')">
                <FontAwesomeIcon icon="layer-group" />
                Pages
            </a>
        </li>

        <li v-if="canAccessUser(authUser)" class="nav-item">
            <a href="#" class="nav-link d-flex align-items-center justify-content-between"
                @click.prevent="toggleShowSubMenu('UserManager')"><span>
                    <FontAwesomeIcon icon="users" />
                    User Manager
                </span>

                <FontAwesomeIcon :icon="isSubMenuVisible('UserManager')
                    ? 'chevron-up'
                    : 'chevron-down'" />
            </a>
        </li>

        <div v-if="canAccessUser(authUser)" v-show="isSubMenuVisible('UserManager')" class="ms-3">

            <ul class="nav nav-pills flex-column gap-1">

                <li class="nav-item">
                    <a class="nav-link" :class="{
                        active: isCurrentPage('/back-office/user-manager/users/*')
                    }" :href="route('back-office.users.index')">
                        <FontAwesomeIcon icon="user" />
                        Users
                    </a>
                </li>

            </ul>

        </div>

        <li v-if="canAccessGoogleAdsence(authUser)" class="nav-item">
            <a class="nav-link" :class="{
                active: isCurrentPage('/back-office/google-adsences/*')
            }" :href="route('back-office.google-adsences.index')">
                <FontAwesomeIcon icon="bullhorn" />
                Google Adsences
            </a>
        </li>

    </ul>
</template>
