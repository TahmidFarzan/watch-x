<template>

    <Head :title="`${props.record?.name}` + ' details'" />
    <div class="dynamic-page">
        <BCard>
            <BRow class="g-3">
                <BCol md="12">
                    <BCard header="Basic information" header-tag="header">
                        <BRow class="g-3">
                            <BCol md="6">
                                <div class="p-2 border border-1 rounded-2 h-100">
                                    <BListGroup flush class="mb-2">
                                        <BListGroupItem>
                                            <strong>Name</strong> :
                                            {{ record?.name || 'Not added.' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Collection name</strong> :
                                            {{ record?.collection_name || 'Not added.' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Media type</strong> :
                                            {{ record?.media_type || 'Not added.' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>

                            <BCol md="6">
                                <div class="p-2 border border-1 rounded-2 h-100">
                                    <BListGroup flush class="mb-2">
                                        <BListGroupItem>
                                            <strong>Disk</strong> :
                                            {{ record?.disk || 'Not added.' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Mime type</strong> :
                                            {{ record?.mime_type || 'Not added.' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>File name</strong> :
                                            {{ (record?.media_type == "Upload") ? (record?.file_name || 'Not added.') :
                                                'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>

                            <BCol md="6">
                                <div class="p-2 border border-1 rounded-2 h-100">
                                    <BListGroup flush class="mb-2">
                                        <BListGroupItem>
                                            <strong>Size</strong> :
                                            {{ record?.size || 'Not added.' }}
                                        </BListGroupItem>

                                        <BListGroupItem>
                                            <strong>Order column</strong> :
                                            {{ record?.order_column || 'Not added.' }}
                                        </BListGroupItem>

                                    </BListGroup>
                                </div>
                            </BCol>

                            <BCol md="6">
                                <div class="p-2 border border-1 rounded-2 h-100">
                                    <BListGroup flush class="mb-2">
                                        <BListGroupItem>
                                            <strong>Model</strong> :
                                            {{ extractModelName(record?.model_type) || 'Not added.' }}
                                        </BListGroupItem>

                                        <BListGroupItem>
                                            <strong>Model record</strong> :
                                            <b v-if="modelData?.name" class="fw-normal">
                                                {{ modelData.name }}
                                            </b>
                                            <b class="fw-normal" v-else>Not available.</b>
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>

                            <BCol md="6">
                                <div class="p-2 border border-1 rounded-2 h-100">
                                    <BListGroup flush class="mb-2">
                                        <BListGroupItem>
                                            <strong>Conversions disk</strong> :
                                            {{ record?.conversions_disk || 'Not added.' }}
                                        </BListGroupItem>

                                        <BListGroupItem>
                                            <strong>Generated conversions: </strong>

                                            <BListGroup flush class="mb-2"
                                                v-if="record?.generated_conversions && Object.keys(record.generated_conversions).length">
                                                <template
                                                    v-if="record?.generated_conversions && Object.keys(record.generated_conversions).length">
                                                    <BListGroupItem v-for="(value, key) in record.generated_conversions"
                                                        :key="key">
                                                        <strong>{{ titleFormat(key) }}</strong>: {{ value ? 'Yes' : 'No'
                                                        }}
                                                    </BListGroupItem>
                                                </template>
                                            </BListGroup>

                                            <p v-else>Not available.</p>
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>

                            <BCol md="6">
                                <div class="p-2 border border-1 rounded-2 h-100">
                                    <BListGroup flush class="mb-2">
                                        <BListGroupItem>
                                            <strong>Custom properties: </strong>

                                            <BListGroup flush class="mb-2"
                                                v-if="record?.custom_properties && Object.keys(record.custom_properties).length">
                                                <BListGroupItem v-for="(value, key) in record.custom_properties"
                                                    :key="key">
                                                    <strong>{{ titleFormat(key) }}</strong>:
                                                    <span>
                                                        {{ value ? titleFormat(value) : "Not added." }}
                                                    </span>
                                                </BListGroupItem>
                                            </BListGroup>

                                            <p v-else>Not available.</p>
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>

                            </BCol>

                            <BCol md="6" v-if="record?.media_type == 'Url'">
                                <div class="p-2 border border-1 rounded-2 h-100">
                                    <BListGroup flush class="mb-2">
                                        <BListGroupItem>
                                            <strong>Media Url</strong> :
                                            {{ record?.url || 'Not added.' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>


                            <BCol md="12" v-if="record?.media_type == 'Upload'">
                                <div class="p-2 border border-1 rounded-2 h-100">
                                    <strong>Media</strong> :
                                    <MediaRenderer :record="record" />
                                </div>
                            </BCol>
                        </BRow>
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="System information" header-tag="header">
                        <BRow class="g-3">
                            <BCol md="6">
                                <div class="p-2 border border-1 rounded-2">
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Created at</strong> :
                                            {{ record?.created_at ? formatDateTime(record?.created_at) : 'Not added' }}
                                        </BListGroupItem>

                                        <BListGroupItem>
                                            <strong>Created by</strong> :
                                            {{ record?.created_by?.name || 'Not added' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>

                            <BCol md="6">
                                <div class="p-2 border border-1 rounded-2">
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Updated at</strong> :
                                            {{ record?.updated_at ? formatDateTime(record?.updated_at) : 'Not added' }}
                                        </BListGroupItem>

                                        <BListGroupItem>
                                            <strong>Created by</strong> :
                                            {{ record?.updated_by?.name || 'Not added' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </div>
                            </BCol>
                        </BRow>
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="Activity logs" header-tag="header">
                        <RecentActivities :model-slug="'media'" :model="record" />
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard>
                        <BButtonGroup>
                            <BButton variant="danger" @click="showDeleteModal = true">
                                <font-awesome-icon icon="trash" class="me-2" /> Delete
                            </BButton>
                        </BButtonGroup>

                        <BModal v-model="showDeleteModal" id="deleteConfirmationModal" title="Delete Confirmation"
                            @ok="handleDelete" :ok-disabled="deleting" ok-title="Delete" cancel-title="Cancel"
                            ok-variant="danger" cancel-variant="secondary">
                            <template #ok-content>
                                <BSpinner v-if="deleting" small class="me-2" label="Deleting..." />
                                Delete
                            </template>
                            Are you sure you want to delete this media? This action cannot be undone.
                        </BModal>
                    </BCard>
                </BCol>
            </BRow>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import MediaRenderer from '@/components/common/media/Renderer.vue'
import RecentActivities from '@/components/back-office/activity-log/RecentModelActivities.vue'

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faTrash } from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'
import { extractModelName, titleFormat } from '@/composables/useUtil'
import {
    fetchMediaModel
} from '@/composables/useSystemApi'

FontAwesomeLibrary.add(faTrash)

defineOptions({ layout: Layout })

const props = defineProps({
    record: Object,
})

const pageReady = inject("pageReady")

const modelData = ref(null)
const deleting = ref(false)
const showDeleteModal = ref(false)

function handleDelete() {
    if (deleting.value) return

    deleting.value = true

    intertiaJsRoute.delete(route('back-office.medias.delete', { slug: props.media?.slug }), {
        onFinish: () => {
            deleting.value = false
            showDeleteModal.value = false
        },
    })
}

onMounted(async () => {
    if (props.media?.model_type && props.media?.model_id > 0) {
        modelData.value = await fetchMediaModel(props.media?.model_type, props.media?.model_id)
    }

    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Medias', href: route('back-office.medias.index') },
                { text: `${props.record?.name}` + " details", active: true }
            ],
        })
    )
    pageReady.value = true;
})

</script>
