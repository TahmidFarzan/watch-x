<template>
    <div class="text-center border rounded p-2">
        <img v-if="isImage" :src="media.media_url" class="img-fluid img-thumbnail" style="max-height: 150px;"
            :alt="media.caption" />

        <video v-else-if="isVideo" controls class="w-100" style="max-height: 150px;">
            <source :src="media.media_url" :type="media.mime_type" />
            Your browser does not support the video tag.
        </video>

        <audio v-else-if="isAudio" controls class="w-100">
            <source :src="media.media_url" :type="media.mime_type" />
            Your browser does not support the audio tag.
        </audio>

        <a v-else :href="media.media_url" target="_blank" class="d-inline-block p-3 border rounded">
            Open File
        </a>

        <p class="text-truncate m-0" :title="media.caption">{{ media.caption }}</p>
    </div>
</template>

<script setup>
import { computed } from 'vue'

const { media } = defineProps({
    media: { type: Object, required: true }
})

const mediaType = computed(() => media?.media_mime_type?.split('/')[0])

const isImage = computed(() => mediaType.value === 'image')
const isVideo = computed(() => mediaType.value === 'video')
const isAudio = computed(() => mediaType.value === 'audio')
</script>
