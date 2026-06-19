<template>

    <Head :title="isUpdate ? `${theme?.name}` + ' edit' : 'Theme create'" />
    <div class="dynamic-page">
        <BCard :header="isUpdate ? `${theme?.name}` + ' edit' : 'Theme create'" header-tag="header">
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
                                <BFormGroup>
                                    <template #label>
                                        Topbar menu <span class="text-danger">*</span>
                                    </template>

                                    <MultiSelectInfinityLoadingApi :selectedItem="theme?.topbar_menu"
                                        fieldName="topbar_menu_id" :form="saveForm" :apiUrl="route('search.menus')+'?is_topbar=true'"
                                        :error="saveForm.errors.topbar_menu_id" selectedLabelKey="indentation_name"
                                        selectedValueKey="id" apiLabelKey="name" apiValueKey="id" :multiple="false"
                                        v-if="pageReady" />

                                    <BFormInvalidFeedback v-if="saveForm.errors.topbar_menu_id">
                                        {{ saveForm.errors.topbar_menu_id }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="4">
                                <BFormGroup>
                                    <template #label>
                                        Header menu <span class="text-danger">*</span>
                                    </template>

                                    <MultiSelectInfinityLoadingApi :selectedItem="theme?.header_menu"
                                        fieldName="header_menu_id" :form="saveForm" :apiUrl="route('search.menus')+'?is_header=true'"
                                        :error="saveForm.errors.header_menu_id" selectedLabelKey="indentation_name"
                                        selectedValueKey="id" apiLabelKey="name" apiValueKey="id" :multiple="false"
                                        v-if="pageReady" />

                                    <BFormInvalidFeedback v-if="saveForm.errors.header_menu_id">
                                        {{ saveForm.errors.header_menu_id }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
                            </BCol>

                            <BCol md="4">
                                <BFormGroup>
                                    <template #label>
                                        Footer menu <span class="text-danger">*</span>
                                    </template>

                                    <MultiSelectInfinityLoadingApi :selectedItem="theme?.footer_menu"
                                        fieldName="footer_menu_id" :form="saveForm" :apiUrl="route('search.menus')+'?is_footer=true'"
                                        :error="saveForm.errors.footer_menu_id" selectedLabelKey="indentation_name"
                                        selectedValueKey="id" apiLabelKey="name" apiValueKey="id" :multiple="false"
                                        v-if="pageReady" />

                                    <BFormInvalidFeedback v-if="saveForm.errors.footer_menu_id">
                                        {{ saveForm.errors.footer_menu_id }}
                                    </BFormInvalidFeedback>
                                </BFormGroup>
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
import MultiSelectInfinityLoadingApi from '@/components/common/multi-select/InfinityLoadingApi.vue'

import { computed, onMounted, nextTick, inject } from 'vue'
import { Head, useForm, router as intertiaJsRoute } from '@inertiajs/vue3'

import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome"
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faSave } from '@fortawesome/free-solid-svg-icons'

defineOptions({ layout: Layout })

FontAwesomeLibrary.add(faSave)

const { theme } = defineProps({
    theme: Object,
})

const pageReady = inject("pageReady")
const isUpdate = computed(() => !!theme?.slug)

const saveForm = useForm({
    name: theme?.name || null,
    topbar_menu_id: theme?.topbar_menu_id || '',
    header_menu_id: theme?.header_menu_id || '',
    footer_menu_id: theme?.footer_menu_id || '',
    is_active: theme?.is_active ?? true,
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
            route('back-office.themes.update', { slug: theme?.slug }),
            { ...saveForm.data(), _method: 'patch' },
            requestConfig
        )
    } else {
        saveForm.post(route('back-office.themes.save'), requestConfig)
    }
}

onMounted(async () => {
    await nextTick()
    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Dashboard', href: route('auth-user.dashboard.index') },
                { text: 'Themes', href: route('back-office.themes.index') },

                { text: (isUpdate.value ? `${theme?.name}` + " edit" : 'Theme create'), active: true }
            ],
        })
    )

    pageReady.value = true
})
</script>
