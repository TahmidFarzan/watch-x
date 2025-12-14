<template>
    <BCard class="upload-card h-100 shadow-sm" body-class="p-2">
        <div class="image-box">
            <BlurImage :src="upload?.feature_image_url" :alt="upload?.name"/>
        </div>

        <div class="mt-2">
            <Badge :upload="upload" :showBadge="true" />

            <BCardTitle class="mt-1 mb-1">
                <BLink
                    :href="upload?.public_url"
                    class="text-dark text-decoration-none card-title"
                >
                    {{ upload?.name }}
                </BLink>
            </BCardTitle>

            <MetaView :upload="upload" />
        </div>
    </BCard>
</template>

<script setup>
import MetaView from './MetaView.vue'
import Badge from './Badge.vue'
import BlurImage from '@/components/common/media/BlurImage.vue'

const { upload } = defineProps({
    upload: { type: Object, required: true }
})
</script>

<style scoped>
.upload-card {
    border-radius: 12px;
}

/* Standard image size */
.upload-card .image-box {
    width: 100%;
    aspect-ratio: 16 / 9; /* standard card size */
    background: #f4f4f4; /* fallback background */
    overflow: hidden;
    border-radius: 10px;
}

/* Title consistency */
.upload-card .card-title {
    font-size: 0.95rem;
    font-weight: 600;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
