<script setup>

import { ref } from 'vue'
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
const isBriefExpanded = ref(false)

function toggleBrief() {
    isBriefExpanded.value = !isBriefExpanded.value
}

function goToUpload() {
    if (!upload?.public_url) return
    router.visit(upload.public_url)
}
</script>

<template>
    <div class="card upload-card-2 h-100" :class="{ 'stable-layout': stableLayout }" body-class="p-2" role="button"
        @click="goToUpload">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4 col-lg-3">
                    <div class="image-box">
                        <MediaBlurImage :src="upload?.feature_image_url" :alt="upload?.name" :loading="imageLoading"
                            :fetchPriority="imageFetchPriority" width="240" height="360" />
                    </div>
                </div>

                <div class="col-md-8 col-lg-9">
                    <div class="mt-2">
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

                        <p class="brief text-muted" :class="{ expanded: isBriefExpanded }" @click.stop="toggleBrief">
                            {{ upload?.brief }}
                        </p>

                        <div @click.stop>
                            <UploadMetaView :upload="upload" />
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</template>

<style scoped>
.upload-card-2 {
    overflow: hidden;
    border-radius: 8px;
    color: var(--cinema-text);
    background: var(--cinema-surface);
    border: 1px solid var(--cinema-border);
    box-shadow: var(--cinema-shadow-card);
    cursor: pointer;
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}

.upload-card-2:hover {
    transform: translateY(-4px);
    border-color: var(--cinema-accent-border);
    box-shadow: var(--cinema-shadow-card-hover);
}

.upload-card-2 .image-box {
    width: 100%;
    aspect-ratio: 2 / 3;
    background: var(--cinema-poster-bg);
    overflow: hidden;
    border-radius: 6px;
}

.upload-card-2 .image-box :deep(img),
.upload-card-2 .image-box :deep(.real) {
    object-fit: cover;
}

.upload-card-2 .card-title {
    font-size: clamp(1.05rem, 2vw, 1.35rem);
    font-weight: 800;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}


.upload-card-2 .card-title-link {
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

.upload-card-2:hover .card-title-link {
    color: var(--cinema-text-strong);
    background-size: 100% 1px;
}

.upload-card-2 .brief {
    color: var(--cinema-text-subtle) !important;
    font-size: 0.9rem;
    line-height: 1.5;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    cursor: pointer;
}

.upload-card-2 .brief.expanded {
    -webkit-line-clamp: unset;
    overflow: visible;
}

.upload-card-2.stable-layout .card-body {
    min-height: 100%;
}

.upload-card-2.stable-layout .brief {
    min-height: calc(0.9rem * 1.5 * 2);
}

.upload-card-2.stable-layout .card-title {
    min-height: calc(1.05rem * 1.3 * 2);
}

.upload-card-2.stable-layout .col-md-8 > div > div:first-child {
    min-height: 30px;
}

.upload-card-2.stable-layout .col-md-8 > div > div:last-child {
    min-height: 26px;
}

@media (max-width: 767px) {
    .upload-card-2 .image-box {
        max-width: 230px;
        margin: 0 auto;
    }
}
</style>
