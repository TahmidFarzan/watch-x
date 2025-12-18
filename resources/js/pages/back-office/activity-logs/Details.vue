<template>

    <Head title="Activity log details" />
    <div class="dynamic-page">
        <BCard>
            <BRow class="g-3">
                <BCol md="12">
                    <BCard header="Basic information" header-tag="header">
                        <BListGroup flush class="mb-2">
                            <BListGroupItem>
                                <strong>Log name</strong> :
                                {{ activityLog?.log_name || 'N/A' }}
                            </BListGroupItem>
                            <BListGroupItem>
                                <strong>Description</strong> :
                                {{ activityLog?.description || 'N/A' }}
                            </BListGroupItem>
                            <BListGroupItem>
                                <strong>Causer</strong> :
                                {{ activityLog?.causer?.name || 'System' }}
                            </BListGroupItem>
                            <BListGroupItem>
                                <strong>Batch uuid</strong> :
                                {{ activityLog?.batch_uuid || 'N/A' }}
                            </BListGroupItem>
                        </BListGroup>

                        <BRow class="g-3">
                            <BCol md="6" v-for="(property, propertyIndex) in parsedProperties" :key="propertyIndex">
                                <div class="border border-1 p-2 rounded-2 h-100">
                                    <h4 class=" text-center border-bottom border-bottom-1">
                                        {{ titleFormat(propertyIndex) }}
                                    </h4>
                                    <ActivityLogModelPropertieAttributes :property="property" :activityLog="activityLog" />
                                </div>
                            </BCol>
                        </BRow>

                    </BCard>
                </BCol>


                <BCol md="12">
                    <BCard header="System information" header-tag="header">
                        <BCardBody class="p-2">
                            <BListGroup flush>
                                <BListGroupItem>
                                    <strong>Created at</strong> :
                                    {{ activityLog?.created_at ? formatDateTime(activityLog?.created_at) : 'N/A' }}
                                </BListGroupItem>
                            </BListGroup>

                        </BCardBody>
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard>
                        <BButtonGroup>
                            <BButton variant="danger" @click="showDeleteModal = true">
                                <FontAwesomeIcon icon="trash" class="me-2" /> Delete
                            </BButton>
                        </BButtonGroup>

                        <BModal v-model="showDeleteModal" id="deleteConfirmationModal"
                            title="Delete Confirmation" @ok="handleDelete" :ok-disabled="deleting" ok-title="Delete"
                            cancel-title="Cancel" ok-variant="danger" cancel-variant="secondary">
                            <template #ok-content>
                                <BSpinner v-if="deleting" small class="me-2" label="Deleting..." />
                                Delete
                            </template>
                            Are you sure you want to delete this activity log? This action cannot be undone.
                        </BModal>
                    </BCard>
                </BCol>
            </BRow>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import ActivityLogModelPropertieAttributes from '@/components/back-office/activity-log/ActivityLogModelPropertieAttributes.vue'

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
const pageReady = inject("pageReady")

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

    intertiaJsRoute.delete(route('back-office.activity-logs.delete', { slug: activityLog?.slug }), {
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

    pageReady.value = true
})
</script>
