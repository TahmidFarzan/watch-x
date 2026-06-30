<template>
    <Head :title="`${menu?.name}`+ ' details'" />
    <div class="dynamic-page">
        <BCard>
            <BRow class="g-3">

                <BCol md="12">
                    <BCard header="Basic Information" header-tag="header">
                        <BRow class="g-3">
                            <BCol md="6">
                                <BCard>
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Name</strong>: {{ menu?.name || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Topbar</strong>: {{ menu?.is_topbar ? 'Yes' : 'No' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Header</strong>: {{ menu?.is_header ? 'Yes' : 'No' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Footer</strong>: {{ menu?.is_footer ? 'Yes' : 'No' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Active</strong>: {{ menu?.is_active ? 'Yes' : 'No' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </BCard>
                            </BCol>
                        </BRow>
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="System Information" header-tag="header">
                        <BRow class="g-3">
                            <BCol md="6">
                                <div class="p-2 border border-1 rounded-2">
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Created At</strong>: {{ menu?.created_at ? formatDateTime(menu?.created_at) : 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Created By</strong>: {{ menu?.created_by?.name || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>

                            <BCol md="6">
                                <div class="p-2 border border-1 rounded-2">
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Updated At</strong>: {{ menu?.updated_at ? formatDateTime(menu?.updated_at) : 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Updated By</strong>: {{ menu?.updated_by?.name || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>
                        </BRow>
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="Menu items" header-tag="header">
                        <MenuRecentMenuItemList :menu="menu" />
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="Activity Logs" header-tag="header">
                        <RecentActivities :model-type="'menu'" :model="menu" />
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard>
                        <BButtonGroup>
                            <BButton v-if="canUpdateMenu(authUser,menu)" variant="outline-primary"
                                :href="route('back-office.menus.edit', { slug: menu?.slug })">
                                <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                            </BButton>

                            <BButton v-if="canAccessMenuItem(authUser,menu)" variant="outline-secondary"
                                :href="route('back-office.menus.menu-items.index', { menuSlug: menu?.slug })">
                                <FontAwesomeIcon icon="bars" class="me-2" /> Menu items
                            </BButton>

                            <BButton v-if="menu?.is_active && canUpdateMenu(authUser,menu)" variant="outline-secondary"
                                @click="handleInactive" :disabled="inactiveProcessing">
                                <FontAwesomeIcon icon="eye-slash" class="me-2" />
                                <BSpinner small v-if="inactiveProcessing" class="me-2" /> Inactive
                            </BButton>
                            <BButton v-if="!menu?.is_active && canUpdateMenu(authUser,menu)" variant="outline-success" @click="handleActive" :disabled="activeProcessing">
                                <FontAwesomeIcon icon="eye" class="me-2" />
                                <BSpinner small v-if="activeProcessing" class="me-2" /> Active
                            </BButton>

                            <BButton v-if="canDeleteMenu(authUser,menu)" variant="outline-danger" @click="showDeleteModal = true">
                                <FontAwesomeIcon icon="trash" class="me-2" /> Delete
                            </BButton>
                        </BButtonGroup>

                        <BModal v-if="canDeleteMenu(authUser,menu)" v-model="showDeleteModal" title="Delete Confirmation" @ok="handleDelete"
                            :ok-disabled="deleteProcessing" ok-title="Delete" cancel-title="Cancel" ok-variant="danger"
                            cancel-variant="secondary">
                            <template #ok-content>
                                <BSpinner v-if="deleteProcessing" small class="me-2" /> Delete
                            </template>
                            <p>You are about to delete this tag. This action cannot be undone.</p>
                            <BListGroup flush>
                                <BListGroupItem>Sync activity logs will be deleted.</BListGroupItem>
                            </BListGroup>
                            <p><strong>Are you sure you want to proceed?</strong></p>
                        </BModal>
                    </BCard>
                </BCol>
            </BRow>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import RecentActivities from '@/components/back-office/activity-log/RecentModelActivities.vue'
import MenuRecentMenuItemList from '@/components/back-office/menu/RecentMenuItemList.vue'

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, router as intertiaJsRoute } from '@inertiajs/vue3'


import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'

import {
    faTrash, faPen, faEye, faEyeSlash, faBars
} from '@fortawesome/free-solid-svg-icons'

import { canUpdateMenu, canDeleteMenu, canAccessMenuItem, } from '@/composables/useUserPermissions'

const authUser = inject("authUser")

import { formatDateTime } from '@/composables/useDateTime'

FontAwesomeLibrary.add(faTrash, faPen, faEye, faEyeSlash, faBars)

defineOptions({ layout: Layout })

const showDeleteModal = ref(false)
const deleteProcessing = ref(false)
const activeProcessing = ref(false)
const inactiveProcessing = ref(false)

const { menu } = defineProps({
    menu: Object,
})

const handleDelete = () => {
    deleteProcessing.value = true
    intertiaJsRoute.delete(route('back-office.menus.delete', { slug: menu?.slug }), {
        onFinish: () => {
            deleteProcessing.value = false
        }
    })
}

const handleActive = () => {
    activeProcessing.value = true
    intertiaJsRoute.patch(route('back-office.menus.active', { slug: menu?.slug }), {
        onFinish: () => {
            activeProcessing.value = false
        }
    })
}

const handleInactive = () => {
    inactiveProcessing.value = true
    intertiaJsRoute.patch(route('back-office.menus.inactive', { slug: menu?.slug }), {
        onFinish: () => {
            inactiveProcessing.value = false
        }
    })
}

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Menus', href: route('back-office.menus.index') },
                { text: `${menu?.name}`+ " details" , active: true }
            ],
        })
    )
})
</script>
