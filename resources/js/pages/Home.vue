<template>
    <Head title="Home" />

    <BRow class="justify-content-center mt-5">
        <BCol md="6" lg="5">
            <BCard class="text-center border-0 shadow">
                Home
            </BCard>
        </BCol>
    </BRow>
</template>

<script setup>
import Layout from '@/pages/layouts/PublicLayout.vue'

import { Head, useForm } from '@inertiajs/vue3'
import { inject, onMounted, ref } from 'vue'

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

const appEnv = import.meta.env.VITE_APP_ENV

onMounted(() => {
    pageReady.value = true
})
</script>
