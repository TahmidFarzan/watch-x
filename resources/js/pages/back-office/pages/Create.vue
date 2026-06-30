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

    <div class="dynamic-page back-office-pages-create-page">

        <div class="card shadow-sm"><div class="card-body">

            <div class="row g-4">

                <div class="col-md-12 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{ pageTitle }}</h5>
                </div>

                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-header fw-semibold">Basic Information</div><div class="card-body">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <input v-model="saveForm.title" placeholder="Title" class="form-control">
                            </div>

                            <div class="col-md-12">
                                <textarea v-model="saveForm.brief" rows="3" placeholder="Brief" class="form-control"></textarea>
                            </div>

                            <div v-if="!saveForm?.is_default" class="col-md-12">
                                <TinyMCEEditor inputField="body" :form="saveForm" erroField="body" :isSimple="false" />
                            </div>

                        </div>

                    </div></div>
                </div>

                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-header fw-semibold">Hierarchy</div><div class="card-body">

                        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" v-model="saveForm.has_parent"><label class="form-check-label">Has Parent</label></div>

                        <div v-if="saveForm.has_parent" class="mt-3">
                            <SelectInfinityLoadingApi :form="saveForm" fieldName="parent_id" :apiUrl="pageApiUrl"
                                :multiple="false" placeholder="Parent Page" :selectedItem="page?.parent || null"
                                selectedLabelKey="indentation_title" selectedValueKey="id"
                                apiLabelKey="indentation_title" apiValueKey="id" />
                        </div>

                    </div></div>
                </div>

                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-header fw-semibold">SEO</div><div class="card-body">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <input v-model="saveForm.seo_title" placeholder="SEO Title" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <textarea v-model="saveForm.seo_brief" rows="2" placeholder="SEO Brief" class="form-control"></textarea>
                            </div>

                            <div class="col-md-12">
                                <SelectTaggable :key="seoKeywordsKey" :selectedItem="saveForm.seo_keywords"
                                    fieldName="seo_keywords" :form="saveForm" placeholder="SEO Keywords" />
                            </div>

                        </div>

                    </div></div>
                </div>


                <div class="col-md-12 d-flex justify-content-between align-items-center">
                    <button @click="handleSave" :disabled="saveForm.processing" class="btn btn-success" type="button">
                        <FontAwesomeIcon v-if="saveForm.processing" icon="spinner" spin class="me-2" />
                        <FontAwesomeIcon v-else icon="save" class="me-2" />
                        Save
                    </button>
                </div>

            </div>

        </div></div>

    </div>

</template>
