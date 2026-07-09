<script setup>
import { ref, computed } from 'vue'
import { fetchFromApi } from '@/composables/useSystemApi'
import { smartCacheTTL, smartCacheKey } from '@/composables/useApiSmartCache'

import UploadSingleItemCard from '@/components/page/upload/SingleItemCard.vue'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library } from '@fortawesome/fontawesome-svg-core'
import { faAngleDown } from '@fortawesome/free-solid-svg-icons'

library.add(faAngleDown)


const emit = defineEmits(['ready'])


const { allUploads } = defineProps({
    allUploads: {
        type: Object,
        required: true
    }
})


const normalizeResponse = (res) => {

    const isArray = Array.isArray(res)

    return {
        data: isArray ? res : res?.data ?? [],
        nextCursor: isArray ? null : res?.next_cursor ?? null,
        currentPage: isArray ? null : res?.current_page ?? null,
        lastPage: isArray ? null : res?.last_page ?? null
    }

}


const initialResult = normalizeResponse(allUploads)


const items = ref([
    ...initialResult.data
])


const cursor = ref(
    initialResult.nextCursor
)


const page = ref(
    initialResult.currentPage &&
        initialResult.lastPage &&
        initialResult.currentPage < initialResult.lastPage
        ? initialResult.currentPage + 1
        : null
)


const loading = ref(false)


const showLoadMore = computed(() => {

    return cursor.value !== null || page.value !== null

})


const getUploadKey = (upload) => {

    return upload?.id ??
        upload?.slug ??
        upload?.public_url ??
        upload?.name

}



const appendUniqueUploads = (newItems) => {

    const existingKeys = new Set(
        items.value.map(getUploadKey)
    )


    const uniqueItems = newItems.filter(upload => {

        const key = getUploadKey(upload)

        if (existingKeys.has(key)) {
            return false
        }

        existingKeys.add(key)

        return true

    })


    items.value.push(...uniqueItems)

}



const loadMore = async () => {

    if (loading.value) {
        return
    }


    loading.value = true


    try {


        const payload = {
            per_page: 12
        }


        if (cursor.value) {

            payload.cursor = cursor.value
            payload.cursor_pagination = true

        }
        else if (page.value) {

            payload.page = page.value

        }



        const res = await fetchFromApi(
            route('home.all-uploads'),
            payload,
            {
                key: smartCacheKey.API_HOME_PAGE_ALL_UPLOAD,
                ttl: smartCacheTTL.SEARCH_FAST_CHANGING
            }
        )



        const result = normalizeResponse(res)



        appendUniqueUploads(result.data)



        cursor.value = result.nextCursor



        if (result.currentPage && result.lastPage) {

            page.value =
                result.currentPage < result.lastPage
                    ? result.currentPage + 1
                    : null

        }
        else {

            page.value = null

        }



    }
    catch (error) {

        console.error(error)

    }
    finally {

        loading.value = false

    }

}



emit('ready')

</script>


<template>

    <section class="card home-section-card all-release-section">

        <div class="card-body">


            <div class="section-heading">

                <p class="section-kicker">
                    Library
                </p>

                <h2>
                    All
                </h2>

            </div>



            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3">

                <div v-for="upload in items" :key="upload.id" class="col">

                    <UploadSingleItemCard :upload="upload" :showLatestReleaseBadge="false" stableLayout />

                </div>


            </div>

            <div v-if="items.length === 0" class="empty-state">

                <h3>
                    No releases found
                </h3>

                <p>
                    The catalog is empty for now.
                </p>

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
