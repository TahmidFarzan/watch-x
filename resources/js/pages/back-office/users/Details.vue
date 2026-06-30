<template>

    <Head :title="`${user?.name}` + ' details'" />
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
                                            <strong>Name</strong>: {{ user?.name || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Email</strong>: {{ user?.email || "N/A" }}
                                            <FontAwesomeIcon v-if="user?.email_verified_at" icon="circle-check"
                                                class="text-success" />
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Mobile</strong>: {{ user?.mobile || "N/A" }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Is super admin</strong>: {{ user?.is_super_admin ? 'Yes' : 'No' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Active</strong>: {{ user?.is_active ? 'Yes' : 'No' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </BCard>
                            </BCol>

                            <BCol md="6">
                                <BCard>
                                    <BImg :src="user?.profile_image_url || '/uploads/icons/auth/user.png'" fluid rounded
                                        width="165" />
                                </BCard>
                            </BCol>

                            <BCol md="12">
                                <BCard>
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Birth date</strong>: {{ user?.birth_date || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Gender</strong>: {{ user?.gender || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Religion</strong>: {{ user?.religion || "N/A" }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Marital status</strong>: {{ user?.marital_status || "N/A" }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Age</strong>: {{ user?.age || "N/A" }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Profession</strong>: {{ user?.profession || "N/A" }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </BCard>
                            </BCol>

                            <BCol v-if="!user?.is_super_admin" md="12">
                                <div class="border rounded p-4 small">

                                    <span class="text-secondary">
                                        User Permission
                                    </span>

                                    <div class="mt-3">

                                        <div v-if="Object.keys(groupedPermissions).length" class="row g-3">

                                            <div v-for="(permissions, module) in groupedPermissions" :key="module"
                                                class="col-12 col-md-6">

                                                <div class="border rounded overflow-hidden">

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
                                            {{ user?.created_at ? formatDateTime(user.created_at) : 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Created By</strong>:
                                            {{ user?.created_by?.name || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>

                            <BCol md="6">
                                <div class="p-2 border border-1 rounded-2">
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Updated At</strong>:
                                            {{ user?.updated_at ? formatDateTime(user.updated_at) : 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Updated By</strong>:
                                            {{ user?.updated_by?.name || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>
                        </BRow>
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="Activity Logs" header-tag="header">
                        <RecentActivities :model-type="'user'" :model="user" />
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard>
                        <BButtonGroup>
                            <BButton v-if="canUpdateUser(authUser, user)" variant="outline-primary"
                                :href="route('back-office.users.edit', { slug: user?.slug })">
                                <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                            </BButton>

                            <BButton v-if="user?.is_active && canActiveInactiveUser(authUser, user)" variant="outline-secondary" @click="handleInactive"
                                :disabled="inactiveProcessing">
                                <FontAwesomeIcon icon="eye-slash" class="me-2" />
                                <BSpinner small v-if="inactiveProcessing" class="me-2" /> Inactive
                            </BButton>
                            <BButton v-if="!user?.is_active && canActiveInactiveUser(authUser, user)" variant="outline-success" @click="handleActive"
                                :disabled="activeProcessing">
                                <FontAwesomeIcon icon="eye" class="me-2" />
                                <BSpinner small v-if="activeProcessing" class="me-2" /> Active
                            </BButton>

                            <BButton v-if="canUpdateUser(authUser, user)" variant="outline-danger" @click="showDeleteModal = true">
                                <FontAwesomeIcon icon="trash" class="me-2" /> Delete
                            </BButton>
                        </BButtonGroup>

                        <BModal v-if="canUpdateUser(authUser, user)" v-model="showDeleteModal" title="Delete Confirmation" @ok="handleDelete"
                            :ok-disabled="deleteProcessing" ok-title="Delete" cancel-title="Cancel" ok-variant="danger"
                            cancel-variant="secondary">
                            <template #ok-content>
                                <BSpinner v-if="deleteProcessing" small class="me-2" /> Delete
                            </template>
                            <p>You are about to delete this category. This action cannot be undone.</p>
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
