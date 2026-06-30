<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'

import { computed, onMounted, nextTick, watch } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'

import { useTheme } from '@/composables/useTheme'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faSave, faSpinner } from '@fortawesome/free-solid-svg-icons'

FontAwesomeLibrary.add(faSave, faSpinner)

defineOptions({ layout: Layout })

const { theme = {} } = defineProps({
    theme: {
        type: Object,
        default: () => ({}),
    },
})

const {
    themeValueTypes,
    isEmpty,
    getDefaultValueByType,
} = useTheme()

const isUpdate = computed(() => !!theme?.slug)

const pageTitle = computed(() => {
    return isUpdate.value
        ? `${theme?.label || 'Theme'} edit`
        : 'Theme create'
})

function hasFormValue(value) {
    if (value === false || value === 0) return true
    if (value instanceof File) return true
    if (Array.isArray(value)) return value.length > 0
    if (typeof value === 'object' && value !== null) return Object.keys(value).length > 0

    return !isEmpty(value)
}

function normalizeValueByType(type, value) {
    if (value === null || value === undefined) {
        const defaultValue = getDefaultValueByType(type)

        if (defaultValue !== null && defaultValue !== undefined) {
            return defaultValue
        }

        if (type === themeValueTypes.BOOLEAN) {
            return false
        }

        return ''
    }

    if (
        [themeValueTypes.JSON, themeValueTypes.ARRAY].includes(type) &&
        typeof value !== 'string'
    ) {
        return JSON.stringify(value, null, 2)
    }

    if (type === themeValueTypes.BOOLEAN) {
        return value === true || value === 'true' || value === 1 || value === '1'
    }

    return value
}

const saveForm = useForm({
    group: theme?.group ?? '',
    label: theme?.label ?? '',
    type: theme?.type ?? '',
    value: normalizeValueByType(theme?.type, theme?.value),
})

const booleanOptions = [
    {
        value: true,
        text: 'True',
    },
    {
        value: false,
        text: 'False',
    },
]

const hasThemeIdentity = computed(() => {
    return !isEmpty(saveForm.group) && !isEmpty(saveForm.label)
})

const canSubmit = computed(() => {
    return hasThemeIdentity.value &&
        !isEmpty(saveForm.label) &&
        !isEmpty(saveForm.type) &&
        hasFormValue(saveForm.value) &&
        !saveForm.processing
})

watch(
    () => saveForm.type,
    (type) => {
        saveForm.clearErrors('value')

        if (
            [themeValueTypes.JSON, themeValueTypes.ARRAY].includes(type) &&
            hasFormValue(saveForm.value) &&
            typeof saveForm.value !== 'string'
        ) {
            saveForm.value = JSON.stringify(saveForm.value, null, 2)
            return
        }

        if (!hasFormValue(saveForm.value)) {
            saveForm.value = normalizeValueByType(type, null)
        }
    },
    {
        immediate: true,
    }
)

function handleImageChange(event) {
    const file = event.target.files?.[0] ?? null

    if (file) {
        saveForm.value = file
    }
}

function validateForm() {
    saveForm.clearErrors()

    let valid = true

    if (isEmpty(saveForm.group)) {
        saveForm.setError('group', 'Group is required.')
        valid = false
    }

    if (isEmpty(saveForm.label)) {
        saveForm.setError('label', 'Label is required.')
        valid = false
    }

    if (isEmpty(saveForm.type)) {
        saveForm.setError('type', 'Type is required.')
        valid = false
    }

    if (!hasFormValue(saveForm.value)) {
        saveForm.setError('value', 'Value is required.')
        valid = false
    }

    if (hasFormValue(saveForm.value) && saveForm.type === themeValueTypes.INTEGER) {
        if (!Number.isInteger(Number(saveForm.value))) {
            saveForm.setError('value', 'Value must be an integer.')
            valid = false
        }
    }

    if (hasFormValue(saveForm.value) && saveForm.type === themeValueTypes.TEXT) {
        if (typeof saveForm.value !== 'string') {
            saveForm.setError('value', 'Value must be text.')
            valid = false
        }
    }

    if (hasFormValue(saveForm.value) && [themeValueTypes.FLOAT, themeValueTypes.DECIMAL].includes(saveForm.type)) {
        if (Number.isNaN(Number(saveForm.value))) {
            saveForm.setError('value', 'Value must be a valid number.')
            valid = false
        }
    }

    if (hasFormValue(saveForm.value) && [themeValueTypes.JSON, themeValueTypes.ARRAY].includes(saveForm.type)) {
        try {
            const parsedValue = JSON.parse(saveForm.value)

            if (saveForm.type === themeValueTypes.ARRAY && !Array.isArray(parsedValue)) {
                saveForm.setError('value', 'Value must be a valid JSON array.')
                valid = false
            }
        } catch {
            saveForm.setError('value', 'Value must be valid JSON.')
            valid = false
        }
    }

    if (hasFormValue(saveForm.value) && saveForm.type === themeValueTypes.URL) {
        try {
            new URL(saveForm.value)
        } catch {
            saveForm.setError('value', 'Value must be a valid URL.')
            valid = false
        }
    }

    if (hasFormValue(saveForm.value) && saveForm.type === themeValueTypes.COLOR) {
        const colorRegex = /^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6}|[A-Fa-f0-9]{8})$/

        if (!colorRegex.test(saveForm.value)) {
            saveForm.setError('value', 'Value must be a valid hex color.')
            valid = false
        }
    }

    return valid
}

function handleSave() {
    if (saveForm.processing) return

    if (!validateForm()) return

    saveForm
        .transform((data) => ({
            ...data,
            _method: 'patch',
        }))
        .post(route('back-office.themes.update', { slug: theme?.slug }), {
            preserveScroll: true,
            preserveState: true,
            forceFormData: true,
            onSuccess: () => {
                saveForm.clearErrors()
            },
        })
}

onMounted(async () => {
    await nextTick()

    window.dispatchEvent(
        new CustomEvent('set-breadcrumb', {
            detail: [
                {
                    text: 'Themes',
                    href: route('back-office.themes.index'),
                },
                {
                    text: pageTitle.value,
                    active: true,
                },
            ],
        })
    )
})
</script>

<template>

    <Head :title="pageTitle" />

    <div class="dynamic-page back-office-themes-create-page">
        <div class="card shadow-sm"><div class="card-header fw-semibold">pageTitle</div><div class="card-body">
            <div v-if="!hasThemeIdentity" class="alert alert-danger" role="alert">
                <h3 class="h6 fw-semibold mb-1">
                    Invalid Theme Data
                </h3>

                <p class="small mb-0">
                    Theme group and label are required before updating this theme.
                </p>

                <div class="mt-3 small">
                    <p v-if="saveForm.errors.group" class="mb-1">
                        {{ saveForm.errors.group }}
                    </p>

                    <p v-if="saveForm.errors.label" class="mb-0">
                        {{ saveForm.errors.label }}
                    </p>
                </div>
            </div>

            <form v-else @submit.prevent="handleSave">
                <div class="card shadow-sm"><div class="card-body">
                    <div class="row g-3">
                        <div cols="12" class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">
                                    {{ saveForm.label }}
                                    <span class="text-danger">*</span>
                                </label>

                                <textarea v-if="saveForm.type === themeValueTypes.TEXT" v-model="saveForm.value"
                                    rows="4" class="form-control"
                                    :class="{ 'is-invalid': saveForm.errors.value }"></textarea>

                                <input v-else-if="saveForm.type === themeValueTypes.STRING" v-model="saveForm.value" type="text" class="form-control" :class="{ 'is-invalid': saveForm.errors.value }">

                                <select v-else-if="saveForm.type === themeValueTypes.BOOLEAN" v-model="saveForm.value" class="form-select" :class="{ 'is-invalid': saveForm.errors.value }">
                                    <option v-for="option in booleanOptions" :key="option.value" :value="option.value">
                                        {{ option.text }}
                                    </option>
                                </select>

                                <input v-else-if="saveForm.type === themeValueTypes.INTEGER" v-model="saveForm.value" type="number" step="1" class="form-control" :class="{ 'is-invalid': saveForm.errors.value }">

                                <input v-else-if="
                                    saveForm.type === themeValueTypes.FLOAT ||
                                    saveForm.type === themeValueTypes.DECIMAL
                                " v-model="saveForm.value" type="number" step="any" class="form-control" :class="{ 'is-invalid': saveForm.errors.value }">

                                <textarea v-else-if="
                                    saveForm.type === themeValueTypes.JSON ||
                                    saveForm.type === themeValueTypes.ARRAY
                                " v-model="saveForm.value" rows="6" placeholder="{&quot;key&quot;: &quot;value&quot;}" class="form-control font-monospace" :class="{ 'is-invalid': saveForm.errors.value }"></textarea>

                                <input v-else-if="saveForm.type === themeValueTypes.URL" v-model="saveForm.value" type="url" placeholder="https://example.com" class="form-control" :class="{ 'is-invalid': saveForm.errors.value }">

                                <input v-else-if="saveForm.type === themeValueTypes.IMAGE" type="file" accept="image/*" @change="handleImageChange" class="form-control" :class="{ 'is-invalid': saveForm.errors.value }">

                                <div v-else-if="saveForm.type === themeValueTypes.COLOR">
                                    <input v-model="saveForm.value" type="color" class="form-control theme-color-input">

                                    <input v-model="saveForm.value" type="text" placeholder="#000000" class="form-control" :class="{ 'is-invalid': saveForm.errors.value }">
                                </div>

                                <input v-else v-model="saveForm.value" type="text" class="form-control" :class="{ 'is-invalid': saveForm.errors.value }">

                                <div class="invalid-feedback d-block">
                                    {{ saveForm.errors.value }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 text-center">
                            <button type="submit" :disabled="!canSubmit" class="btn btn-success">
                                <span v-if="saveForm.processing" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                <FontAwesomeIcon icon="save" v-else class="me-1" />

                                {{ saveForm.processing ? 'Saving...' : 'Save' }}
                            </button>
                        </div>
                    </div>
                </div></div>

            </form>
        </div></div>
    </div>
</template>

<style scoped>
.theme-color-input {
    width: 4rem;
    min-width: 4rem;
    height: 2.375rem;
    padding: 0.25rem;
}
</style>
