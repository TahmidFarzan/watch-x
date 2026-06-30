<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'

import SelectInfinityLoadingApi from '@/components/common/multi-select/SelectInfinityLoadingApi.vue'
import SelectTaggable from '@/components/common/multi-select/SelectTaggable.vue'
import TinyMCEEditor from '@/components/common/tinymce/Editor.vue'

import { computed, onMounted, nextTick, ref } from 'vue'
import { Head, useForm, router } from '@inertiajs/vue3'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library } from '@fortawesome/fontawesome-svg-core'
import { faSave, faSpinner } from '@fortawesome/free-solid-svg-icons'

library.add(faSave, faSpinner)

defineOptions({ layout: Layout })

const { page } = defineProps({
    page: Object,
})

const seoKeywordsKey = ref(0)

const isUpdate = computed(() => !!page?.slug)

const pageTitle = computed(() =>
    isUpdate.value ? `${page?.title} Edit` : 'Create Page'
)

const saveForm = useForm({
    title: page?.title ?? null,
    brief: page?.brief ?? null,
    body: page?.body ?? null,

    has_parent: page?.has_parent ?? false,
    parent_id: page?.parent_id ?? null,

    is_default: page?.is_default ?? false,
    is_published: page?.is_published ?? false,

    seo_title: page?.seo_title ?? null,
    seo_brief: page?.seo_brief ?? null,
    seo_keywords: page?.seo_keywords ? page.seo_keywords.split(',') : [],
})

const pageApiUrl = computed(() => route('search.page-tree'))

function validateForm() {
    saveForm.clearErrors()

    let valid = true

    if (!saveForm.title) valid = false
    if (!saveForm.brief) valid = false
    if (!saveForm?.is_default && !saveForm.body) valid = false
    if (saveForm.has_parent && !saveForm.parent_id) valid = false

    return valid
}

function handleSave() {
    if (saveForm.processing) return
    if (!validateForm()) return

    const config = {
        preserveScroll: true,
        preserveState: true,
        forceFormData: true,
        onSuccess: () => {
            saveForm.clearErrors()
        }
    }

    if (isUpdate.value) {
        router.post(
            route('back-office.pages.update', { slug: page?.slug }),
            { ...saveForm.data(), _method: 'patch' },
            config
        )
    } else {
        saveForm.post(route('back-office.pages.save'), config)
    }
}

onMounted(async () => {
    await nextTick()

    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                { text: 'Pages', href: route('back-office.pages.index') },
                { text: pageTitle.value, active: true },
            ],
        })
    )
})
</script>

<template>

    <Head :title="pageTitle" />

    <div class="dynamic-page">

        <BCard>

            <BRow class="g-4">

                <BCol md="12" class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{ pageTitle }}</h5>
                </BCol>

                <BCol md="12">
                    <BCard header="Basic Information">

                        <BRow class="g-3">

                            <BCol md="6">
                                <BFormInput v-model="saveForm.title" placeholder="Title" />
                            </BCol>

                            <BCol md="12">
                                <BFormTextarea v-model="saveForm.brief" rows="3" placeholder="Brief" />
                            </BCol>

                            <BCol md="12" v-if="!saveForm?.is_default">
                                <TinyMCEEditor inputField="body" :form="saveForm" erroField="body" :isSimple="false" />
                            </BCol>

                        </BRow>

                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="Hierarchy">

                        <BFormCheckbox v-model="saveForm.has_parent">
                            Has Parent
                        </BFormCheckbox>

                        <div v-if="saveForm.has_parent" class="mt-3">
                            <SelectInfinityLoadingApi :form="saveForm" fieldName="parent_id" :apiUrl="pageApiUrl"
                                :multiple="false" placeholder="Parent Page" :selectedItem="page?.parent || null"
                                selectedLabelKey="indentation_title" selectedValueKey="id"
                                apiLabelKey="indentation_title" apiValueKey="id" />
                        </div>

                    </BCard>
                </BCol>

                <BCol md="12">
                    <BCard header="SEO">

                        <BRow class="g-3">

                            <BCol md="6">
                                <BFormInput v-model="saveForm.seo_title" placeholder="SEO Title" />
                            </BCol>

                            <BCol md="6">
                                <BFormTextarea v-model="saveForm.seo_brief" rows="2" placeholder="SEO Brief" />
                            </BCol>

                            <BCol md="12">
                                <SelectTaggable :key="seoKeywordsKey" :selectedItem="saveForm.seo_keywords"
                                    fieldName="seo_keywords" :form="saveForm" placeholder="SEO Keywords" />
                            </BCol>

                        </BRow>

                    </BCard>
                </BCol>


                <BCol md="12" class="d-flex justify-content-between align-items-center">
                    <BButton variant="success" @click="handleSave" :disabled="saveForm.processing">
                        <FontAwesomeIcon v-if="saveForm.processing" icon="spinner" spin class="me-2" />
                        <FontAwesomeIcon v-else icon="save" class="me-2" />
                        Save
                    </BButton>
                </BCol>

            </BRow>

        </BCard>

    </div>

</template>
