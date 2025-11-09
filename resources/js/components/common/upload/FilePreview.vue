<template>
    <BCard class="mb-2" v-if="fileData">
        <div class="d-flex justify-content-center">
            <figure class="figure m-0">
                <img v-if="fileData.type === 'image'" :src="fileData.url" class="img-fluid img-feature" width="325"
                    height="325" />

                <video v-else-if="fileData.type === 'video'" :src="fileData.url" controls class="img-fluid" width="325"
                    height="325"></video>

                <audio v-else-if="fileData.type === 'audio'" :src="fileData.url" controls></audio>

                <div v-else class="p-3 text-center">
                    <FontAwesomeIcon icon="file" size="2x" class="mb-2" />
                    <p class="mb-0">{{ fileData.name }}</p>
                </div>

                <figcaption class="figure-caption text-center">
                    {{ caption }}
                </figcaption>
            </figure>
        </div>
    </BCard>
</template>

<script setup>
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"

const { fileData, caption } = defineProps({
    fileData: { type: Object, default: null },
    caption: { type: String, default: "Uploaded File" }
})
</script>
