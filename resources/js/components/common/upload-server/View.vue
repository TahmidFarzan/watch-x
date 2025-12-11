<template>
    <BCard v-if="uploadServer">
        <figure class="figure">
            <video :src="uploadServer?.url" controls class="object-fit-contain" width="325" height="325"></video>

            <BButton variant="primary" size="sm" class="mt-2" :href="uploadServer?.sort_url || uploadServer?.url" download>
                Download
            </BButton>
        </figure>
    </BCard>
</template>

<script setup>
const { uploadServer} = defineProps({
    uploadServer: { type: Object, required: true },
})
</script>
