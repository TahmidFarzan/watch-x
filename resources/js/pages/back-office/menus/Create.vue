<template>

    <Head :title="isUpdate ? `${menu?.name}` + ' edit' : 'Menu create'" />
    <div class="dynamic-page">
        <BCard :header="isUpdate ? `${menu?.name}` + ' edit' : 'Menu create'" header-tag="header">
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

                    <BCol md="12">
                        <BRow class="g-3">
                            <BCol md="4">
                                <BRow>
                                    <BCol md="4" class="d-flex align-items-center">
                                        <label class="col-form-label col-form-label-sm">Topbar</label>
                                    </BCol>
                                    <BCol md="8">
                                        <BFormCheckbox v-model="saveForm.is_topbar" switch size="lg" />
                                    </BCol>
                                </BRow>
                            </BCol>

                            <BCol md="4">
                                <BRow>
                                    <BCol md="4" class="d-flex align-items-center">
                                        <label class="col-form-label col-form-label-sm">Header</label>
                                    </BCol>
                                    <BCol md="8">
                                        <BFormCheckbox v-model="saveForm.is_header" switch size="lg" />
                                    </BCol>
                                </BRow>
                            </BCol>

                            <BCol md="4">
                                <BRow>
                                    <BCol md="4" class="d-flex align-items-center">
                                        <label class="col-form-label col-form-label-sm">Footer</label>
                                    </BCol>
                                    <BCol md="8">
                                        <BFormCheckbox v-model="saveForm.is_footer" switch size="lg" />
                                    </BCol>
                                </BRow>
                            </BCol>
                        </BRow>
                    </BCol>

                    <BCol md="6">
                        <BRow>
                            <BCol md="4" class="d-flex align-items-center">
                                <label class="col-form-label col-form-label-sm">Active</label>
                            </BCol>
                            <BCol md="8">
                                <BFormCheckbox v-model="saveForm.is_active" switch size="lg" />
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

import { computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faSave } from '@fortawesome/free-solid-svg-icons'

defineOptions({ layout: Layout })

FontAwesomeLibrary.add(faSave)

const { menu } = defineProps({
    menu: Object,
})

const pageReady = inject("pageReady")
const isUpdate = computed(() => !!menu?.slug)

const saveForm = useForm({
    name: menu?.name || null,
    is_topbar: menu?.is_topbar ?? false,
    is_header: menu?.is_header ?? false,
    is_footer: menu?.is_footer ?? false,
    is_active: menu?.is_active ?? true,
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
            route('back-office.menus.update', { slug: menu?.slug }),
            { ...saveForm.data(), _method: 'patch' },
            requestConfig
        )
    } else {
        saveForm.post(route('back-office.menus.save'), requestConfig)
    }
}

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Menus', href: route('back-office.menus.index') },

                { text: (isUpdate.value ? `${menu?.name}` + " edit" : 'Menu create'), active: true }
            ],
        })
    )

    pageReady.value = true
})
</script>
