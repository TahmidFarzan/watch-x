<template>
    <BForm @submit.prevent="submit">
        <BInputGroup class="mt-3">
            <BFormInput type="search" v-model="form.search" placeholder="Search..." />
            <BButton type="submit" variant="primary" :disabled="form.processing">
                <BSpinner v-if="form.processing" small class="me-2" />
                <FontAwesomeIcon icon="magnifying-glass" />
            </BButton>
        </BInputGroup>
    </BForm>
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

    const params = itemListFilterParameters(
        getCurrentUrl(),
        form.data()
    )

    router.get(route('search'), params, {
        replace: true,
        preserveScroll: true,
        preserveState: true
    })
}
</script>
