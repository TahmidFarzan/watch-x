<template>
    <BCard title="Latest">
        <BRow class="g-3" cols="1" cols-md="2" cols-lg="3">
            <BCol v-for="upload in items" :key="upload.id">
                <UploadSingleItemCard :upload="upload" :showLatestReleaseBadge="false" />
            </BCol>
        </BRow>

        <div class="text-center mt-3">
            <BButton v-if="showLoadMore" size="sm" :disabled="loading" @click="loadMore">
                <FontAwesomeIcon icon="angle-down" />
            </BButton>
        </div>
    </BCard>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { fetchFromApi } from '@/composables/useSystemApi'

import UploadSingleItemCard from '@/components/common/page/upload/UploadSingleItemCard.vue'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faAngleDown} from '@fortawesome/free-solid-svg-icons'
FontAwesomeLibrary.add(faAngleDown)

/* --------------------------------------------------------------------------
| State
* -------------------------------------------------------------------------- */

const items = ref([])
const cursor = ref(null)
const loading = ref(false)
const loadedOnce = ref(false)
const emit = defineEmits(['ready'])

const showLoadMore = computed(
    () => loadedOnce.value && !!cursor.value
)

/* --------------------------------------------------------------------------
| Logic
* -------------------------------------------------------------------------- */

const loadMore = async () => {
    if (loading.value) return
    loading.value = true

    const res = await fetchFromApi(route('home'), {
        is_latest_release: true,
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

/* --------------------------------------------------------------------------
| Init
* -------------------------------------------------------------------------- */
onMounted(() => {
    emit('ready')
})

onMounted(async () => {
    await loadMore()
})
</script>
