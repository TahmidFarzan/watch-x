<template>
    <div class="image-blur-wrapper" :class="{ loaded: loaded }">
        <img :src="src + '?w=20&blur=30'" class="blur" aria-hidden="true" :width="width" />

        <BImg :src="src" :width="width" class="real img-fluid img-thumbnail" loading="lazy"
            @load="loaded = true" />
    </div>
</template>

<script setup>
import { ref } from "vue";

const { src, width } = defineProps({
    src: { type: String, required: true },
    width: { type: Number, default: 325 },
});

const loaded = ref(false);

</script>

<style scoped>
.image-blur-wrapper {
    position: relative;
    overflow: hidden;
}

.image-blur-wrapper .blur {
    position: absolute;
    inset: 0;
    object-fit: cover;
    filter: blur(20px);
    opacity: 1;
    transform: scale(1.1);
    transition: opacity 0.4s ease;
}


.image-blur-wrapper .real {
    opacity: 0;
    transition: opacity 0.4s ease;
}


.image-blur-wrapper.loaded .real {
    opacity: 1;
}

.image-blur-wrapper.loaded .blur {
    opacity: 0;
}
</style>
