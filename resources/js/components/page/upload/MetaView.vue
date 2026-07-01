<script setup>
const { upload, showUploadTag } = defineProps({
    upload: { type: Object, required: true },
    showUploadTag: { type: Boolean, default: false }
})
</script>

<template>

    <div class="upload-meta text-muted small mb-1" v-if="upload?.upload_category">
        <p class="m-0" v-if="upload?.upload_category">
            <strong>Category:</strong>
            <a :href="upload?.upload_category?.public_url" variant="info" class="text-decoration-none">
                {{ upload?.upload_category?.name_tree }}
            </a>
        </p>
    </div>

    <div class="upload-meta text-muted small" v-if="upload?.upload_tags && showUploadTag">
        <strong>Tags:</strong>
        <div v-for="uploadTag in upload?.upload_tags || []" :key="uploadTag?.id" class="tag-pill">
            <a :href="uploadTag?.public_url" class="text-decoration-none">
                {{ uploadTag?.name }}
            </a>
        </div>
    </div>

</template>

<style scoped>
.upload-meta {
    line-height: 1.6;
}

.upload-meta strong {
    color: var(--cinema-text-soft);
    margin-right: 0.25rem;
}

.upload-meta a {
    color: var(--cinema-sky);
}

.upload-meta a:hover {
    color: var(--cinema-text-strong);
}

.tag-pill {
    display: inline-flex;
    align-items: center;
    margin: 0 0.35rem 0.35rem 0;
    padding: 0.35rem 0.58rem;
    border-radius: 999px;
    background: var(--cinema-blue-soft);
    border: 1px solid var(--cinema-blue-border);
}

.tag-pill a {
    color: var(--cinema-blue-text);
}
</style>
