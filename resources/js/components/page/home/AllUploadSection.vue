<script setup>
import { ref, computed, onMounted } from 'vue'
import { fetchFromApi } from '@/composables/useSystemApi'
import { smartCacheTTL, useSmartCache, smartCacheKey } from '@/composables/useSmartCache'

import UploadSingleItemCard from '@/components/page/upload/SingleItemCard.vue'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library } from '@fortawesome/fontawesome-svg-core'
import { faAngleDown } from '@fortawesome/free-solid-svg-icons'

library.add(faAngleDown)

const emit = defineEmits(['ready'])
const { get, set, rememberProps } = useSmartCache()

const { allUploads } = defineProps({
    allUploads: {
        type: Object,
        required: true,
    }
})

const normalizeResponse = (res) => {
    const isArrayResponse = Array.isArray(res)

    return {
        data: isArrayResponse ? res : res?.data ?? [],
        nextCursor: isArrayResponse ? null : res?.next_cursor ?? null,
        nextPageUrl: isArrayResponse ? null : res?.next_page_url ?? null,
        currentPage: isArrayResponse ? null : res?.current_page ?? null,
        lastPage: isArrayResponse ? null : res?.last_page ?? null
    }
}

const getNextPage = (result) => {
    if (result.currentPage && result.lastPage) {
        return result.currentPage < result.lastPage
            ? result.currentPage + 1
            : null
    }

    return result.nextPageUrl ? 2 : null
}

const initialResult = normalizeResponse(allUploads)
const initialSegmentKey = smartCacheKey.HOME_PAGE_ALL_UPLOAD_SEGMENT_INITIAL
const stateKey = smartCacheKey.HOME_PAGE_ALL_UPLOAD_STATE

const cachedState = get(stateKey)
const items = ref(cachedState?.items?.length ? [...cachedState.items] : [...initialResult.data])
const cursor = ref(cachedState?.cursor ?? initialResult.nextCursor)
const page = ref(cachedState?.page ?? getNextPage(initialResult))

const loading = ref(false)
const loadedOnce = ref(true)

const showLoadMore = computed(() => {
    return loadedOnce.value && (cursor.value !== null || page.value !== null)
})

const getUploadKey = (upload) => upload?.id ?? upload?.slug ?? upload?.public_url ?? upload?.name

const appendUniqueUploads = (newItems) => {
    const existingKeys = new Set(items.value.map(getUploadKey))
    const uniqueItems = newItems.filter((upload) => {
        const key = getUploadKey(upload)

        if (existingKeys.has(key)) return false

        existingKeys.add(key)
        return true
    })

    items.value.push(...uniqueItems)
}

const rememberState = () => {
    set(stateKey, {
        items: items.value,
        cursor: cursor.value,
        page: page.value,
    }, {
        ttl: smartCacheTTL.SEARCH_FAST_CHANGING,
    })
}

const loadMore = async () => {
    if (loading.value) return

    loading.value = true

    try {
        const payload = {
            per_page: 12
        }

        if (cursor.value !== null) {
            payload.cursor = cursor.value
            payload.cursor_pagination = true
        }

        if (cursor.value === null && page.value !== null) {
            payload.page = page.value
        }

        const res = await rememberProps(
            {
                endpoint: route('home.all-uploads'),
                payload,
            },
            () => fetchFromApi(route('home.all-uploads'), payload, {
                key: smartCacheKey.API_HOME_PAGE_ALL_UPLOAD,
                ttl: smartCacheTTL.SEARCH_FAST_CHANGING,
            }),
            {
                key: smartCacheKey.API_HOME_PAGE_ALL_UPLOAD,
                ttl: smartCacheTTL.SEARCH_FAST_CHANGING,
            }
        )

        const result = normalizeResponse(res)

        if (result.data.length > 0) {
            appendUniqueUploads(result.data)
        }

        cursor.value = result.nextCursor

        if (result.currentPage && result.lastPage) {
            page.value = result.currentPage < result.lastPage
                ? result.currentPage + 1
                : null
        } else {
            page.value = result.nextPageUrl ? page.value + 1 : null
        }

        rememberState()

    } catch (err) {
        console.error(err)
    } finally {
        loading.value = false
    }
}

onMounted(() => {
    set(initialSegmentKey, allUploads, {
        ttl: smartCacheTTL.SEARCH_FAST_CHANGING,
    })
    rememberState()
    emit('ready')
})
</script>

<template>
    <section class="card home-section-card all-release-section">
        <div class="card-body">

            <div class="section-heading">
                <p class="section-kicker">Library</p>
                <h2>All</h2>
            </div>

            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3">
                <div v-for="upload in items" :key="upload.id" class="col">
                    <UploadSingleItemCard :upload="upload" :showLatestReleaseBadge="false" stableLayout />
                </div>
            </div>

            <div v-if="loadedOnce && items.length === 0" class="empty-state">
                <h3>No releases found</h3>
                <p>The catalog is empty for now.</p>
            </div>

            <div class="text-center mt-3">
                <button v-if="showLoadMore" :disabled="loading" @click="loadMore" class="btn btn-primary btn-sm"
                    type="button">
                    <FontAwesomeIcon icon="angle-down" />
                </button>
            </div>

        </div>
    </section>
</template>

<style scoped>
.all-release-section {
    color: var(--cinema-text);
    background: var(--cinema-surface);
    border: 1px solid var(--cinema-border);
    border-radius: var(--cinema-radius);
    box-shadow: var(--cinema-shadow-card);
    content-visibility: auto;
    contain-intrinsic-size: 1200px;
}

.section-heading {
    margin-bottom: 1rem;
}

.section-kicker {
    margin-bottom: 0.2rem;
    color: var(--cinema-gold);
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
}

.section-heading h2 {
    color: var(--cinema-text-strong);
    font-size: clamp(1.35rem, 3vw, 2rem);
    font-weight: 800;
    margin: 0;
}

.empty-state {
    color: var(--cinema-text-muted);
    text-align: center;
    padding: 42px 16px;
}

.empty-state h3 {
    color: var(--cinema-text);
    font-size: 1.1rem;
}
</style>
