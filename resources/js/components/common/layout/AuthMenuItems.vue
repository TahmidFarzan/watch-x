<template>
    <BNav pills vertical>

        <BNavItem :href="route('auth-user.dashboard.index')"
            :link-class="{ active: isCurrentPage('/auth-user/dashboard/*') }">
            <FontAwesomeIcon icon="gauge" />
            Dashboard
        </BNavItem>

        <template v-if="canShowUploadManager">

            <BNavItem role="button" class="d-flex justify-content-between align-items-center"
                @click.prevent="toggleShowSubMenu('UploadManager')">
                <span>
                    <FontAwesomeIcon icon="cloud" />
                    Upload manager
                </span>

                <FontAwesomeIcon :icon="isSubMenuVisible('UploadManager')
                    ? 'chevron-up'
                    : 'chevron-down'" />
            </BNavItem>

            <BCollapse :visible="isSubMenuVisible('UploadManager')" class="ms-3">

                <BNav pills vertical>

                    <BNavItem v-if="canAccessUploadCategory(authUser)"
                        :href="route('back-office.upload-manager.categories.index')" :link-class="{
                            active: isCurrentPage('/back-office/upload-manager/categories/*')
                        }">
                        <FontAwesomeIcon icon="layer-group" />
                        Categories
                    </BNavItem>

                    <BNavItem v-if="canAccessUploadTag(authUser)" :href="route('back-office.upload-manager.tags.index')"
                        :link-class="{
                            active: isCurrentPage('/back-office/upload-manager/tags/*')
                        }">
                        <FontAwesomeIcon icon="layer-group" />
                        Tags
                    </BNavItem>

                    <BNavItem v-if="canAccessUploadDownloadResolution(authUser)"
                        :href="route('back-office.upload-manager.download-resolutions.index')" :link-class="{
                            active: isCurrentPage('/back-office/upload-manager/upload-download-resolutions/*')
                        }">
                        <FontAwesomeIcon icon="box" />
                        Download resolution
                    </BNavItem>

                    <BNavItem v-if="canAccessUpload(authUser)" :href="route('back-office.upload-manager.uploads.index')"
                        :link-class="{
                            active: isCurrentPage('/back-office/upload-manager/uploads/*')
                        }">
                        <FontAwesomeIcon icon="box" />
                        Uploads
                    </BNavItem>

                </BNav>

            </BCollapse>

        </template>

        <BNavItem v-if="canAccessMenu(authUser)" :href="route('back-office.menus.index')"
            :link-class="{ active: isCurrentPage('/back-office/menus/*') }">
            <FontAwesomeIcon icon="bars" />
            Menus
        </BNavItem>

        <BNavItem v-if="canAccessTheme(authUser)" :href="route('back-office.themes.index')"
            :link-class="{ active: isCurrentPage('/back-office/themes/*') }">
            <FontAwesomeIcon icon="layer-group" />
            Themes
        </BNavItem>

        <BNavItem v-if="canAccessPage(authUser)" :href="route('back-office.pages.index')"
            :link-class="{ active: isCurrentPage('/back-office/pages/*') }">
            <FontAwesomeIcon icon="layer-group" />
            Pages
        </BNavItem>

        <BNavItem v-if="canAccessUser(authUser)" role="button" class="d-flex justify-content-between align-items-center"
            @click.prevent="toggleShowSubMenu('UserManager')">
            <span>
                <FontAwesomeIcon icon="users" />
                User Manager
            </span>

            <FontAwesomeIcon :icon="isSubMenuVisible('UserManager')
                ? 'chevron-up'
                : 'chevron-down'" />
        </BNavItem>

        <BCollapse v-if="canAccessUser(authUser)" :visible="isSubMenuVisible('UserManager')" class="ms-3">

            <BNav pills vertical>

                <BNavItem :href="route('back-office.users.index')" :link-class="{
                    active: isCurrentPage('/back-office/user-manager/users/*')
                }">
                    <FontAwesomeIcon icon="user" />
                    Users
                </BNavItem>

            </BNav>

        </BCollapse>

        <BNavItem v-if="canAccessGoogleAdsence(authUser)" :href="route('back-office.google-adsences.index')"
            :link-class="{
                active: isCurrentPage('/back-office/google-adsences/*')
            }">
            <FontAwesomeIcon icon="bullhorn" />
            Google Adsences
        </BNavItem>

    </BNav>
</template>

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
