<template>
    <BCard class="h-100 shadow-sm upload-card" body-class="p-2">
        <BRow class="g-2">
            <BCol md="12">
                <BlurImage :src="upload?.feature_image_url" :width="480"/>
            </BCol>
            <BCol md="12">
                <Badge :upload="upload" :showBadge="true" />
                <BCardTitle>
                    <BLink :href="upload?.public_url" class="text-dark text-decoration-none card-title">
                        {{ upload?.name }}
                    </BLink>
                </BCardTitle>
            </BCol>

            <BCol md="12">
                <MetaView :upload="upload" />
            </BCol>
        </BRow>

    </BCard>
</template>

<script setup>
import MetaView from './MetaView.vue';
import Badge from './Badge.vue'
import BlurImage from '@/components/common/media/BlurImage.vue'

const { upload } = defineProps({
    upload: { type: Object, required: true }
});

</script>
