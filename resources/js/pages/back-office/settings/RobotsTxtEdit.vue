<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'

defineOptions({ layout: Layout })

const textareaReady = ref(false)

const { robotsTxt } = defineProps({
    robotsTxt: String,
})

const saveForm = useForm({
    robots_txt: robotsTxt ?? null,
})

function validateForm() {
    saveForm.clearErrors()
    let valid = true

    if (!saveForm.robots_txt || saveForm.robots_txt.trim() === '') {
        saveForm.setError('robots_txt', 'Robots txt is required.')
        valid = false
    }

    return valid
}

function handleRobotsTxtSettingSave() {
    if (saveForm.processing) return
    if (!validateForm()) return
    saveForm.post(route('back-office.settings.robots-txt.save'), {
        preserveScroll: true,
        onSuccess: () => {
            saveForm.clearErrors()
            saveForm.reset()
        },
        onError: (errors) => {
            saveForm.clearErrors()
            saveForm.setError(errors)

        },
        onFinish: () => {
            saveForm.processing = false
        }
    })
}

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Settings', href: route('back-office.settings.index') },
                { text: 'Robots.txt Edit', active: true }
            ],
        })
    )

    textareaReady.value = true

})
</script>

<template>

    <Head title="Setting" />
    <div class="dynamic-page back-office-settings-robots-txt-edit-page">
        <div class="border border-1 rounded-2 p-2">
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label text-muted">Robots.txt</label>
                    <textarea v-if="textareaReady" v-model="saveForm.robots_txt" placeholder="Enter Robots.txt content"
                        rows="8" class="form-control" :class="{ 'is-invalid': saveForm.errors.robots_txt }"></textarea>
                    <div class="invalid-feedback d-block">
                        {{ saveForm.errors.robots_txt }}
                    </div>
                </div>

                <div class="col-md-12 text-center">
                    <button type="button" @click="handleRobotsTxtSettingSave" :disabled="saveForm.processing"
                        class="btn btn-primary">
                        <span class="spinner-border spinner-border-sm me-2" v-if="saveForm.processing" role="status"
                            aria-hidden="true"></span>
                        Save
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
