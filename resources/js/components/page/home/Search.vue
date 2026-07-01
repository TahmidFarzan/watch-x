<template>
    <form @submit.prevent="submit">
        <div class="input-group home-search-box">
            <input type="search" v-model="form.search" placeholder="Search movies, series, genres..." class="form-control">
            <button type="submit" :disabled="form.processing" class="btn btn-primary">
                <span v-if="form.processing" class="spinner-border spinner-border-sm me-2" role="status"
                    aria-hidden="true"></span>
                <FontAwesomeIcon icon="magnifying-glass" />
            </button>
        </div>
    </form>
</template>

<script setup>
import { useForm, router } from '@inertiajs/vue3'
import { itemListFilterParameters } from '@/composables/useUtil'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faMagnifyingGlass } from '@fortawesome/free-solid-svg-icons'
FontAwesomeLibrary.add(faMagnifyingGlass)

const form = useForm({
    search: null
})

const getCurrentUrl = () => window.location.href

const submit = () => {
    if (form.processing) return

    const params = itemListFilterParameters(form.data())

    router.get(route('search'), params, {
        replace: true,
        preserveScroll: true,
        preserveState: true
    })
}
</script>

<style scoped>
.home-search-box {
    min-height: 54px;
    border-radius: 8px;
    box-shadow: 0 16px 38px var(--cinema-search-shadow);
}

.home-search-box .form-control {
    min-height: 54px;
    border-top-left-radius: 8px;
    border-bottom-left-radius: 8px;
    font-size: 1rem;
}

.home-search-box .btn {
    min-width: 64px;
    border-top-right-radius: 8px;
    border-bottom-right-radius: 8px;
}
</style>
