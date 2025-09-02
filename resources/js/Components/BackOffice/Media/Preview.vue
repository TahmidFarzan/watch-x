<template>
    <div class="text-center border rounded p-2">
        <component :is="previewTag" v-bind="previewProps" class="object-fit-contain" />
        <p class="text-truncate m-0" :title="media.caption">{{ media.caption }}</p>
    </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
    media: { type: Object, required: true }
})

const previewTag = computed(() => {
    const type = props.media.media_mime_type.split('/')[0]
    switch (type) {
        case 'image': return 'img'
        case 'video': return 'video'
        case 'audio': return 'audio'
        default: return 'a'
    }
})

const previewProps = computed(() => {
    const type = props.media.media_mime_type.split('/')[0]
    if (type === 'image') {
        return { src: props.media.url, class: 'img-fluid img-thumbnail', style: 'max-height:150px;' }
    }
    if (type === 'video') {
        return { controls: true, class: 'w-100', style: 'max-height:150px;', src: props.media.url }
    }
    if (type === 'audio') {
        return { controls: true, class: 'w-100', src: props.media.url }
    }
    return { href: props.media.url, target: '_blank', class: 'd-inline-block p-3 border rounded' }
})
</script>
