<template>

    <Head title="Home" />
    <BRow>
        <!-- Left sidebar: Categories -->
        <BCol md="12" lg="3">
            <BCard class="mb-3 p-2">
                <BNav vertical>
                    <BNavItem href="#" @click.prevent="goHome">Main Menu</BNavItem>

                    <template v-for="category in categories.items" :key="category.id">
                        <CategoryItem :category="category" @selectCategory="onCategorySelect" />
                    </template>

                    <!-- Load more categories -->
                    <div v-if="hasMoreCategories" class="text-center my-2">
                        <BButton size="sm" variant="outline-primary" @click="loadMainCategories(categoryPage + 1)">
                            Load More Categories
                        </BButton>
                    </div>
                </BNav>
            </BCard>
        </BCol>

        <!-- Right content: Uploads -->
        <BCol md="12" lg="9">
            <BCard>
                <div class="mb-2">
                    <input type="text" class="form-control" placeholder="Search uploads..." v-model="searchText"
                        @input="onSearch" />
                </div>

                <h5>Uploads</h5>
                <div ref="uploadList" style="max-height: 500px; overflow-y: auto;" @scroll="onScrollUploads">
                    <ul>
                        <li v-for="upload in uploads" :key="upload.id">
                            {{ upload.name }}
                        </li>
                    </ul>
                    <div v-if="loadingUploads" class="text-center py-2">Loading...</div>
                    <div v-if="!uploads.length && !loadingUploads" class="text-center py-2">
                        No uploads found.
                    </div>
                </div>
            </BCard>
        </BCol>
    </BRow>
</template>

<script setup>
import Layout from '@/pages/layouts/PublicLayout.vue'
import CategoryItem from '@/components/common/page/CategoryItem.vue'
import { ref, onMounted, inject, computed } from 'vue'
import { Inertia } from '@inertiajs/inertia'
import { Head } from '@inertiajs/vue3'
import { fetchFromApi } from '@/composables/useSystemApi'

defineOptions({ layout: Layout })

const pageReady = inject('pageReady')

// Categories state
const categories = ref({ items: [], current_page: 1, last_page: 1 })
const categoryPage = ref(1)
const loadingCategories = ref(false)

const hasMoreCategories = computed(
    () => categoryPage.value < categories.value.last_page
)

// Uploads state
const uploads = ref([])
const searchText = ref('')
let uploadPage = 1
let uploadLastPage = 1
const loadingUploads = ref(false)
let selectedCategory = null

// Load main categories with pagination
const loadMainCategories = async (page = 1) => {
    if (loadingCategories.value) return
    loadingCategories.value = true

    const res = await fetchFromApi(route("search.upload-categories"), {
        only_main: true,
        page,
        per_page: 20
    })

    if (res?.items) {
        if (page === 1) categories.value = res
        else categories.value.items.push(...res.items)

        categoryPage.value = res.current_page
    }

    loadingCategories.value = false
}

// Load uploads
const loadUploads = async (category = null, page = 1) => {
    if (loadingUploads.value) return
    loadingUploads.value = true

    selectedCategory = category
    const categoryId = category ? category.id : null

    const res = await fetchFromApi(route("search.uploads"), {
        upload_category_id: categoryId,
        search: searchText.value,
        page,
        per_page: 10
    })

    if (res?.items?.length) {
        if (page === 1) uploads.value = res.items
        else uploads.value.push(...res.items)
    } else if (page === 1) {
        uploads.value = []
    }

    uploadPage = res.current_page
    uploadLastPage = res.last_page
    loadingUploads.value = false
}

// Infinite scroll handler for uploads
const onScrollUploads = (event) => {
    const el = event.target
    if (el.scrollTop + el.clientHeight >= el.scrollHeight - 5) {
        if (uploadPage < uploadLastPage) loadUploads(selectedCategory, uploadPage + 1)
    }
}

// When category is selected
const onCategorySelect = (category) => {
    loadUploads(category, 1)
}

// Reset uploads when search changes
const onSearch = () => {
    loadUploads(selectedCategory, 1)
}

const goHome = () => Inertia.visit(route('home'))

onMounted(async () => {
    await loadMainCategories(1)
    pageReady.value = true
    loadUploads(null, 1)
})
</script>
