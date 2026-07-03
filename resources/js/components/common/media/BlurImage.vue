<script setup>
import { ref } from "vue";

const { src, alt, loading, fetchPriority, width, height } = defineProps({
    src: { type: String, required: true },
    alt: { type: String, },
    loading: { type: String, default: 'lazy' },
    fetchPriority: { type: String, default: 'auto' },
    width: { type: [String, Number], default: null },
    height: { type: [String, Number], default: null },
});

const loaded = ref(false);
</script>

<template>
    <div class="image-blur-wrapper" :class="{ loaded }">
        <img :src="src + '?w=40&blur=30'" class="blur" aria-hidden="true" :alt="alt" :width="width"
            :height="height" decoding="async" />

        <img :src="src" class="img-fluid real" :loading="loading" :fetchpriority="fetchPriority" decoding="async"
            :width="width" :height="height" @load="loaded = true" :alt="alt">
    </div>
</template>

<style scoped>
.image-blur-wrapper {
    width: 100%;
    height: 100%;
    position: relative;
    overflow: hidden;
}

.image-blur-wrapper img,
.image-blur-wrapper .real {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.blur {
    position: absolute;
    inset: 0;
    filter: blur(20px);
    transform: scale(1.2);
    transition: opacity 0.4s ease;
}

.real {
    opacity: 0;
    transition: opacity 0.4s ease;
}

.loaded .real {
    opacity: 1;
}

.loaded .blur {
    opacity: 0;
}
</style>
