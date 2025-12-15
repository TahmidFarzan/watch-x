<template>

    <div class="text-muted small mb-1" v-if="upload?.upload_category">
        <p class="m-0" v-if="upload?.upload_category">
            <strong>Category : </strong>
            <BLink :href="upload?.upload_category?.public_url" variant="info" class="text-decoration-none">
                {{ upload?.upload_category?.name_tree }}
            </BLink>
        </p>
    </div>

    <div class="text-muted small" v-if="upload?.upload_tags && showUploadTag">
        <strong>Tags : </strong>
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
