<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'

import { onMounted, nextTick, inject } from 'vue'
import { Head } from '@inertiajs/vue3'

defineOptions({ layout: Layout })

onMounted(async () => {

    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', active: true }
            ],
        })
    )
})
</script>

<template>

    <Head title="Dashboard" />
    <div class="dynamic-page auth-user-dashboard-page">
        <div class="row g-3">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-body">

                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
