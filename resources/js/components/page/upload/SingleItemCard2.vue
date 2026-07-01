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
    <div class="card shadow-sm upload-card-2 h-100 shadow-sm" body-class="p-2" role="button" @click="goToUpload">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4 col-lg-3">
                    <div class="image-box">
                        <MediaBlurImage :src="upload?.feature_image_url" :alt="upload?.name" />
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
                            <a :href="upload?.public_url" class="text-dark text-decoration-none card-title" @click.stop>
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
    border-radius: 12px;
    cursor: pointer;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}

.upload-card-2:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
}

.upload-card-2 .image-box {
    width: 100%;
    aspect-ratio: 16 / 9;
    background: #f4f4f4;
    overflow: hidden;
    border-radius: 10px;
}

.upload-card-2 .card-title {
    font-size: 0.95rem;
    font-weight: 600;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}


.upload-card-2 .card-title {
    background: none;
}

.upload-card-2 .card-title a {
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

.upload-card-2:hover .card-title a {
    color: #0d6efd;
    background-size: 100% 1px;
}

.upload-card-2 .brief {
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
</style>
