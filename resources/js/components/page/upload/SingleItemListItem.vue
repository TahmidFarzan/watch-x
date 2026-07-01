
<script setup>
import { router } from '@inertiajs/vue3'

const { upload } = defineProps({
    upload: { type: Object, required: true }
})

function goToUpload() {
    if (!upload?.public_url) return
    router.visit(upload.public_url)
}
</script>

<template>
    <div class="list-item" role="button" @click="goToUpload">
        <h6 class="title">
            <a :href="upload?.public_url" class="text-decoration-none" @click.stop>
                {{ upload?.name }}
            </a>
        </h6>
    </div>
</template>


<style scoped>
.list-item {
    display: flex;
    gap: 14px;
    padding: 10px 12px;
    border-radius: 8px;
    cursor: pointer;
    background: var(--cinema-surface-faint);
    border: 1px solid var(--cinema-border-soft);
    transition: background-color 0.15s ease, border-color 0.15s ease;
}

.list-item:hover {
    background-color: var(--cinema-accent-hover-bg);
    border-color: var(--cinema-accent-soft);
}

.list-item .image-box {
    width: 150px;
    aspect-ratio: 16 / 9;
    border-radius: 8px;
    overflow: hidden;
    background: var(--cinema-poster-bg);
    flex-shrink: 0;
}

.list-item .content {
    flex: 1;
    min-width: 0;
}

.list-item .title {
    margin: 4px 0;
    font-size: 0.95rem;
    font-weight: 600;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.list-item .title a {
    color: var(--cinema-text-soft);
    background-image: linear-gradient(currentColor, currentColor);
    background-size: 0% 1px;
    background-position: 0 100%;
    background-repeat: no-repeat;
    transition: color 0.2s ease, background-size 0.25s ease;
}

.list-item:hover .title a {
    color: var(--cinema-text-strong);
    background-size: 100% 1px;
}
</style>
