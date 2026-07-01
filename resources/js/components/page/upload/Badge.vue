<script setup>
const { upload, showBadge } = defineProps({
    upload: { type: Object, required: true },
    showBadge: { type: Boolean, default: false },
    showTrendingBadge: { type: Boolean, default: true },
    showLatestReleaseBadge: { type: Boolean, default: true },
    showPopulerBadge: { type: Boolean, default: true },
    showLatestAddedBadge: { type: Boolean, default: true },
})
</script>

<template>
    <div v-if="showBadge">
        <span v-if="upload?.is_trending == true && showTrendingBadge == true" class="badge text-white bg-danger m-1">
            Trending
        </span>
        <span v-if="upload?.is_latest_release == true && showLatestReleaseBadge == true"
            class="badge text-white bg-primary m-1">
            Latest release
        </span>
        <span v-if="upload?.is_populer && showPopulerBadge == true" class="badge text-white bg-info m-1">
            Populer
        </span>
        <span v-if="upload?.is_latest_added && showLatestAddedBadge == true" class="badge text-white bg-secondary m-1">
            Latest Added
        </span>
    </div>
</template>



