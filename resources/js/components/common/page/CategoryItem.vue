<template>
    <div class="category-item">
        <!-- Category row -->
        <BNavItem href="#" @click.prevent="onClickCategory" class="d-flex justify-content-between align-items-center">
            <span>{{ category.name }}</span>
            <span v-if="category.has_descendants">
                <font-awesome-icon v-if="expanded" icon="chevron-down" />
                <font-awesome-icon v-else icon="chevron-right" />
            </span>
        </BNavItem>

        <!-- Subcategories -->
        <BCollapse :visible="expanded" class="ps-3">
            <template v-for="sub in subcategories" :key="sub.id">
                <CategoryItem :category="sub" @selectCategory="$emit('selectCategory', $event)" />
            </template>

            <!-- Load more button if pagination not finished -->
            <div v-if="hasMore" class="text-center my-2">
                <BButton size="sm" variant="outline-primary" @click="loadMoreSubcategories">
                    Load More
                </BButton>
            </div>
        </BCollapse>
    </div>
</template>

<script setup>
import CategoryItem from './CategoryItem.vue'

import { ref, computed } from 'vue'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faChevronDown, faChevronRight } from '@fortawesome/free-solid-svg-icons'

import { fetchUploadCategories, fetchFromApi } from '@/Composables/useSystemApi'

FontAwesomeLibrary.add(faChevronDown, faChevronRight)

const props = defineProps({
    category: { type: Object, required: true }
})

const emit = defineEmits(['selectCategory'])

const expanded = ref(false)
const subcategories = ref([])
const currentPage = ref(1)
const lastPage = ref(1)
const loading = ref(false)

const hasMore = computed(() => currentPage.value < lastPage.value)

// Toggle expand + load subcategories
const onClickCategory = async () => {
    emit('selectCategory', props.category)

    if (!props.category.has_descendants) return

    expanded.value = !expanded.value
    if (expanded.value && subcategories.value.length === 0) {
        await loadSubcategories()
    }
}

const loadSubcategories = async () => {
    if (loading.value || currentPage.value > lastPage.value) return
    loading.value = true

    try {

        const res = await fetchFromApi(route("search.upload-categories"), {
            parent_id: props.category.id,
            page: currentPage.value
        })

        if (res && res.items) {
            subcategories.value.push(...res.items)
            currentPage.value = res.current_page + 1
            lastPage.value = res.last_page
        }
    } finally {
        loading.value = false
    }
}

const loadMoreSubcategories = async () => {
    await loadSubcategories()
}
</script>

<style scoped>
.category-item {
    margin-left: 0.5rem;
}
</style>
