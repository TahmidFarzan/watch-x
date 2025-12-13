<template>
    <BCard v-if="uploadDownloadLink">
        <figure class="figure">
            <div class="video-container">
                <video :src="uploadDownloadLink?.url" controls class="object-fit-contain w-100"></video>
            </div>

            <BButton variant="primary" size="sm" class="mt-2" :href="uploadDownloadLink?.url" download>
                Download
            </BButton>
        </figure>
    </BCard>
</template>

<script setup>
const { uploadDownloadLink} = defineProps({
    uploadDownloadLink: { type: Object, required: true },
})
</script>
