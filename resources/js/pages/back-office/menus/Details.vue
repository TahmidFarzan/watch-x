<template>

    <Head :title="`${menu?.name}` + ' details'" />
    <div class="dynamic-page back-office-menus-details-page">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-12">
                        <div class="card shadow-sm">
                            <div class="card-header fw-semibold">Basic Information</div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="card shadow-sm">
                                            <div class="card-body">
                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item">
                                                        <strong>Name</strong>: {{ menu?.name || 'N/A' }}
                                                    </li>
                                                    <li class="list-group-item">
                                                        <strong>Topbar</strong>: {{ menu?.is_topbar ? 'Yes' : 'No' }}
                                                    </li>
                                                    <li class="list-group-item">
                                                        <strong>Header</strong>: {{ menu?.is_header ? 'Yes' : 'No' }}
                                                    </li>
                                                    <li class="list-group-item">
                                                        <strong>Footer</strong>: {{ menu?.is_footer ? 'Yes' : 'No' }}
                                                    </li>
                                                    <li class="list-group-item">
                                                        <strong>Active</strong>: {{ menu?.is_active ? 'Yes' : 'No' }}
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="card shadow-sm">
                            <div class="card-header fw-semibold">System Information</div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="p-2 border border-1 rounded-2">
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item">
                                                    <strong>Created At</strong>: {{ menu?.created_at ?
                                                    formatDateTime(menu?.created_at) : 'N/A' }}
                                                </li>
                                                <li class="list-group-item">
                                                    <strong>Created By</strong>: {{ menu?.created_by?.name || 'N/A' }}
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="p-2 border border-1 rounded-2">
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item">
                                                    <strong>Updated At</strong>: {{ menu?.updated_at ?
                                                    formatDateTime(menu?.updated_at) : 'N/A' }}
                                                </li>
                                                <li class="list-group-item">
                                                    <strong>Updated By</strong>: {{ menu?.updated_by?.name || 'N/A' }}
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="card shadow-sm">
                            <div class="card-header fw-semibold">Menu items</div>
                            <div class="card-body">
                                <MenuRecentMenuItemList :menu="menu" />
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="card shadow-sm">
                            <div class="card-header fw-semibold">Activity Logs</div>
                            <div class="card-body">
                                <RecentActivities :model-type="'menu'" :model="menu" />
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <div class="btn-group">
                                    <a v-if="canUpdateMenu(authUser, menu)"
                                        :href="route('back-office.menus.edit', { slug: menu?.slug })"
                                        class="btn btn-outline-primary">
                                        <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                                    </a>

                                    <a v-if="canAccessMenuItem(authUser, menu)"
                                        :href="route('back-office.menus.menu-items.index', { menuSlug: menu?.slug })"
                                        class="btn btn-outline-secondary">
                                        <FontAwesomeIcon icon="bars" class="me-2" /> Menu items
                                    </a>

                                    <button v-if="menu?.is_active && canUpdateMenu(authUser, menu)"
                                        @click="handleInactive" :disabled="inactiveProcessing"
                                        class="btn btn-outline-secondary" type="button">
                                        <FontAwesomeIcon icon="eye-slash" class="me-2" />
                                        <span v-if="inactiveProcessing" class="spinner-border spinner-border-sm me-2"
                                            role="status" aria-hidden="true"></span> Inactive
                                    </button>
                                    <button v-if="!menu?.is_active && canUpdateMenu(authUser, menu)"
                                        @click="handleActive" :disabled="activeProcessing"
                                        class="btn btn-outline-success" type="button">
                                        <FontAwesomeIcon icon="eye" class="me-2" />
                                        <span v-if="activeProcessing" class="spinner-border spinner-border-sm me-2"
                                            role="status" aria-hidden="true"></span> Active
                                    </button>

                                    <button v-if="!page?.is_active && canDeleteMenu(authUser, menu)"
                                        @click="showDeleteModal = true" class="btn btn-outline-danger" type="button">
                                        <FontAwesomeIcon icon="trash" class="me-2" /> Delete
                                    </button>
                                </div>

                                <div v-if="showDeleteModal" class="modal fade show d-block" tabindex="-1" role="dialog"
                                    aria-modal="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content shadow">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Delete Confirmation</h5>
                                                <button type="button" class="btn-close" aria-label="Close"
                                                    @click="showDeleteModal = false"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>You are about to delete this tag. This action cannot be undone.</p>
                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item">Sync activity logs will be deleted.</li>
                                                </ul>
                                                <p><strong>Are you sure you want to proceed?</strong></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-outline-secondary"
                                                    @click="showDeleteModal = false">Cancel</button>
                                                <button type="button" class="btn btn-danger"
                                                    :disabled="deleteProcessing" @click="handleDelete"><span
                                                        v-if="deleteProcessing"
                                                        class="spinner-border spinner-border-sm me-2" role="status"
                                                        aria-hidden="true"></span> Delete</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div v-if="showDeleteModal" class="modal-backdrop fade show"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
                { text: `${menu?.name}` + " details", active: true }
            ],
        })
    )
})
</script>
