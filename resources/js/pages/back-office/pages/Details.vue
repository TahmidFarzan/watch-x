<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, router } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library } from '@fortawesome/fontawesome-svg-core'

import {
    faTrash, faPen, faEye, faEyeSlash
} from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'

import {
    canUpdatePage,
    canTrashPage,
    canRestorePage,
    canDeletePage
} from '@/composables/useUserPermissions'

library.add(faTrash, faPen, faEye, faEyeSlash)

defineOptions({ layout: Layout })

const { page } = defineProps({
    page: Object,
})

const authUser = inject("authUser")

const showDeleteModal = ref(false)

const deleteProcessing = ref(false)
const activeProcessing = ref(false)
const inactiveProcessing = ref(false)

const handleDelete = () => {
    deleteProcessing.value = true

    router.delete(route('back-office.pages.delete', { slug: page?.slug }), {
        onFinish: () => {
            deleteProcessing.value = false
            showDeleteModal.value = false
        }
    })
}

const handleActive = () => {
    activeProcessing.value = true

    router.patch(route('back-office.pages.restore', { slug: page?.slug }), {
        onFinish: () => {
            activeProcessing.value = false
        }
    })
}

const handleInactive = () => {
    inactiveProcessing.value = true

    router.patch(route('back-office.pages.trash', { slug: page?.slug }), {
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
                { text: 'Pages', href: route('back-office.pages.index') },
                { text: `${page?.title} details`, active: true }
            ],
        })
    )
})
</script>

<template>

    <Head :title="`${page?.title} details`" />

    <div class="dynamic-page">

        <BCard>

            <BRow class="g-3">

                <BCol md="12">
                    <BCard header="Basic Information" header-tag="header">

                        <BListGroup flush>

                            <BListGroupItem>
                                <strong>Title</strong>: {{ page?.title || 'N/A' }}
                            </BListGroupItem>

                            <BListGroupItem>
                                <strong>Default Use As</strong>: {{ page?.default_use_as || 'N/A' }}
                            </BListGroupItem>

                            <BListGroupItem>
                                <strong>Published</strong>: {{ page?.is_published ? 'Yes' : 'No' }}
                            </BListGroupItem>

                            <BListGroupItem>
                                <strong>Default</strong>: {{ page?.is_default ? 'Yes' : 'No' }}
                            </BListGroupItem>

                        </BListGroup>

                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="System Information" header-tag="header">

                        <BRow class="g-3">

                            <BCol md="6">
                                <BCard>
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Created At</strong>: {{ formatDateTime(page?.created_at) || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Created By</strong>: {{ page?.created_by?.name || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </BCard>
                            </BCol>

                            <BCol md="6">
                                <BCard>
                                    <BListGroup flush>
                                        <BListGroupItem>
                                            <strong>Updated At</strong>: {{ formatDateTime(page?.updated_at) || 'N/A' }}
                                        </BListGroupItem>
                                        <BListGroupItem>
                                            <strong>Updated By</strong>: {{ page?.updated_by?.name || 'N/A' }}
                                        </BListGroupItem>
                                    </BListGroup>
                                </BCard>
                            </BCol>

                        </BRow>

                    </BCard>
                </BCol>

                <BCol md="12" v-if="!page?.is_default">
                    <BCard header="Content Body" header-tag="header">
                        <div v-html="page?.body || 'N/A'"></div>
                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="Tree" header-tag="header">

                        <div class="d-flex flex-wrap gap-2">
                            <span v-for="node in page?.bloodline || []" :key="node.id" class="badge bg-primary">
                                {{ node.title }}
                            </span>
                        </div>

                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="SEO Information" header-tag="header">

                        <BListGroup flush>

                            <BListGroupItem>
                                <strong>SEO Title</strong>: {{ page?.seo_title || 'N/A' }}
                            </BListGroupItem>

                            <BListGroupItem>
                                <strong>SEO Brief</strong>: {{ page?.seo_brief || 'N/A' }}
                            </BListGroupItem>

                            <BListGroupItem>
                                <strong>SEO Keywords</strong>: {{ page?.seo_keywords || 'N/A' }}
                            </BListGroupItem>

                        </BListGroup>

                    </BCard>
                </BCol>

                <!-- ACTIONS -->
                <BCol md="12">
                    <BCard>

                        <BButtonGroup>

                            <BButton v-if="canUpdatePage(authUser, page)" variant="outline-primary"
                                :href="route('back-office.pages.edit', { slug: page?.slug })">
                                <FontAwesomeIcon icon="pen" class="me-2" />
                                Edit
                            </BButton>

                            <BButton v-if="page?.is_published && canUpdatePage(authUser, page)"
                                variant="outline-secondary" @click="handleInactive" :disabled="inactiveProcessing">

                                <FontAwesomeIcon icon="eye-slash" class="me-2" />
                                Inactive
                            </BButton>

                            <BButton v-if="!page?.is_published && canUpdatePage(authUser, page)"
                                variant="outline-success" @click="handleActive" :disabled="activeProcessing">

                                <FontAwesomeIcon icon="eye" class="me-2" />
                                Active
                            </BButton>

                            <BButton v-if="canDeletePage(authUser, page)" variant="outline-danger"
                                @click="showDeleteModal = true">
                                <FontAwesomeIcon icon="trash" class="me-2" />
                                Delete
                            </BButton>

                        </BButtonGroup>

                    </BCard>
                </BCol>

            </BRow>

        </BCard>

    </div>

    <BModal v-if="canDeletePage(authUser, page)" v-model="showDeleteModal" title="Delete Confirmation">

        <BListGroup flush>

            <BListGroupItem>
                <strong>{{ page?.title }}</strong>
            </BListGroupItem>

            <BListGroupItem>
                This action cannot be undone.
            </BListGroupItem>

            <BListGroupItem>
                Are you sure you want to delete this page?
            </BListGroupItem>

        </BListGroup>

        <div class="d-flex justify-content-end gap-2 mt-3">
            <BButton variant="secondary" @click="showDeleteModal = false">Cancel</BButton>
            <BButton variant="danger" @click="handleDelete" :disabled="deleteProcessing">
                Delete
            </BButton>
        </div>

    </BModal>

</template>
