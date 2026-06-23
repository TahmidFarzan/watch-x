<template>

    <Head :title="isUpdate ? `${googleAdsence?.name}` + ' edit' : 'Google adsence create'" />
    <div class="dynamic-page">
        <BCard :header="isUpdate ? `${googleAdsence?.name}` + ' edit' : 'Google adsence create'" header-tag="header">
            <BForm @submit.prevent="handleSave" enctype="multipart/form-data" name="saveForm">
                <BRow class="g-3">
                    <BCol md="6">
                        <BFormGroup>
                            <template #label>
                                Name <span class="text-danger">*</span>
                            </template>
                            <BFormInput v-model="saveForm.name" :state="saveForm.errors.name ? false : null"
                                placeholder="Enter name" size="sm" />
                            <BFormInvalidFeedback v-if="saveForm.errors.name">
                                {{ saveForm.errors.name }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="6">
                        <BFormGroup>
                            <template #label>
                                Slot id <span class="text-danger">*</span>
                            </template>
                            <BFormInput v-model="saveForm.slot_id" :state="saveForm.errors.slot_id ? false : null"
                                placeholder="Enter slot id" size="sm" />
                            <BFormInvalidFeedback v-if="saveForm.errors.slot_id">
                                {{ saveForm.errors.slot_id }}
                            </BFormInvalidFeedback>
                        </BFormGroup>
                    </BCol>

                    <BCol md="12">
                        <BRow class="g-3">
                            <BCol md="6">
                                <BFormGroup>
                                    <template #label>
                                        Type <span class="text-danger">*</span>
                                    </template>

                                    <MultiSelectInfinityLoadingApi :selectedItem="googleAdsence?.type"
                                        fieldName="type" :form="saveForm" :apiUrl="route('search.google-adsence-types')"
                                        :error="saveForm.errors.type" selectedLabelKey="name"
                                        selectedValueKey="id" apiLabelKey="name" apiValueKey="id" :multiple="false"
                                        />

                                    <BFormInvalidFeedback v-if="saveForm.errors.type">
                                        {{ saveForm.errors.type }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="6">
                                <BFormGroup>
                                    <template #label>
                                        Position <span class="text-danger">*</span>
                                    </template>

                                    <MultiSelectInfinityLoadingApi :selectedItem="googleAdsence?.position"
                                        fieldName="position" :form="saveForm" :apiUrl="route('search.google-adsence-positions')"
                                        :error="saveForm.errors.position" selectedLabelKey="name"
                                        selectedValueKey="id" apiLabelKey="name" apiValueKey="id" :multiple="false"
                                        />

                                    <BFormInvalidFeedback v-if="saveForm.errors.position">
                                        {{ saveForm.errors.position }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>


                        </BRow>
                    </BCol>

                    <BCol md="6">
                        <BRow>
                            <BCol md="4" class="d-flex align-items-center">
                                <label class="col-form-label col-form-label-sm">Use full width responsive</label>
                            </BCol>
                            <BCol md="8">
                                <BFormCheckbox v-model="saveForm.use_full_width_responsive" switch size="sm" />
                            </BCol>
                        </BRow>
                    </BCol>

                    <BCol md="12" class="text-center">
                        <BButton type="submit" variant="outline-success" :disabled="saveForm.processing">
                            <BSpinner small v-if="saveForm.processing" />
                            <FontAwesomeIcon icon="save" v-else class="me-1" />
                            Save
                        </BButton>
                    </BCol>
                </BRow>
            </BForm>
        </BCard>
    </div>
</template>

<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import MultiSelectInfinityLoadingApi from '@/components/common/multi-select/InfinityLoadingApi.vue'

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
