<template>

    <Head title="Setting" />
    <div class="dynamic-page">
        <BCard header="Robots.txt edit" header-tag="header">
            <BForm @submit.prevent="handleRobotsTxtSettingSave" enctype="multipart/form-data"
                name="saveForm">
                <div class="row g-3">
                    <div class="col-md-12">
                        <BFormGroup label="Robots.txt">
                            <BFormTextarea v-if="textareaReady" v-model="saveForm.robots_txt"
                                :state="saveForm.errors.robots_txt ? false : null"
                                placeholder="Enter Robots.txt content" rows="8" />
                            <BFormInvalidFeedback v-if="saveForm.errors.robots_txt">
                                {{ saveForm.errors.robots_txt }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </div>

                    <div class="col-md-12 text-center">
                        <BButton type="submit" variant="primary" :disabled="saveForm.processing">
                            <BSpinner small class="me-2" v-if="saveForm.processing" />
                            Save
                        </BButton>
                    </div>
                </div>
            </BForm>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'

defineOptions({ layout: Layout })

const pageReady = inject("pageReady")
const textareaReady = ref(false)

const { robotsTxt } = defineProps({
    robotsTxt: Object,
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
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Settings', href: route('back-office.settings.index') },
                { text: 'Robots.txt Edit', active: true }
            ],
        })
    )

    textareaReady.value = true
    pageReady.value = true
})
</script>
