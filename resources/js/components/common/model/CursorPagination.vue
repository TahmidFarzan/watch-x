<script setup>
import { computed, ref, watch } from 'vue'
import axios from 'axios'
import { smartCacheKey, smartCacheTTL, useSmartCache } from '@/composables/useSmartCache'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import {
    faAngleDown,
    faAngleUp,
} from '@fortawesome/free-solid-svg-icons'

FontAwesomeLibrary.add(faAngleDown, faAngleUp)

const {
    pagination,
    propName = 'news',
} = defineProps({
    pagination: {
        type: Object,
        required: true,
    },

    propName: {
        type: String,
    },
})

const emit = defineEmits([
    'append',
    'remove-last',
    'replace',
])

const currentPagination = ref({})
const historyStack = ref([])
const loadingDirection = ref(null)
const { rememberProps } = useSmartCache()

const cloneObject = (value) => {
    return JSON.parse(JSON.stringify(value || {}))
}

watch(
    () => pagination,
    (value) => {
        currentPagination.value = cloneObject(value)
    },
    {
        immediate: true,
        deep: true,
    }
)

const getItems = (value) => {
    if (Array.isArray(value?.data)) {
        return value.data
    }

    return []
}

const buildCursorUrl = (cursor) => {
    if (!cursor) {
        return null
    }

    const basePath = currentPagination.value?.path || window.location.pathname
    const url = new URL(basePath, window.location.origin)
    const currentQuery = new URLSearchParams(window.location.search)

    currentQuery.forEach((value, key) => {
        if (key !== 'cursor') {
            url.searchParams.set(key, value)
        }
    })

    url.searchParams.set('cursor', cursor)

    if (currentPagination.value?.per_page) {
        url.searchParams.set('per_page', currentPagination.value.per_page)
    }

    return url.toString()
}

const nextPageUrl = computed(() => {
    return (
        currentPagination.value?.next_page_url ||
        currentPagination.value?.links?.next ||
        buildCursorUrl(currentPagination.value?.next_cursor)
    )
})

const prevPageUrl = computed(() => {
    return (
        currentPagination.value?.prev_page_url ||
        currentPagination.value?.links?.prev ||
        buildCursorUrl(currentPagination.value?.prev_cursor)
    )
})

const canLoadMore = computed(() => {
    return Boolean(nextPageUrl.value)
})

const canLoadLess = computed(() => {
    return historyStack.value.length > 0 || Boolean(prevPageUrl.value)
})

const isLoadingMore = computed(() => {
    return loadingDirection.value === 'next'
})

const isLoadingLess = computed(() => {
    return loadingDirection.value === 'prev'
})

const getPaginationFromResponse = (response) => {
    if (response?.data?.[propName]) {
        return response.data[propName]
    }

    if (response?.data?.data) {
        return response.data
    }

    return null
}

const fetchCursorUrl = async (url, direction) => {
    if (!url || loadingDirection.value) {
        return
    }

    loadingDirection.value = direction

    try {
        const response = await rememberProps(
            {
                url,
                direction,
                propName,
            },
            () => axios.get(url, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            }),
            {
                key: smartCacheKey.API_CURSOR_PAGINATION,
                ttl: smartCacheTTL.SEARCH_FAST_CHANGING,
            }
        )

        const newPagination = getPaginationFromResponse(response)

        if (!newPagination) {
            return
        }

        if (direction === 'next') {
            const newItemsCount = getItems(newPagination).length

            historyStack.value.push({
                pagination: cloneObject(currentPagination.value),
                count: newItemsCount,
            })

            currentPagination.value = cloneObject(newPagination)

            emit('append', newPagination)
        }

        if (direction === 'prev') {
            historyStack.value = []
            currentPagination.value = cloneObject(newPagination)

            emit('replace', newPagination)
        }
    } finally {
        loadingDirection.value = null
    }
}

const loadMore = () => {
    fetchCursorUrl(nextPageUrl.value, 'next')
}

const loadLess = () => {
    if (loadingDirection.value) {
        return
    }

    if (historyStack.value.length > 0) {
        const lastHistory = historyStack.value.pop()

        currentPagination.value = cloneObject(lastHistory.pagination)

        emit('remove-last', {
            count: lastHistory.count,
            pagination: cloneObject(lastHistory.pagination),
        })

        return
    }

    fetchCursorUrl(prevPageUrl.value, 'prev')
}
</script>

<template>
    <div v-if="canLoadMore || canLoadLess"
        class="d-flex flex-column flex-sm-row align-items-center justify-content-center gap-3 pt-4">
        <button v-if="canLoadLess" type="button" :disabled="Boolean(loadingDirection)"
            class="btn btn-outline-secondary cursor-pagination-btn d-inline-flex align-items-center justify-content-center gap-2 fw-semibold px-4 py-2 rounded-3 shadow-sm"
            @click="loadLess">
            <span v-if="isLoadingLess" class="spinner-border spinner-border-sm cursor-pagination-spinner" role="status"
                aria-hidden="true"></span>

            <FontAwesomeIcon v-else :icon="faAngleUp" class="cursor-pagination-icon cursor-pagination-icon-up" />

            <span>
                {{ isLoadingLess ? "Loading" : "Less" }}
            </span>
        </button>

        <button v-if="canLoadMore" type="button" :disabled="Boolean(loadingDirection)"
            class="btn btn-primary cursor-pagination-btn cursor-pagination-btn-primary d-inline-flex align-items-center justify-content-center gap-2 fw-semibold px-4 py-2 rounded-3"
            @click="loadMore">
            <span>
                {{ isLoadingMore ? "Loading" : "More" }}
            </span>

            <span v-if="isLoadingMore" class="spinner-border spinner-border-sm cursor-pagination-spinner" role="status"
                aria-hidden="true"></span>

            <FontAwesomeIcon v-else :icon="faAngleDown" class="cursor-pagination-icon cursor-pagination-icon-down" />
        </button>
    </div>
</template>

<style scoped>
.cursor-pagination-btn {
    min-width: 8rem;
    font-size: 0.875rem;
    transition: all 0.3s ease;
}

.cursor-pagination-btn:not(:disabled):hover {
    transform: translateY(-2px);
}

.cursor-pagination-btn:disabled {
    cursor: not-allowed;
    opacity: 0.65;
}

.cursor-pagination-btn:disabled:hover {
    transform: none;
}

.cursor-pagination-btn-primary {
    box-shadow: 0 0.125rem 0.5rem rgba(13, 110, 253, 0.25);
}

.cursor-pagination-btn-primary:not(:disabled):hover {
    box-shadow: 0 0.25rem 0.75rem rgba(13, 110, 253, 0.35);
}

.cursor-pagination-icon,
.cursor-pagination-spinner {
    font-size: 0.75rem;
}

.cursor-pagination-icon {
    transition: transform 0.3s ease;
}

.cursor-pagination-btn:not(:disabled):hover .cursor-pagination-icon-up {
    transform: translateY(-2px);
}

.cursor-pagination-btn:not(:disabled):hover .cursor-pagination-icon-down {
    transform: translateY(2px);
}
</style>
