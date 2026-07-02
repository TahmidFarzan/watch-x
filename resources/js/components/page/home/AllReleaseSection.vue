<script setup>
import { ref, computed, onMounted } from 'vue'
import { fetchFromApi } from '@/composables/useSystemApi'

import UploadSingleItemCard from '@/components/page/upload/SingleItemCard.vue'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library } from '@fortawesome/fontawesome-svg-core'
import { faAngleDown } from '@fortawesome/free-solid-svg-icons'

library.add(faAngleDown)

const items = ref([])
const cursor = ref(null)
const page = ref(1)

const loading = ref(false)
const loadedOnce = ref(false)

const emit = defineEmits(['ready'])

const showLoadMore = computed(() => {
    return loadedOnce.value && (cursor.value !== null || page.value !== null)
})

const normalizeResponse = (res) => {
    return {
        data: res?.data ?? [],
        nextCursor: res?.next_cursor ?? null,
        nextPageUrl: res?.next_page_url ?? null,
        currentPage: res?.current_page ?? null,
        lastPage: res?.last_page ?? null
    }
}

const loadMore = async () => {
    if (loading.value) return

    loading.value = true

    try {
        const res = await fetchFromApi(route('home.all-uploads'), {
            per_page: 12,
            cursor: cursor.value,

            cursor_pagination: true
        })

        const result = normalizeResponse(res)

        if (!loadedOnce.value) {
            loadedOnce.value = true
        }

        if (result.data.length > 0) {
            items.value.push(...result.data)
        }

        if (result.nextCursor !== undefined) {
            cursor.value = result.nextCursor
        } else {
            cursor.value = null
        }

        if (result.currentPage && result.lastPage) {
            page.value = result.currentPage < result.lastPage
                ? result.currentPage + 1
                : null
        }

    } catch (err) {
        console.error(err)
    } finally {
        loading.value = false
    }
}

onMounted(() => {
    emit('ready')
    loadMore()
})
</script>

<template>
    <section class="card home-section-card all-release-section">
        <div class="card-body">

            <div class="section-heading">
                <p class="section-kicker">Library</p>
                <h2>All releases</h2>
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                <div v-for="upload in items" :key="upload.id" class="col">
                    <UploadSingleItemCard :upload="upload" :showLatestReleaseBadge="false" />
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
