<template>

    <Head :title="`${menuItem?.name}` + ' details'" />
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
                                            <strong>Name</strong>:
                                            {{ menuItem?.name || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Menu</strong>:
                                            {{ menuItem?.menu?.name || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem v-if="menuItem?.parent_id">
                                            <strong>Parent</strong>:
                                            {{ menuItem?.parent?.name || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Position</strong>:
                                            {{ menuItem?.position || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </BCard>
                            </BCol>

                            <BCol md="6">
                                <BCard>
                                    <BListGroup flush>
                                        <BListGroupItem v-if="menuItem?.is_custom && menuItem?.menu_model_name">
                                            <strong>Model</strong>:
                                            {{ menuItem?.menu_model_name || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem v-if="menuItem?.is_custom && menuItem?.menu_model">
                                            <strong>Model record</strong>:
                                            {{ menuItem?.menu_model?.name || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Menu url</strong>:
                                            {{ menuItem?.menu_url || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Only guest</strong>:
                                            {{ menuItem?.is_only_guest ? 'Yes' : 'No' }}
                                        </BListGroupItem>

                                        <BListGroupItem>
                                            <strong>Only auth</strong>:
                                            {{ menuItem?.is_only_guest ? 'Yes' : 'No' }}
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
                                            <strong>Created At</strong>:
                                            {{ menuItem?.created_at ? formatDateTime(menuItem?.created_at) : 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Created By</strong>:
                                            {{ menuItem?.created_by?.name || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>

                            <BCol md="6">
                                <div class="p-2 border border-1 rounded-2">
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Updated At</strong>:
                                            {{ menuItem?.updated_at ? formatDateTime(menuItem?.updated_at) : 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Updated By</strong>:
                                            {{ menuItem?.updated_by?.name || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>
                        </BRow>
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="Activity Logs" header-tag="header">
                        <RecentActivities :model-slug="'menu-item'" :model="menuItem" />
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard>
                        <BButtonGroup>
                            <BButton variant="outline-primary"
                                :href="route('back-office.menus.menu-items.edit', { menuSlug: menu?.slug,slug: menuItem?.slug })">
                                <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                            </BButton>

                            <BButton variant="outline-danger" @click="showDeleteModal = true">
                                <FontAwesomeIcon icon="trash" class="me-2" /> Delete
                            </BButton>
                        </BButtonGroup>

                        <BModal v-model="showDeleteModal" title="Delete Confirmation" @ok="handleDelete"
                            :ok-disabled="deleteProcessing" ok-title="Delete" cancel-title="Cancel" ok-variant="danger"
                            cancel-variant="secondary">
                            <template #ok-content>
                                <BSpinner v-if="deleteProcessing" small class="me-2" /> Delete
                            </template>
                            <p>You are about to delete this menu item. This action cannot be undone.</p>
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
import RecentActivities from '@/components/back-office/activity-log/ActivityLogRecentModelActivities.vue'

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, router as intertiaJsRoute } from '@inertiajs/vue3'


import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'

import {
    faTrash, faPen, faEye, faEyeSlash
} from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'

FontAwesomeLibrary.add(faTrash, faPen, faEye, faEyeSlash)

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const showDeleteModal = ref(false)
const deleteProcessing = ref(false)

const { menuItem, menu } = defineProps({
    menuItem: Object,
    menu: Object,
})

const handleDelete = () => {
    deleteProcessing.value = true
    intertiaJsRoute.delete(route('back-office.menus.menu-items.delete', { menuSlug: menu?.slug, slug: menuItem?.slug }), {
        onFinish: () => {
            deleteProcessing.value = false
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
                { text: menu?.name, href: route('back-office.menus.details', { slug: menu?.slug }) },
                { text: 'Menu items', href: route('back-office.menus.menu-items.index', { menuSlug: menu?.slug }) },
                { text: `${menuItem?.name}` + " details", active: true }
            ],
        })
    )

    pageReady.value = true
})
</script>
