<template>

    <Head title="Setting" />
    <div class="dynamic-page back-office-settings-ads-txt-edit-page">
        <div class="card shadow-sm"><div class="card-header fw-semibold">Ads.txt edit</div><div class="card-body">
            <form @submit.prevent="handleSave" enctype="multipart/form-data" name="saveForm">
                <div class="row g-3">
                    <div class="col-md-12">
                        <div class="mb-3"><label class="form-label">Robots.txt</label>
                            <textarea v-if="textareaReady" v-model="saveForm.ads_txt" placeholder="Enter Ads.txt content" rows="8" class="form-control" :class="{ 'is-invalid': saveForm.errors.ads_txt }"></textarea>
                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.ads_txt }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 text-center">
                        <button type="submit" :disabled="saveForm.processing" class="btn btn-primary">
                            <span class="spinner-border spinner-border-sm me-2" v-if="saveForm.processing" role="status" aria-hidden="true"></span>
                            Save
                        </button>
                    </div>
                </div>
            </form>
        </div></div>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'

import { ref, onMounted, nextTick, inject } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'

defineOptions({ layout: Layout })

const textareaReady = ref(false)

const { adsTxt } = defineProps({
    adsTxt: Object,
})

const saveForm = useForm({
    ads_txt: adsTxt ?? null,
})

function validateForm() {
    saveForm.clearErrors()
    let valid = true

    if (!saveForm.ads_txt || saveForm.ads_txt.trim() === '') {
        saveForm.setError('ads_txt', 'Ads txt is required.')
        valid = false
    }

    return valid
}

function handleSave() {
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
        onFinish: () =>{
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
                { text: 'Ads.txt edit', active: true }
            ],
        })
    )

    textareaReady.value = true
})
</script>
