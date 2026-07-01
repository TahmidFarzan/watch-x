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
    <div title="All" class="card shadow-sm">
        <div class="card-body">
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                <div v-for="upload in items" :key="upload.id" class="col">
                    <UploadSingleItemCard :upload="upload" :showLatestReleaseBadge="false" />
                </div>
            </div>

            <div class="text-center mt-3">
                <button v-if="showLoadMore" :disabled="loading" @click="loadMore" class="btn btn-primary btn-sm"
                    type="button">
                    <FontAwesomeIcon icon="angle-down" />
                </button>
            </div>
        </div>
    </div>
</template>
