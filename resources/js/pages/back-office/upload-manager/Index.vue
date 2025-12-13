<template>
    <Head title="Upload manager" />
    <div class="dynamic-page">
        <BCard>
            <BRow class="g-3">
                <BCol md="4">
                    <div class="d-flex justify-content-center">
                        <BLink :href="route('back-office.upload-manager.categories.index')" rel="noopener" class="btn btn-link">
                            <figure class="figure">
                                <img src="/public/uploads/icons/upload/upload-categories.png" class="img-fluid img-thumbnail"
                                    width="225" height="225" />
                                <figcaption class="figure-caption text-center">Categories</figcaption>
                            </figure>
                        </BLink>
                    </div>
                </BCol>

                <BCol md="4">
                    <div class="d-flex justify-content-center">
                        <BLink :href="route('back-office.upload-manager.tags.index')" rel="noopener" class="btn btn-link">
                            <figure class="figure">
                                <img src="/public/uploads/icons/upload/upload-tags.png" class="img-fluid img-thumbnail"
                                    width="225" height="225" />
                                <figcaption class="figure-caption text-center">Tag</figcaption>
                            </figure>
                        </BLink>
                    </div>
                </BCol>

                <BCol md="4">
                    <div class="d-flex justify-content-center">
                        <BLink :href="route('back-office.upload-manager.download-resolutions.index')" rel="noopener" class="btn btn-link">
                            <figure class="figure">
                                <img src="/public/uploads/icons/upload/upload-download-resolution.png" class="img-fluid img-thumbnail"
                                    width="225" height="225" />
                                <figcaption class="figure-caption text-center">Upload download resolutions</figcaption>
                            </figure>
                        </BLink>
                    </div>
                </BCol>

                <BCol md="4">
                    <div class="d-flex justify-content-center">
                        <BLink href="route('back-office.upload-manager.download-resolutions.index')" rel="noopener" class="btn btn-link">
                            <figure class="figure">
                                <img src="/public/uploads/icons/upload/upload.png" class="img-fluid img-thumbnail"
                                    width="225" height="225" />
                                <figcaption class="figure-caption text-center">Uploads</figcaption>
                            </figure>
                        </BLink>
                    </div>
                </BCol>
            </BRow>

        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'

import { onMounted, nextTick, inject } from 'vue'
import { Head } from '@inertiajs/vue3'

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

onMounted(async () => {
    // After all data is loaded, set breadcrumbs
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Upload manager', active: true },
            ],
        })
    )

    pageReady.value = true
})
</script>
