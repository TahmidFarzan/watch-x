<template>
    <BToastOrchestrator />
</template>

<script setup>
import { computed, watch } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { useToastController } from 'bootstrap-vue-next'

const page = usePage()
const { create: toastCreate } = useToastController()

const flashMessage = computed(() => page.props.flashMessage)

function getToastOptions(status) {
    switch (status) {
        case 'success':
            return {
                variant: 'success',
                title: 'Success'
            }

        case 'error':
            return {
                variant: 'danger',
                title: 'Error'
            }

        case 'warning':
            return {
                variant: 'warning',
                title: 'Warning'
            }

        case 'info':
            return {
                variant: 'info',
                title: 'Info'
            }

        default:
            return {
                variant: 'primary',
                title: 'Notification'
            }
    }
}

watch(
    flashMessage,
    newVal => {
        if (!newVal?.message) return

        const { variant, title } = getToastOptions(newVal.status)

        toastCreate({
            title,
            body: newVal.message,
            variant,
            solid: true,
            autoHideDelay: 3000
        })

        page.props.flashMessage = null
    },
    { immediate: true }
)
</script>
