<script setup>
import UploadMetaView from './MetaView.vue'
import UploadBadge from './Badge.vue'
import MediaBlurImage from '@/components/common/media/BlurImage.vue'
import { router } from '@inertiajs/vue3'

const { upload } = defineProps({
    upload: { type: Object, required: true },

    showTrendingBadge: { type: Boolean, default: true },
    showLatestReleaseBadge: { type: Boolean, default: true },
    showPopulerBadge: { type: Boolean, default: true },
    showLatestAddedBadge: { type: Boolean, default: true },
    stableLayout: { type: Boolean, default: false },
    imageLoading: { type: String, default: 'lazy' },
    imageFetchPriority: { type: String, default: 'auto' },
})

function goToUpload() {
    if (!upload?.public_url) return
    router.visit(upload.public_url)
}
</script>

<template>
    <div class="card upload-card h-100" :class="{ 'stable-layout': stableLayout }" body-class="p-2" role="button"
        @click="goToUpload">
        <div class="card-body">

            <div class="image-box">
                <MediaBlurImage :src="upload?.feature_image_url" :alt="upload?.name" :loading="imageLoading"
                    :fetchPriority="imageFetchPriority" width="320" height="480" />
            </div>

            <div class="content-stack mt-3">

                <div @click.stop>
                    <UploadBadge :upload="upload" :showBadge="true" :showTrendingBadge="showTrendingBadge"
                        :showLatestReleaseBadge="showLatestReleaseBadge" :showPopulerBadge="showPopulerBadge"
                        :showLatestAddedBadge="showLatestAddedBadge" />
                </div>


                <h5 class="card-title mt-1 mb-1">
                    <a :href="upload?.public_url" class="text-decoration-none card-title-link" @click.stop>
                        {{ upload?.name }}
                    </a>
                </h5>


                <div @click.stop>
                    <UploadMetaView :upload="upload" />
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.upload-card {
    overflow: hidden;
    border-radius: 8px;
    color: var(--cinema-text);
    background: var(--cinema-surface);
    border: 1px solid var(--cinema-border);
    box-shadow: var(--cinema-shadow-card);
    cursor: pointer;
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}

.upload-card:hover {
    transform: translateY(-4px);
    border-color: var(--cinema-accent-border);
    box-shadow: var(--cinema-shadow-card-hover);
}

.upload-card .image-box {
    width: 100%;
    aspect-ratio: 2 / 3;
    background: var(--cinema-poster-bg);
    overflow: hidden;
    border-radius: 6px;
    position: relative;
}

.upload-card .image-box::after {
    content: "";
    position: absolute;
    inset: auto 0 0;
    height: 42%;
    background: linear-gradient(180deg, transparent, var(--cinema-overlay-strong));
    pointer-events: none;
}

.upload-card .image-box :deep(img),
.upload-card .image-box :deep(.real) {
    object-fit: cover;
}

.upload-card .card-title {
    font-size: 1rem;
    font-weight: 750;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}


.upload-card .card-title-link {
    display: inline-block;
    position: relative;
    color: var(--cinema-text);
    text-decoration: none;
    background-image: linear-gradient(currentColor, currentColor);
    background-size: 0% 1px;
    background-position: 0 100%;
    background-repeat: no-repeat;
    transition: color 0.2s ease, background-size 0.25s ease;
}

.upload-card:hover .card-title-link {
    color: var(--cinema-text-strong);
    background-size: 100% 1px;
}

.upload-card .content-stack {
    min-height: 112px;
}

.upload-card.stable-layout .card-body {
    display: flex;
    flex-direction: column;
    min-height: 100%;
}

.upload-card.stable-layout .content-stack {
    min-height: 118px;
}

.upload-card.stable-layout .content-stack > div:first-child {
    min-height: 30px;
}

.upload-card.stable-layout .content-stack > div:last-child {
    min-height: 26px;
}
</style>
