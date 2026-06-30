<template>

    <Head :title="isUpdate ? `${googleAdsence?.name}` + ' edit' : 'Google adsence create'" />
    <div class="dynamic-page back-office-google-adsences-create-page">
        <div class="card shadow-sm"><div class="card-header fw-semibold">isUpdate ? `${googleAdsence?.name}` + ' edit' : 'Google adsence create'</div><div class="card-body">
            <form @submit.prevent="handleSave" enctype="multipart/form-data" name="saveForm">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">
                                Name <span class="text-danger">*</span>
                            </label>
                            <input v-model="saveForm.name" placeholder="Enter name" size="sm" class="form-control" :class="{ 'is-invalid': saveForm.errors.name }">
                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.name }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">
                                Slot id <span class="text-danger">*</span>
                            </label>
                            <input v-model="saveForm.slot_id" placeholder="Enter slot id" size="sm" class="form-control" :class="{ 'is-invalid': saveForm.errors.slot_id }">
                            <div class="invalid-feedback d-block">
                                {{ saveForm.errors.slot_id }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">
                                        Type <span class="text-danger">*</span>
                                    </label>

                                    <SelectInfinityLoadingApi :selectedItem="googleAdsence?.type"
                                        fieldName="type" :form="saveForm" :apiUrl="route('search.google-adsence-types')"
                                        :error="saveForm.errors.type" selectedLabelKey="name"
                                        selectedValueKey="id" apiLabelKey="name" apiValueKey="id" :multiple="false"
                                        />

                                    <div class="invalid-feedback d-block">
                                        {{ saveForm.errors.type }}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">
                                        Position <span class="text-danger">*</span>
                                    </label>

                                    <SelectInfinityLoadingApi :selectedItem="googleAdsence?.position"
                                        fieldName="position" :form="saveForm" :apiUrl="route('search.google-adsence-positions')"
                                        :error="saveForm.errors.position" selectedLabelKey="name"
                                        selectedValueKey="id" apiLabelKey="name" apiValueKey="id" :multiple="false"
                                        />

                                    <div class="invalid-feedback d-block">
                                        {{ saveForm.errors.position }}
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-4 d-flex align-items-center">
                                <label class="col-form-label col-form-label-sm">Use full width responsive</label>
                            </div>
                            <div class="col-md-8">
                                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" v-model="saveForm.use_full_width_responsive"><label class="form-check-label"></label></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 text-center">
                        <button type="submit" :disabled="saveForm.processing" class="btn btn-outline-success">
                            <span v-if="saveForm.processing" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            <FontAwesomeIcon icon="save" v-else class="me-1" />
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
import SelectInfinityLoadingApi from '@/components/common/multi-select/SelectInfinityLoadingApi.vue'

import { computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faSave } from '@fortawesome/free-solid-svg-icons'

defineOptions({ layout: Layout })

FontAwesomeLibrary.add(faSave)

const { googleAdsence } = defineProps({
    googleAdsence: Object,
})

const isUpdate = computed(() => !!googleAdsence?.slug)

const saveForm = useForm({
    name: googleAdsence?.name || null,
    slot_id: googleAdsence?.slot_id || null,
    type: googleAdsence?.type || null,
    position: googleAdsence?.position || null,
    use_full_width_responsive: googleAdsence?.use_full_width_responsive ?? false,
})

function validateForm() {
    saveForm.clearErrors()
    let valid = true

    if (!saveForm.name || saveForm.name.trim() === '') {
        saveForm.setError('name', 'Name is required.')
        valid = false
    } else if (saveForm.name.length > 200) {
        saveForm.setError('name', 'Name must not exceed 200 characters.')
        valid = false
    }

    if (!saveForm.slot_id || saveForm.slot_id.trim() === '') {
        saveForm.setError('slot_id', 'Slot id is required.')
        valid = false
    } else if (saveForm.slot_id.length > 200) {
        saveForm.setError('slot_id', 'Slot id must not exceed 200 characters.')
        valid = false
    }

    if (!saveForm.type || saveForm.type.trim() === '') {
        saveForm.setError('type', 'Type is required.')
        valid = false
    }

    if (!saveForm.position || saveForm.position.trim() === '') {
        saveForm.setError('position', 'Position is required.')
        valid = false
    }

    return valid
}

function handleSave() {
    if (saveForm.processing) return

    if (!validateForm()) return

    saveForm.processing = true

    const requestConfig = {
        preserveScroll: true,
        preserveState: true,
        forceFormData: true,
        onSuccess: () => {
            saveForm.reset()
            saveForm.clearErrors()
        },
        onError: (errors) => {
            saveForm.clearErrors()
            saveForm.setError(errors)
        },
        onFinish: () => {
            saveForm.processing = false
        }
    }

    if (isUpdate.value) {
        intertiaJsRoute.post(
            route('back-office.google-adsences.update', { slug: googleAdsence?.slug }),
            { ...saveForm.data(), _method: 'patch' },
            requestConfig
        )
    } else {
        saveForm.post(route('back-office.google-adsences.save'), requestConfig)
    }
}

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Google Adsences', href: route('back-office.google-adsences.index') },

                { text: (isUpdate.value ? `${googleAdsence?.name}` + " edit" : 'Google Adsence create'), active: true }
            ],
        })
    )
})
</script>
