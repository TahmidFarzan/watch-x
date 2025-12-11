<template>
    <BCard class="mb-2" v-if="uploadServer">

        <div :class="isCenterPlacement ? 'd-flex justify-content-center' : ''">
            <figure class="figure m-0">

                <BImg v-if="uploadServer?.upload?.uploadType?.name === 'Image'" :src="uploadServer.url"
                    class="img-fluid img-feature" width="325" height="325" />

                <video v-else-if="uploadServer?.upload?.uploadType?.name === 'Video'" :src="uploadServer.url" controls
                    class="img-fluid" width="325" height="325"></video>

                <audio v-else-if="uploadServer?.upload?.uploadType?.name === 'Audio'" :src="uploadServer.url"
                    controls></audio>

                <div v-else-if="uploadServer?.upload?.uploadType?.name === 'Document'" class="p-3 text-center"
                    @contextmenu.prevent>
                    <iframe :src="uploadServer.url" width="325" height="325" class="border rounded" allow="fullscreen"
                        style="pointer-events: auto;"></iframe>

                    <p class="mt-2 mb-0">{{ uploadServer?.name }}</p>
                </div>

                <div v-else class="p-3 text-center">
                    <p class="mb-0">{{ uploadServer?.name }}</p>

                    <BButton variant="primary" size="sm" class="mt-2" :href="uploadServer.url" download>
                        Download
                    </BButton>
                </div>

                <figcaption class="figure-caption text-center">
                    {{ uploadServer?.upload?.name }}
                </figcaption>
            </figure>
        </div>

    </BCard>
</template>

<script setup>
const { uploadServer, isCenterPlacement } = defineProps({
    uploadServer: { type: Object, required: true },
    isCenterPlacement: { type: Boolean, default: true }
})
</script>
