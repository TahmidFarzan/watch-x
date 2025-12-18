<template>
    <BCard class="upload-card h-100 shadow-sm" body-class="p-2" role="button" @click="goToUpload">
        <!-- IMAGE -->
        <div class="image-box">
            <MediaBlurImage :src="upload?.feature_image_url" :alt="upload?.name" />
        </div>

        <div class="mt-2">
            <!-- BADGE (STOP CLICK) -->
            <div @click.stop>
                <UploadBadge :upload="upload" :showBadge="true" :showTrendingBadge="showTrendingBadge" :showLatestReleaseBadge="showLatestReleaseBadge" :showPopulerBadge="showPopulerBadge" :showLatestAddedBadge="showLatestAddedBadge"/>
            </div>

            <!-- TITLE -->
            <BCardTitle class="mt-1 mb-1">
                <BLink :href="upload?.public_url" class="text-dark text-decoration-none card-title" @click.stop>
                    {{ upload?.name }}
                </BLink>
            </BCardTitle>

            <!-- META (STOP CLICK) -->
            <div @click.stop>
                <UploadMetaView :upload="upload" />
            </div>
        </div>
    </BCard>
</template>

<script setup>
import UploadMetaView from './UploadMetaView.vue'
import UploadBadge from './UploadBadge.vue'
import MediaBlurImage from '@/components/common/media/MediaBlurImage.vue'
import { router } from '@inertiajs/vue3'

const { upload } = defineProps({
    upload: { type: Object, required: true },

    showTrendingBadge: { type: Boolean, default: true },
    showLatestReleaseBadge: { type: Boolean, default: true },
    showPopulerBadge: { type: Boolean, default: true },
    showLatestAddedBadge: { type: Boolean, default: true },
})

function goToUpload() {
    if (!upload?.public_url) return
    router.visit(upload.public_url)
}
</script>

<style scoped>
.upload-card {
    border-radius: 12px;
    cursor: pointer;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}

.upload-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
}

.upload-card .image-box {
    width: 100%;
    aspect-ratio: 16 / 9;
    background: #f4f4f4;
    overflow: hidden;
    border-radius: 10px;
}

.upload-card .card-title {
    font-size: 0.95rem;
    font-weight: 600;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Wrapper does nothing */
.upload-card .card-title {
    background: none;
}

.upload-card .card-title a {
    display: inline-block;
    position: relative;
    color: inherit;
    text-decoration: none;
    background-image: linear-gradient(currentColor, currentColor);
    background-size: 0% 1px;
    background-position: 0 100%;
    background-repeat: no-repeat;
    transition: color 0.2s ease, background-size 0.25s ease;
}

.upload-card:hover .card-title a {
    color: #0d6efd;
    background-size: 100% 1px;
}
</style>
