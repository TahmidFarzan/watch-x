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

    <div class="dynamic-page back-office-pages-details-page">

        <div class="card shadow-sm"><div class="card-body">

            <div class="row g-3">

                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-header fw-semibold">Basic Information</div><div class="card-body">

                        <ul class="list-group list-group-flush">

                            <li class="list-group-item">
                                <strong>Title</strong>: {{ page?.title || 'N/A' }}
                            </li>

                            <li class="list-group-item">
                                <strong>Default Use As</strong>: {{ page?.default_use_as || 'N/A' }}
                            </li>

                            <li class="list-group-item">
                                <strong>Published</strong>: {{ page?.is_published ? 'Yes' : 'No' }}
                            </li>

                            <li class="list-group-item">
                                <strong>Default</strong>: {{ page?.is_default ? 'Yes' : 'No' }}
                            </li>

                        </ul>

                    </div></div>
                </div>

                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-header fw-semibold">System Information</div><div class="card-body">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="card shadow-sm"><div class="card-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <strong>Created At</strong>: {{ formatDateTime(page?.created_at) || 'N/A' }}
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Created By</strong>: {{ page?.created_by?.name || 'N/A' }}
                                        </li>
                                    </ul>
                                </div></div>
                            </div>

                            <div class="col-md-6">
                                <div class="card shadow-sm"><div class="card-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <strong>Updated At</strong>: {{ formatDateTime(page?.updated_at) || 'N/A' }}
                                        </li>
                                        <li class="list-group-item">
                                            <strong>Updated By</strong>: {{ page?.updated_by?.name || 'N/A' }}
                                        </li>
                                    </ul>
                                </div></div>
                            </div>

                        </div>

                    </div></div>
                </div>

                <div v-if="!page?.is_default" class="col-md-12">
                    <div class="card shadow-sm"><div class="card-header fw-semibold">Content Body</div><div class="card-body">
                        <div v-html="page?.body || 'N/A'"></div>
                    </div></div>
                </div>

                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-header fw-semibold">Tree</div><div class="card-body">

                        <div class="d-flex flex-wrap gap-2">
                            <span v-for="node in page?.bloodline || []" :key="node.id" class="badge bg-primary">
                                {{ node.title }}
                            </span>
                        </div>

                    </div></div>
                </div>

                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-header fw-semibold">SEO Information</div><div class="card-body">

                        <ul class="list-group list-group-flush">

                            <li class="list-group-item">
                                <strong>SEO Title</strong>: {{ page?.seo_title || 'N/A' }}
                            </li>

                            <li class="list-group-item">
                                <strong>SEO Brief</strong>: {{ page?.seo_brief || 'N/A' }}
                            </li>

                            <li class="list-group-item">
                                <strong>SEO Keywords</strong>: {{ page?.seo_keywords || 'N/A' }}
                            </li>

                        </ul>

                    </div></div>
                </div>


                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-body">

                        <div class="btn-group">

                            <a v-if="canUpdatePage(authUser, page)" :href="route('back-office.pages.edit', { slug: page?.slug })" class="btn btn-outline-primary">
                                <FontAwesomeIcon icon="pen" class="me-2" />
                                Edit
                            </a>

                            <button v-if="page?.is_published && canUpdatePage(authUser, page)" @click="handleInactive" :disabled="inactiveProcessing" class="btn btn-outline-secondary" type="button">

                                <FontAwesomeIcon icon="eye-slash" class="me-2" />
                                Inactive
                            </button>

                            <button v-if="!page?.is_published && canUpdatePage(authUser, page)" @click="handleActive" :disabled="activeProcessing" class="btn btn-outline-success" type="button">

                                <FontAwesomeIcon icon="eye" class="me-2" />
                                Active
                            </button>

                            <button v-if="!page?.is_published && canDeletePage(authUser, page)" @click="showDeleteModal = true" class="btn btn-outline-danger" type="button">
                                <FontAwesomeIcon icon="trash" class="me-2" />
                                Delete
                            </button>

                        </div>

                    </div></div>
                </div>

            </div>

        </div></div>

    </div>

    <div v-if="showDeleteModal" class="modal fade show d-block" tabindex="-1" role="dialog" aria-modal="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow">
                    <div class="modal-header">
                        <h5 class="modal-title">Delete Confirmation</h5>
                        <button type="button" class="btn-close" aria-label="Close" @click="showDeleteModal = false"></button>
                    </div>
                    <div class="modal-body">
<ul class="list-group list-group-flush">

            <li class="list-group-item">
                <strong>{{ page?.title }}</strong>
            </li>

            <li class="list-group-item">
                This action cannot be undone.
            </li>

            <li class="list-group-item">
                Are you sure you want to delete this page?
            </li>

        </ul>

        <div class="d-flex justify-content-end gap-2 mt-3">
            <button @click="showDeleteModal = false" class="btn btn-secondary" type="button">Cancel</button>
            <button @click="handleDelete" :disabled="deleteProcessing" class="btn btn-danger" type="button">
                Delete
            </button>
        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" @click="showDeleteModal = false">Cancel</button>
                        <button type="button" class="btn btn-primary" @click="showDeleteModal = false">OK</button>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="showDeleteModal" class="modal-backdrop fade show"></div>

</template>
