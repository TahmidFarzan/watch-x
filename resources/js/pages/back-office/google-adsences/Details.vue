<template>

    <Head :title="`${googleAdsence?.name}` + ' details'" />
    <div class="dynamic-page back-office-google-adsences-details-page">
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
                                            {{ googleAdsence?.name || 'N/A' }}
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Slot id</strong>:
                                            {{ googleAdsence?.slot_id }}
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Client Id</strong>:
                                            {{ googleAdsence?.client_id }}
                                        </li>

                                    </ul>
                                </div></div>
                            </div>

                            <div class="col-md-6">
                                <div class="card shadow-sm"><div class="card-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <strong>Type</strong>:
                                            {{ googleAdsence?.type || 'N/A' }}
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Position</strong>:
                                            {{ googleAdsence?.position || 'N/A' }}
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Use full width responsive</strong>:
                                            {{ googleAdsence?.use_full_width_responsive ? 'Yes' : 'No' }}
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
                                            {{ googleAdsence?.created_at ? formatDateTime(googleAdsence?.created_at) :
                                            'N/A' }}
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Created By</strong>:
                                            {{ googleAdsence?.created_by?.name || 'N/A' }}
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="p-2 border border-1 rounded-2">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <strong>Updated At</strong>:
                                            {{ googleAdsence?.updated_at ? formatDateTime(googleAdsence?.updated_at) :
                                            'N/A' }}
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Updated By</strong>:
                                            {{ googleAdsence?.updated_by?.name || 'N/A' }}
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div></div>
                </div>

                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-header fw-semibold">Activity Logs</div><div class="card-body">
                        <RecentActivities :model-type="'google-adsence'" :model="googleAdsence" />
                    </div></div>
                </div>

                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-body">
                        <div class="btn-group">
                            <a v-if="canUpdateGoogleAdsence(authUser, googleAdsence)" :href="route('back-office.google-adsences.edit', { slug: googleAdsence?.slug })" class="btn btn-outline-primary">
                                <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                            </a>

                            <button v-if="canDeleteGoogleAdsence(authUser, googleAdsence)" @click="showDeleteModal = true" class="btn btn-outline-danger" type="button">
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
<p>You are about to delete this google adsence. This action cannot be undone.</p>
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
    faTrash, faPen, faEye, faEyeSlash, faBars
} from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'

import { canUpdateGoogleAdsence, canDeleteGoogleAdsence } from '@/composables/useUserPermissions'

FontAwesomeLibrary.add(faTrash, faPen, faEye, faEyeSlash, faBars)

defineOptions({ layout: Layout })

const authUser = inject("authUser")

const showDeleteModal = ref(false)
const deleteProcessing = ref(false)

const { googleAdsence } = defineProps({
    googleAdsence: Object,
})

const handleDelete = () => {
    deleteProcessing.value = true
    intertiaJsRoute.delete(route('back-office.google-adsences.delete', { slug: googleAdsence?.slug }), {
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
                { text: 'Google Adsence', href: route('back-office.google-adsences.index') },
                { text: `${googleAdsence?.name}` + " details", active: true }
            ],
        })
    )
})
</script>
