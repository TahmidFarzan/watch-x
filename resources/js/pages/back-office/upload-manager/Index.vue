<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'

import { onMounted, nextTick, inject } from 'vue'
import { Head } from '@inertiajs/vue3'

defineOptions({ layout: Layout })

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Upload manager', active: true },
            ],
        })
    )
})
</script>

<template>

    <Head title="Upload manager" />
    <div class="dynamic-page back-office-upload-manager-index-page">
        <div class="border border-1 rounded-2 p-2">
            <div class="row g-3">
                <div class="col-sm-6 col-md-6 col-lg-3">
                    <div class="d-flex justify-content-center">
                        <a :href="route('back-office.upload-manager.categories.index')" rel="noopener"
                            class="btn btn-link">
                            <figure class="figure">
                                <img :src="'/uploads/icons/upload/upload-categories.png'"
                                    class="img-fluid img-thumbnail" width="225" height="225" />
                                <figcaption class="figure-caption text-center">Categories</figcaption>
                            </figure>
                        </a>
                    </div>
                </div>

                <div class="col-sm-6 col-md-6 col-lg-3">
                    <div class="d-flex justify-content-center">
                        <a :href="route('back-office.upload-manager.tags.index')" rel="noopener" class="btn btn-link">
                            <figure class="figure">
                                <img :src="'/uploads/icons/upload/upload-tags.png'"
                                    class="img-fluid img-thumbnail" width="225" height="225" />
                                <figcaption class="figure-caption text-center">Tag</figcaption>
                            </figure>
                        </a>
                    </div>
                </div>

                <div class="col-sm-6 col-md-6 col-lg-3">
                    <div class="d-flex justify-content-center">
                        <a :href="route('back-office.upload-manager.download-resolutions.index')" rel="noopener"
                            class="btn btn-link">
                            <figure class="figure">
                                <img :src="'/uploads/icons/upload/upload-download-resolution.png'"
                                    class="img-fluid img-thumbnail" width="225" height="225" />
                                <figcaption class="figure-caption text-center">Upload Download Resolutions
                                </figcaption>
                            </figure>
                        </a>
                    </div>
                </div>

                <div class="col-sm-6 col-md-6 col-lg-3">
                    <div class="d-flex justify-content-center">
                        <a :href="route('back-office.upload-manager.download-resolutions.index')" rel="noopener"
                            class="btn btn-link">
                            <figure class="figure">
                                <img :src="'/uploads/icons/upload/upload.png'" class="img-fluid img-thumbnail"
                                    width="225" height="225" />
                                <figcaption class="figure-caption text-center">Uploads</figcaption>
                            </figure>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
