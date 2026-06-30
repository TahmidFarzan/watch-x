<template>

    <Head title="Activity log details" />
    <div class="dynamic-page back-office-activity-logs-details-page">
        <div class="card shadow-sm"><div class="card-body">
            <div class="row g-3">
                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-header fw-semibold">Basic information</div><div class="card-body">
                        <ul class="list-group list-group-flush mb-2">
                            <li class="list-group-item">
                                <strong>Log name</strong> :
                                {{ activityLog?.log_name || 'N/A' }}
                            </li>
                            <li class="list-group-item">
                                <strong>Description</strong> :
                                {{ activityLog?.description || 'N/A' }}
                            </li>
                            <li class="list-group-item">
                                <strong>Causer</strong> :
                                {{ activityLog?.causer?.name || 'System' }}
                            </li>
                            <li class="list-group-item">
                                <strong>Batch uuid</strong> :
                                {{ activityLog?.batch_uuid || 'N/A' }}
                            </li>
                        </ul>

                        <div class="row g-3">
                            <div v-for="(property, propertyIndex) in parsedProperties" :key="propertyIndex" class="col-md-6">
                                <div class="border border-1 p-2 rounded-2 h-100">
                                    <h4 class=" text-center border-bottom border-bottom-1">
                                        {{ titleFormat(propertyIndex) }}
                                    </h4>
                                    <ActivityLogModelPropertieAttributes :property="property" :activityLog="activityLog" />
                                </div>
                            </div>
                        </div>

                    </div></div>
                </div>


                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-header fw-semibold">System information</div><div class="card-body">
                        <div class="card-body p-2">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <strong>Created at</strong> :
                                    {{ activityLog?.created_at ? formatDateTime(activityLog?.created_at) : 'N/A' }}
                                </li>
                            </ul>

                        </div>
                    </div></div>
                </div>

                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-body">
                        <div class="btn-group">
                            <button @click="showDeleteModal = true" class="btn btn-danger" type="button">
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
Are you sure you want to delete this activity log? This action cannot be undone.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" @click="showDeleteModal = false">Cancel</button>
                        <button type="button" class="btn btn-danger" :disabled="deleting" @click="handleDelete"><span v-if="deleting" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                Delete</button>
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
import ActivityLogModelPropertieAttributes from '@/components/back-office/activity-log/ModelPropertieAttributes.vue'

import { ref, onMounted, computed, nextTick, inject } from 'vue'
import { Head, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import {
    faTrash
} from '@fortawesome/free-solid-svg-icons'

import { titleFormat } from '@/composables/useUtil'
import { formatDateTime } from '@/composables/useDateTime'

FontAwesomeLibrary.add(faTrash)

defineOptions({ layout: Layout })

const { activityLog } = defineProps({
    activityLog: Object,
})

const deleting = ref(false)
const showDeleteModal = ref(false)

const parsedProperties = computed(() => {
    try {
        return JSON.parse(activityLog?.properties ?? '{}')
    } catch {
        return {}
    }
})

function handleDelete() {
    if (deleting.value) return

    deleting.value = true

    intertiaJsRoute.delete(route('back-office.activity-logs.delete', { id: activityLog?.id }), {
        onFinish: () => {
            deleting.value = false
            showDeleteModal.value = false
        },
    })
}

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Activity logs', href: route('back-office.activity-logs.index') },
                { text: 'Activity log details', active: true },
            ],
        })
    )
})
</script>
