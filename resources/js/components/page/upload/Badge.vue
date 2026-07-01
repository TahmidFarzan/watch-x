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
    <div v-if="showBadge" class="upload-badge-list">
        <span v-if="upload?.is_trending == true && showTrendingBadge == true" class="badge badge-trending">
            Trending
        </span>
        <span v-if="upload?.is_latest_release == true && showLatestReleaseBadge == true"
            class="badge badge-latest-release">
            Latest release
        </span>
        <span v-if="upload?.is_populer && showPopulerBadge == true" class="badge badge-popular">
            Populer
        </span>
        <span v-if="upload?.is_latest_added && showLatestAddedBadge == true" class="badge badge-latest-added">
            Latest Added
        </span>
    </div>
</template>

<style scoped>
.upload-badge-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.35rem;
}

.upload-badge-list .badge {
    margin: 0;
    padding: 0.4rem 0.56rem;
    border: 1px solid var(--cinema-border-strong);
    border-radius: 999px;
    color: var(--cinema-text-strong);
    font-size: 0.68rem;
    font-weight: 750;
    letter-spacing: 0;
    text-transform: uppercase;
}

.badge-trending {
    background: var(--cinema-accent);
}

.badge-latest-release {
    background: var(--cinema-blue);
}

.badge-popular {
    background: var(--cinema-cyan);
}

.badge-latest-added {
    background: var(--cinema-slate);
}
</style>
