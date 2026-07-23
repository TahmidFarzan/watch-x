<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import RecentActivities from '@/components/back-office/activity-log/RecentModelActivities.vue'

import { ref, onMounted, nextTick, inject, computed } from 'vue'
import { Head, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faTrash, faPen, faEye, faEyeSlash, faCircleCheck } from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'

import { canUpdateUser, canDeleteUser, canActiveInactiveUser } from '@/composables/useUserPermissions'

FontAwesomeLibrary.add(faTrash, faPen, faEye, faEyeSlash, faCircleCheck)

defineOptions({ layout: Layout })

const showDeleteModal = ref(false)
const deleteProcessing = ref(false)
const activeProcessing = ref(false)
const inactiveProcessing = ref(false)

const authUser = inject("authUser")

const { user } = defineProps({
    user: Object,
})

const groupedPermissions = computed(() => {
    const permissions =
        user?.user_permissions || []

    return permissions.reduce(
        (groups, permission) => {
            const module =
                permission.module

            if (!groups[module]) {
                groups[module] = []
            }

            groups[module].push(
                permission
            )

            return groups
        },
        {}
    )
})

const handleDelete = () => {
    deleteProcessing.value = true
    intertiaJsRoute.delete(route('back-office.users.delete', { slug, slug: user?.slug }), {
        onFinish: () => {
            deleteProcessing.value = false
        }
    })
}

const handleActive = () => {
    activeProcessing.value = true
    intertiaJsRoute.patch(route('back-office.users.active', { slug: user?.slug }), {
        onFinish: () => {
            activeProcessing.value = false
        }
    })
}

const handleInactive = () => {
    inactiveProcessing.value = true
    intertiaJsRoute.patch(route('back-office.users.inactive', { slug: user?.slug }), {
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
                { text: "Users", href: route('back-office.users.index') },
                { text: `${user?.name}` + " details", active: true }
            ],
        })
    )
})
</script>

<template>

    <Head :title="`${user?.name}` + ' details'" />
    <div class="dynamic-page back-office-users-details-page">
        <div class="border border-1 rounded-2 p-2">
            <div class="card mb-2">
                <div class="card-header fw-semibold">Basic Information</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="border border-1 rounded-2 p-2">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <strong>Name</strong>:
                                        {{ user?.name || 'N/A' }}
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Email</strong>:
                                        {{ user?.email || "N/A" }}
                                        <FontAwesomeIcon v-if="user?.email_verified_at" icon="circle-check"
                                            class="text-success" />
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Mobile</strong>:
                                        {{ user?.mobile || "N/A" }}
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Is super admin</strong>:
                                        {{
                                            user?.is_super_admin ? 'Yes' : 'No'
                                        }}
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Active</strong>:
                                        {{ user?.is_active ? 'Yes' : 'No' }}
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border border-1 rounded-2 p-2">
                                <img :src="user?.profile_image_url || '/uploads/icons/auth/user.png'" width="165"
                                    class="img-fluid">
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="border border-1 rounded-2 p-2">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <strong>Birth date</strong>:
                                        {{ user?.birth_date || 'N/A' }}
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Gender</strong>:
                                        {{ user?.gender || 'N/A' }}
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Religion</strong>:
                                        {{ user?.religion || "N/A" }}
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Marital status</strong>:
                                        {{ user?.marital_status || "N/A" }}
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Age</strong>:
                                        {{ user?.age || "N/A" }}
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Profession</strong>:
                                        {{ user?.profession || "N/A" }}
                                    </li>
                                </ul>
                            </div>

                        </div>

                        <div v-if="!user?.is_super_admin" class="col-md-12">
                            <div class="border p-4 small">

                                <span class="text-secondary">
                                    User Permission
                                </span>

                                <div class="mt-3">

                                    <div v-if="Object.keys(groupedPermissions).length" class="row g-3">

                                        <div v-for="(permissions, module) in groupedPermissions" :key="module"
                                            class="col-12 col-md-6">

                                            <div class="border overflow-hidden">

                                                <div class="bg-light px-4 py-3 fw-semibold text-secondary">
                                                    {{ module }}
                                                </div>

                                                <div class="p-4 d-flex flex-wrap gap-2">

                                                    <span v-for="permission in permissions" :key="permission.id"
                                                        class="badge rounded-pill text-primary bg-primary-subtle border border-primary px-3 py-2">
                                                        {{ permission.access }}
                                                    </span>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <span v-else class="fw-medium">
                                        Not Available
                                    </span>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-2">
                <div class="card-header fw-semibold">System Information</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-2 border border-1 rounded-2">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <strong>Created At</strong>:
                                        {{ user?.created_at ? formatDateTime(user.created_at) : 'N/A' }}
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Created By</strong>:
                                        {{ user?.created_by?.name || 'N/A' }}
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-2 border border-1 rounded-2">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <strong>Updated At</strong>:
                                        {{ user?.updated_at ? formatDateTime(user.updated_at) : 'N/A' }}
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Updated By</strong>:
                                        {{ user?.latest_activity_log?.causer?.name || 'N/A' }}
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-2">
                <div class="card-header fw-semibold">Activity Logs</div>
                <div class="card-body">
                    <RecentActivities :model-type="'user'" :model="user" />
                </div>
            </div>

            <div class="card mb-2">
                <div class="card-body">
                    <div class="btn-group">
                        <a v-if="canUpdateUser(authUser, user)"
                            :href="route('back-office.users.edit', { slug: user?.slug })"
                            class="btn btn-outline-primary">
                            <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                        </a>

                        <button v-if="user?.is_active && canActiveInactiveUser(authUser, user)" @click="handleInactive"
                            :disabled="inactiveProcessing" class="btn btn-outline-secondary" type="button">
                            <FontAwesomeIcon icon="eye-slash" class="me-2" />
                            <span v-if="inactiveProcessing" class="spinner-border spinner-border-sm me-2" role="status"
                                aria-hidden="true"></span> Inactive
                        </button>
                        <button v-if="!user?.is_active && canActiveInactiveUser(authUser, user)" @click="handleActive"
                            :disabled="activeProcessing" class="btn btn-outline-success" type="button">
                            <FontAwesomeIcon icon="eye" class="me-2" />
                            <span v-if="activeProcessing" class="spinner-border spinner-border-sm me-2" role="status"
                                aria-hidden="true"></span> Active
                        </button>

                        <button v-if="!user?.is_active && canUpdateUser(authUser, user)" @click="showDeleteModal = true"
                            class="btn btn-outline-danger" type="button">
                            <FontAwesomeIcon icon="trash" class="me-2" /> Delete
                        </button>
                    </div>


                </div>
            </div>
        </div>
    </div>

    <Teleport to="body">
        <div v-if="showDeleteModal" class="modal fade show d-block" tabindex="-1" role="dialog" aria-modal="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow">
                    <div class="modal-header">
                        <h5 class="modal-title">Delete Confirmation</h5>
                        <button type="button" class="btn-close" aria-label="Close"
                            @click="showDeleteModal = false"></button>
                    </div>
                    <div class="modal-body">
                        <p>You are about to delete this category. This action cannot be undone.
                        </p>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">Sync activity logs will be deleted.</li>
                        </ul>
                        <p><strong>Are you sure you want to proceed?</strong></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary"
                            @click="showDeleteModal = false">Cancel</button>
                        <button type="button" class="btn btn-danger" :disabled="deleteProcessing"
                            @click="handleDelete"><span v-if="deleteProcessing"
                                class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                            Delete</button>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="showDeleteModal" class="modal-backdrop fade show"></div>
    </Teleport>
</template>
