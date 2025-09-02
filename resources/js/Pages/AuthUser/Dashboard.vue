<template>

    <Head title="Dashboard" />
    <BRow :gutter-x="2" :gutter-y="2">
        <BCol md="12">
            <BCard>

            </BCard>
        </BCol>
    </BRow>
</template>


<script setup>
import Layout from '@/Pages/Layouts/AuthLayout.vue'

import { onMounted, nextTick, inject } from 'vue'
import { Head } from '@inertiajs/vue3'

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")

onMounted(async () => {

    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', active: true }
                // { text: 'Dashboard', href: route('auth-user.dashboard.index') },
            ],
        })
    )

    pageReady.value = true
})
</script>
