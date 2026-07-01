<script setup>
import { computed, ref, watch } from 'vue'
import { usePage } from '@inertiajs/vue3'

const page = usePage()

const flashMessage = computed(() => page.props.flashMessage)
const messages = ref([])

function dismiss(id) {
    messages.value = messages.value.filter(message => message.id !== id)
}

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
        const id = Date.now()

        messages.value.push({
            id,
            title,
            body: newVal.message,
            variant
        })

        window.setTimeout(() => dismiss(id), 3000)

        page.props.flashMessage = null
    },
    { immediate: true }
)
</script>

<template>
    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div v-for="message in messages" :key="message.id" class="toast show border-0 shadow" role="alert"
            aria-live="assertive" aria-atomic="true">
            <div class="toast-header" :class="`text-bg-${message.variant}`">
                <strong class="me-auto">{{ message.title }}</strong>
                <button type="button" class="btn-close btn-close-white" aria-label="Close"
                    @click="dismiss(message.id)"></button>
            </div>
            <div class="toast-body">
                {{ message.body }}
            </div>
        </div>
    </div>
</template>

<style scoped>
.toast {
    color: var(--cinema-text);
    background: var(--cinema-surface);
    border: 1px solid var(--cinema-border);
}

.toast-body {
    color: var(--cinema-text-soft);
    background: var(--cinema-surface);
}
</style>
