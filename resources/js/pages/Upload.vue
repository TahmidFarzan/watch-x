<template>

    <Head>
        <title>{{ upload?.name }}</title>
        <meta name="description" :content="upload?.seo_brief" />
        <link rel="canonical" :href="upload?.public_url" />
    </Head>

    <div class="dynamic-page">
        <BRow class="g-3">

            <!-- MAIN CARD -->
            <BCol md="12">
                <BCard>
                    <BRow class="g-4 align-items-start">

                        <BCol md="4" class="text-center">
                            <div v-if="upload?.feature_image_url" class="upload-thumb-small" @click="openLightbox">
                                <BlurImage :src="upload.feature_image_url" />
                            </div>
                        </BCol>

                        <!-- CONTENT -->
                        <BCol md="8">
                            <Badge :upload="upload" :showBadge="true" />

                            <h3 class="mb-1">{{ upload?.name }}</h3>

                            <p v-if="upload?.brief" class="text-muted mb-1">
                                {{ upload.brief }}
                            </p>

                            <p v-if="upload?.released_date" class="text-muted mb-2">
                                <strong>Released:</strong>
                                {{ formatDate(upload.released_date) }}
                            </p>

                            <MetaView :upload="upload" :showUploadTag="true" />
                        </BCol>

                    </BRow>
                </BCard>
            </BCol>

            <!-- DESCRIPTION -->
            <BCol md="12" v-if="upload?.description">
                <BCard>
                    <h5>Description</h5>
                    <div v-html="upload.description"></div>
                </BCard>
            </BCol>

            <!-- DOWNLOAD LINKS -->
            <BCol md="12" v-if="upload?.upload_download_links?.length">
                <BCard>
                    <h5 class="mb-3">Download Links</h5>

                    <div class="d-flex flex-wrap gap-2">
                        <BButton v-for="(link, i) in upload.upload_download_links" :key="link.id"
                            :variant="buttonVariants[i % buttonVariants.length]" size="sm" :href="link.url">
                            Download {{ i + 1 }}
                            <span v-if="link.upload_download_resolution">
                                ({{ link.upload_download_resolution.name }})
                            </span>
                        </BButton>
                    </div>
                </BCard>
            </BCol>

        </BRow>
    </div>

    <!-- LIGHTBOX (FULL IMAGE) -->
    <vue-easy-lightbox :visible="lightboxVisible" :imgs="[upload?.feature_image_url]" @hide="lightboxVisible = false" />
</template>

<script setup>
import Layout from '@/pages/layouts/PublicLayout.vue'
import MetaView from '@/components/common/upload/MetaView.vue'
import Badge from '@/components/common/upload/Badge.vue'
import BlurImage from '@/components/common/media/BlurImage.vue'

import VueEasyLightbox from 'vue-easy-lightbox'
import { Head } from '@inertiajs/vue3'
import { ref } from 'vue'
import { formatDate } from '@/composables/useDateTime'

defineOptions({ layout: Layout })

const { upload } = defineProps({
    upload: Object
})

const lightboxVisible = ref(false)

function openLightbox() {
    lightboxVisible.value = true
}

const buttonVariants = ['primary', 'success', 'info', 'secondary']
</script>

<style scoped>
.dynamic-page .upload-thumb-small {
    max-width: 240px;
    margin: 0 auto;
    cursor: zoom-in;
}

.dynamic-page .upload-thumb-small .image-blur-wrapper {
    aspect-ratio: 2 / 3;
}
</style>
