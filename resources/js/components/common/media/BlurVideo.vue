<template>
    <div class="video-blur-wrapper" :class="{ loaded: loaded }">

        <img :src="poster + '?w=20&blur=30'" class="blur" aria-hidden="true" :width="width" />

        <video ref="videoEl" :poster="poster" :width="width" class="real video-fluid" preload="metadata" controls
            playsinline @loadeddata="loaded = true">
            <source :src="src" />
        </video>
    </div>
</template>

<script setup>
import { ref } from "vue";

const { src, poster, width } = defineProps({
    src: { type: String, required: true },
    poster: { type: String, required: true },
    width: { type: Number, default: 480 }
});

const loaded = ref(false);
</script>

<style scoped>
.video-blur-wrapper {
    position: relative;
    overflow: hidden;
}

/* Blurred preview image */
.blur {
    position: absolute;
    inset: 0;
    width: 100%;
    object-fit: cover;
    filter: blur(20px);
    opacity: 1;
    transform: scale(1.1);
    transition: opacity 0.4s ease;
}

/* Actual video starts hidden */
.real {
    opacity: 0;
    width: 100%;
    transition: opacity 0.4s ease;
}

/* When real video has loaded */
.video-blur-wrapper.loaded .real {
    opacity: 1;
}

.video-blur-wrapper.loaded .blur {
    opacity: 0;
}
</style>
