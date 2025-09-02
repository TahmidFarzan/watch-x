<template>
    <div>
        <BButton v-if="!disableOpenMediaButton" variant="light" size="sm" class="border border-dark"
            @click="showModal = true">
            Open media libery
        </BButton>

        <BModal v-model="showModal" :title="`${galleryTitle} gallery`" size="xl" scrollable @hide="resetSelection">
            <BRow>
                <BCol cols="12" class="d-none">
                    <input type="hidden" :name="`${inputPrefix}_url`" :value="selectedMediaUrl" />
                    <input type="hidden" :name="`${inputPrefix}_id`" :value="selectedMediaId" />
                </BCol>

                <BCol md="6" class="mb-2">
                    <BFormInput v-model="search" size="sm" placeholder="Search..." @input="handleSearch" />
                </BCol>

                <BCol cols="12">
                    <BRow class="g-2">
                        <BCol v-if="!loading && mediaList.length === 0" cols="12" class="text-center text-muted">
                            No media found.
                        </BCol>

                        <BCol v-for="media in mediaList" :key="media.id" cols="12" md="4" lg="3">
                            <BCard :class="['h-100', 'media-item', { 'border-primary': media.id === selectedMediaId }]"
                                @click="selectMedia(media)">
                                <MediaPreview :media="media" />
                            </BCard>
                        </BCol>
                    </BRow>
                </BCol>

                <BCol cols="12" class="mt-3 text-center" v-if="lastPage !== null && page < lastPage">
                    <BButton variant="secondary" size="sm" @click="loadMore" :disabled="loading"
                        v-if="lastPage !== null && page < lastPage">
                        <BSpinner small class="ms-2" v-if="loading" /> {{ loading ? 'Loading...' : 'Load more' }}
                    </BButton>
                </BCol>
            </BRow>

            <template #footer>
                <BButton variant="secondary" size="sm" @click="showModal = false">
                    Close
                </BButton>
                <BButton variant="success" size="sm" @click="confirmSelection" :disabled="!selectedMediaId">
                    Select
                </BButton>
            </template>
        </BModal>
    </div>
</template>

<script setup>
import MediaPreview from './Preview.vue'

import { ref, watch } from 'vue'

import axios from 'axios'

import { BModal, BButton, BFormInput, BRow, BCol, BCard } from 'bootstrap-vue-next'

const props = defineProps({
    disableOpenMediaButton: { type: Boolean, default: false },
    inputPrefix: { type: String, required: true },
    mediaType: { type: String, default: 'image' },
    galleryTitle: { type: String, default: 'Media' },
    fetchUrl: { type: String, required: true }
})

const emit = defineEmits(['media-selected'])

const showModal = ref(false)
const mediaList = ref([])
const selectedMediaId = ref(null)
const selectedMediaUrl = ref(null)
const search = ref('')
const page = ref(1)
const lastPage = ref(null)
const perPage = 10
const loading = ref(false)
const loadedPages = new Set()

const handleSearch = () => {
    page.value = 1
    loadedPages.clear()
    loadMedia(true)
}

const loadMore = () => {
    if (page.value < lastPage.value) {
        page.value++
        loadMedia()
    }
}

const selectMedia = (media) => {
    selectedMediaId.value = media.id
    selectedMediaUrl.value = media.url
}

const confirmSelection = () => {
    emit('media-selected', {
        id: selectedMediaId.value,
        url: selectedMediaUrl.value
    })
    showModal.value = false
}

const resetSelection = () => {
    selectedMediaId.value = null
    selectedMediaUrl.value = null
}

const loadMedia = async (clear = false) => {
    if (loading.value || loadedPages.has(page.value)) return
    loading.value = true

    try {
        const { data } = await axios.get(props.fetchUrl, {
            params: {
                page: page.value,
                per_page: perPage,
                search: search.value,
                media_type: props.mediaType
            }
        })

        if (clear) mediaList.value = []

        mediaList.value.push(...data.items)
        loadedPages.add(page.value)
        lastPage.value = data.last_page

    } catch (error) {
        console.error('Media load failed:', error)
    } finally {
        loading.value = false
    }
}

watch(showModal, (value) => {
    if (value) {
        page.value = 1
        loadedPages.clear()
        loadMedia(true)
    }
})
</script>

<style scoped>
.media-item {
    cursor: pointer;
    transition: border-color 0.3s;
}

.media-item.border-primary {
    border: 2px solid #0d6efd !important;
}
</style>
