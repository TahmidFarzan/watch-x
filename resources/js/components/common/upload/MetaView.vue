<template>
    <div class="text-muted small mb-1" v-if="upload?.upload_type">
        <BBadge class="p-2 m-0 bg-secondary" v-if="upload?.upload_type">
            <strong>Type : </strong>
            {{ upload?.upload_type?.name }}
        </BBadge>
    </div>

    <div class="text-muted small mb-1" v-if="upload?.upload_category">
        <p class="p-2 m-0" v-if="upload?.upload_category">
            <strong>Category : </strong>
            <BLink :href="upload?.upload_category?.public_url" variant="info" class="text-decoration-none">
                {{ upload?.upload_category?.name_tree }}
            </BLink>
        </p>
    </div>

    <div class="text-muted small" v-if="upload?.upload_tags && showUploadTag">
        <div v-for="uploadTag in upload?.upload_tags || []" :key="uploadTag?.id" class="badge bg-primary p-2 me-1 mb-1">
            <BLink :href="uploadTag?.public_url" class="text-decoration-none text-white">
                {{ uploadTag?.name }}
            </BLink>
        </div>
    </div>

</template>


<script setup>
const { upload, showUploadTag } = defineProps({
    upload: { type: Object, required: true },
    showUploadTag: { type: Boolean, default: false }
})
</script>
