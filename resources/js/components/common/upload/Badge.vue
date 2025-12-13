<template>
    <div v-if="showBadge">
        <span v-if="upload?.is_trending == true" class="badge text-white bg-danger m-1">Trending</span>
        <span v-if="upload?.is_new_released == true" class="badge text-white bg-primary m-1">New released</span>
        <span v-if="upload?.hit_count > 0" class="badge text-white bg-secondary m-1">Populer</span>
    </div>
</template>


<script setup>
const { upload, showBadge } = defineProps({
    upload: { type: Object, required: true },
    showBadge: { type: Boolean, default: false }
})
</script>
