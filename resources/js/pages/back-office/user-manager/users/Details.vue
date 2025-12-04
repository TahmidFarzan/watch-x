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
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Mobile</strong>: {{ user?.mobile || "N/A" }}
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
                        <RecentActivities :model-slug="'user'" :model="user" />
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard>
                        <BButtonGroup>
                            <BButton variant="outline-primary"
                                :href="route('back-office.user-manager.users.edit', { slug: user?.slug })">
                                <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                            </BButton>

                            <BButton v-if="user?.is_active" variant="outline-secondary" @click="handleInactive"
                                :disabled="inactiveProcessing">
                                <FontAwesomeIcon icon="eye-slash" class="me-2" />
                                <BSpinner small v-if="inactiveProcessing" class="me-2" /> Inactive
                            </BButton>
                            <BButton v-else variant="outline-success" @click="handleActive"
                                :disabled="activeProcessing">
                                <FontAwesomeIcon icon="eye" class="me-2" />
                                <BSpinner small v-if="activeProcessing" class="me-2" /> Active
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
                            <p>You are about to delete this category. This action cannot be undone.</p>
                            <BListGroup flush>
                                <BListGroupItem>Sync medias will be deleted.</BListGroupItem>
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

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faTrash, faPen, faEye, faEyeSlash } from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'

FontAwesomeLibrary.add(faTrash, faPen, faEye, faEyeSlash)

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const showDeleteModal = ref(false)
const deleteProcessing = ref(false)
const activeProcessing = ref(false)
const inactiveProcessing = ref(false)

const { user } = defineProps({
    user: Object,
})

const handleDelete = () => {
    deleteProcessing.value = true
    intertiaJsRoute.delete(route('back-office.user-manager.users.delete', { slug, slug: user?.slug }), {
        onFinish: () => {
            deleteProcessing.value = false
        }
    })
}

const handleActive = () => {
    activeProcessing.value = true
    intertiaJsRoute.patch(route('back-office.user-manager.users.active', { slug: user?.slug }), {
        onFinish: () => {
            activeProcessing.value = false
        }
    })
}

const handleInactive = () => {
    inactiveProcessing.value = true
    intertiaJsRoute.patch(route('back-office.user-manager.users.inactive', { slug: user?.slug }), {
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
                { text: 'User manager', href: route('back-office.user-manager.index') },
                { text: "Users", href: route('back-office.user-manager.users.index') },
                { text: `${user?.name}` + " details", active: true }
            ],
        })
    )
    pageReady.value = true
})
</script>
