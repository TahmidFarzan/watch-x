<template>
    <BCard v-if="uploadDownloadLink">
        <figure class="figure">
            <video :src="uploadDownloadLink?.url" controls class="object-fit-contain" width="325" height="325"></video>

            <BButton variant="primary" size="sm" class="mt-2" :href="uploadDownloadLink?.sort_url || uploadDownloadLink?.url" download>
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
