<script setup>
import { ref, computed, onMounted } from 'vue'
import { fetchFromApi } from '@/composables/useSystemApi'

import UploadSingleItemCard from '@/components/page/upload/SingleItemCard.vue'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faAngleDown } from '@fortawesome/free-solid-svg-icons'
FontAwesomeLibrary.add(faAngleDown)

const items = ref([])
const cursor = ref(null)
const loading = ref(false)
const loadedOnce = ref(false)
const emit = defineEmits(['ready'])

const showLoadMore = computed(
    () => loadedOnce.value && !!cursor.value
)

const loadMore = async () => {
    if (loading.value) return
    loading.value = true

    const res = await fetchFromApi(route('home'), {
        per_page: 12,
        cursor: cursor.value
    })

    if (!loadedOnce.value) {
        loadedOnce.value = true
    }

    if (res?.data?.length) {
        items.value.push(...res.data)
        cursor.value = res.next_cursor ?? null
    } else {
        cursor.value = null
    }

    loading.value = false
}


onMounted(() => {
    emit('ready')
})

onMounted(async () => {
    await loadMore()
})
</script>

<template>
    <section title="All" class="card home-section-card all-release-section">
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

            <div v-if="loadedOnce && !items.length" class="empty-state">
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
