<template>

    <Head :title="`${menuItem?.name}` + ' details'" />
    <div class="dynamic-page back-office-menus-menu-items-details-page">
        <div class="card shadow-sm"><div class="card-body">
            <div class="row g-3">

                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-header fw-semibold">Basic Information</div><div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="card shadow-sm"><div class="card-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <strong>Name</strong>:
                                            {{ menuItem?.name || 'N/A' }}
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Menu</strong>:
                                            {{ menuItem?.menu?.name || 'N/A' }}
                                        </li>
                                        <li v-if="menuItem?.parent_id" class="list-group-item">
                                            <strong>Parent</strong>:
                                            {{ menuItem?.parent?.name || 'N/A' }}
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Position</strong>:
                                            {{ menuItem?.position || 'N/A' }}
                                        </li>
                                    </ul>
                                </div></div>
                            </div>

                            <div class="col-md-6">
                                <div class="card shadow-sm"><div class="card-body">
                                    <ul class="list-group list-group-flush">
                                        <li v-if="menuItem?.is_custom && menuItem?.menu_model_name" class="list-group-item">
                                            <strong>Model</strong>:
                                            {{ menuItem?.menu_model_name || 'N/A' }}
                                        </li>
                                        <li v-if="menuItem?.is_custom && menuItem?.menu_model" class="list-group-item">
                                            <strong>Model record</strong>:
                                            {{ menuItem?.menu_model?.name || 'N/A' }}
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Menu url</strong>:
                                            {{ menuItem?.menu_url || 'N/A' }}
                                        </li>

                                    </ul>
                                </div></div>
                            </div>

                        </div>
                    </div></div>
                </div>

                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-header fw-semibold">System Information</div><div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="p-2 border border-1 rounded-2">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <strong>Created At</strong>:
                                            {{ menuItem?.created_at ? formatDateTime(menuItem?.created_at) : 'N/A' }}
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Created By</strong>:
                                            {{ menuItem?.created_by?.name || 'N/A' }}
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-2 border border-1 rounded-2">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <strong>Updated At</strong>:
                                            {{ menuItem?.updated_at ? formatDateTime(menuItem?.updated_at) : 'N/A' }}
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Updated By</strong>:
                                            {{ menuItem?.updated_by?.name || 'N/A' }}
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div></div>
                </div>

                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-header fw-semibold">Activity Logs</div><div class="card-body">
                        <RecentActivities :model-type="'menu-item'" :model="menuItem" />
                    </div></div>
                </div>

                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-body">
                        <div class="btn-group">
                            <a v-if="canUpdateMenuItem(authUser,menuItem)" :href="route('back-office.menus.menu-items.edit', { menuSlug: menu?.slug,slug: menuItem?.slug })" class="btn btn-outline-primary">
                                <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                            </a>

                            <button v-if="canDeleteMenuItem(authUser,menuItem)" @click="showDeleteModal = true" class="btn btn-outline-danger" type="button">
                                <FontAwesomeIcon icon="trash" class="me-2" /> Delete
                            </button>
                        </div>

                        <div v-if="showDeleteModal" class="modal fade show d-block" tabindex="-1" role="dialog" aria-modal="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow">
                    <div class="modal-header">
                        <h5 class="modal-title">Delete Confirmation</h5>
                        <button type="button" class="btn-close" aria-label="Close" @click="showDeleteModal = false"></button>
                    </div>
                    <div class="modal-body">
<p>You are about to delete this menu item. This action cannot be undone.</p>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Sync activity logs will be deleted.</li>
                            </ul>
                            <p><strong>Are you sure you want to proceed?</strong></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" @click="showDeleteModal = false">Cancel</button>
                        <button type="button" class="btn btn-danger" :disabled="deleteProcessing" @click="handleDelete"><span v-if="deleteProcessing" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Delete</button>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="showDeleteModal" class="modal-backdrop fade show"></div>
                    </div></div>
                </div>
            </div>
        </div></div>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import RecentActivities from '@/components/back-office/activity-log/RecentModelActivities.vue'

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, router as intertiaJsRoute } from '@inertiajs/vue3'


import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'

import {
    faTrash, faPen, faEye, faEyeSlash
} from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'

import { canUpdateMenuItem, canDeleteMenuItem, } from '@/composables/useUserPermissions'

FontAwesomeLibrary.add(faTrash, faPen, faEye, faEyeSlash)

defineOptions({ layout: Layout })

const authUser = inject("authUser")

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
})
</script>
