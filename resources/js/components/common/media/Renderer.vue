<template>
    <div>
        <figure v-if="record.mime_type.startsWith('image/')" class="figure">
            <BImg :src="record.media_url" :alt="record.custom_properties?.alt" :srcset="record.media_srcset" placement="center" fluid thumbnail rounded lazy  class="w-25"/>
            <figcaption class="figure-caption text-center">
                {{ record.custom_properties?.caption }}
            </figcaption>
        </figure>

        <iframe v-else-if="record.mime_type.startsWith('video/')"
            :src="record.file_type === 'Upload' ? record.getUrl() : record.url" class="w-100"></iframe>

        <audio v-else-if="record.mime_type.startsWith('audio/')" controls class="w-100">
            <source :src="record.media_url" />
            {{ $t('Browser failed to support audio.') }}
        </audio>

        <iframe v-else-if="record.mime_type === 'application/pdf'" :src="record.media_url" class="w-100"
            style="height: auto;"></iframe>

        <iframe v-else-if="['application/json', 'text/plain', 'text/csv'].includes(record.mime_type)" :src="record.media_url"
            class="w-100" style="height: auto;"></iframe>

        <div v-else-if="['application/zip', 'application/x-rar-compressed'].includes(record.mime_type)">
            <BButton :href="record.media_url" variant="success" size="sm" download>
                {{ $t("Download") }}
            </BButton>
        </div>

        <div v-else>
            {{ $t("Browser failed to display file type.") }}
        </div>
    </div>
</template>

<script setup>
import { BImg, BButton } from 'bootstrap-vue-next'

const props = defineProps({
    record: {
        type: Object,
        required: true,
    },
})

</script>
