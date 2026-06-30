<script setup>
import Layout from '@/pages/layouts/AuthLayout.vue'
import RecentActivities from '@/components/back-office/activity-log/RecentModelActivities.vue'

import { computed, onMounted, nextTick, inject } from 'vue'
import { Head } from '@inertiajs/vue3'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faPen } from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'
import { useTheme } from '@/composables/useTheme'

import { canUpdateTheme, } from '@/composables/useUserPermissions'

FontAwesomeLibrary.add(faPen)

defineOptions({ layout: Layout })

const { theme = {} } = defineProps({
    theme: {
        type: Object,
        default: () => ({}),
    },
})

const authUser = inject("authUser")

const {
    themeValueTypes,
    hasValue,
} = useTheme()

const notAvailableLabel = 'Not Available'
const trueLabel = 'True'
const falseLabel = 'False'

const pageTitle = computed(() => `${theme?.label || 'Theme'} Details`)

const formattedValue = computed(() => {
    const type = theme?.type
    const value = theme?.value

    if (!hasValue(value)) {
        return notAvailableLabel
    }

    if (type === themeValueTypes.BOOLEAN) {
        return value === true || value === 'true' || value === 1 || value === '1'
            ? trueLabel
            : falseLabel
    }

    if (
        type === themeValueTypes.JSON ||
        type === themeValueTypes.ARRAY
    ) {
        try {
            const parsedValue = typeof value === 'string'
                ? JSON.parse(value)
                : value

            return JSON.stringify(parsedValue, null, 2)
        } catch {
            return value
        }
    }

    return value
})

const isTrueValue = computed(() => formattedValue.value === trueLabel)

const hasDisplayValue = computed(() => formattedValue.value !== notAvailableLabel)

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

    <Head title="Themes" />
    <div class="dynamic-page back-office-themes-details-page">
        <div class="card shadow-sm"><div class="card-body">
            <div class="row g-3">

                <div class="col-md-12">
                    <div class="card shadow-sm border border-light-subtle shadow-sm rounded-4"><div class="card-body">
                        <h3 class="h6 fw-semibold border-bottom pb-2 mb-4">
                            Basic Information
                        </h3>

                        <div class="row g-4 small">
                            <div cols="12" class="col-md-6">
                                <div class="border rounded-3 p-3 d-flex flex-column gap-3 h-100">
                                    <div class="d-flex justify-content-between align-items-start gap-3">
                                        <span class="text-secondary">
                                            Group
                                        </span>

                                        <span class="fw-medium text-end">
                                            {{ theme?.group || notAvailableLabel }}
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-start gap-3">
                                        <span class="text-secondary">
                                            Label
                                        </span>

                                        <span class="fw-medium text-end">
                                            {{ theme?.label || notAvailableLabel }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div cols="12" class="col-md-6">
                                <div class="border rounded-3 p-3 d-flex flex-column gap-3 h-100">
                                    <div class="d-flex justify-content-between align-items-start gap-3">
                                        <span class="text-secondary">
                                            Type
                                        </span>

                                        <span class="badge text-bg-secondary fw-medium">
                                            {{ theme?.type ?? notAvailableLabel }}
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-start gap-3">
                                        <span class="text-secondary">
                                            Value
                                        </span>

                                        <span v-if="theme?.type === themeValueTypes.BOOLEAN" :variant="isTrueValue ? 'success' : 'danger'" class="badge text-bg-primary fw-medium">
                                            {{ formattedValue }}
                                        </span>

                                        <a v-else-if="theme?.type === themeValueTypes.URL && hasDisplayValue"
                                            :href="formattedValue" target="_blank" rel="noopener noreferrer"
                                            class="fw-medium text-primary text-decoration-none text-break text-end">
                                            {{ formattedValue }}
                                        </a>

                                        <img v-else-if="theme?.type === themeValueTypes.IMAGE && hasDisplayValue" :src="formattedValue" alt="Theme Image" class="img-fluid theme-image border rounded-3">

                                        <span v-else-if="theme?.type === themeValueTypes.COLOR && hasDisplayValue"
                                            class="fw-medium d-inline-flex align-items-center gap-2 text-end">
                                            <span class="theme-color-preview border rounded"
                                                :style="{ backgroundColor: formattedValue }"></span>

                                            {{ formattedValue }}
                                        </span>

                                        <pre v-else-if="
                                            theme?.type === themeValueTypes.TEXT ||
                                            theme?.type === themeValueTypes.JSON ||
                                            theme?.type === themeValueTypes.ARRAY
                                        "
                                            class="value-pre bg-body-tertiary border rounded-3 p-2 small overflow-auto m-0 text-start">{{ formattedValue }}</pre>

                                        <span v-else class="fw-medium text-break text-end">
                                            {{ formattedValue }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div></div>
                </div>

                <div class="col-md-12">

                    <div class="card shadow-sm border border-light-subtle shadow-sm rounded-4"><div class="card-body">
                        <h3 class="h6 fw-semibold border-bottom pb-2 mb-4">
                            System Information
                        </h3>

                        <div class="row g-4 small">
                            <div cols="12" class="col-md-6">
                                <div class="border rounded-3 p-3 d-flex flex-column gap-3 h-100">
                                    <div class="d-flex justify-content-between align-items-start gap-3">
                                        <span class="text-secondary">
                                            Created At
                                        </span>

                                        <span class="fw-medium text-end">
                                            {{
                                                theme?.created_at
                                                    ? formatDateTime(theme.created_at)
                                                    : notAvailableLabel
                                            }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div cols="12" class="col-md-6">
                                <div class="border rounded-3 p-3 d-flex flex-column gap-3 h-100">
                                    <div class="d-flex justify-content-between align-items-start gap-3">
                                        <span class="text-secondary">
                                            Updated At
                                        </span>

                                        <span class="fw-medium text-end">
                                            {{
                                                theme?.updated_at
                                                    ? formatDateTime(theme.updated_at)
                                                    : notAvailableLabel
                                            }}
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-start gap-3">
                                        <span class="text-secondary">
                                            Updated By
                                        </span>

                                        <span class="fw-medium text-end">
                                            {{
                                                theme?.latest_activity_log?.causer?.name ||
                                                notAvailableLabel
                                            }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div></div>
                </div>

                <div class="col-md-12">
                    <div class="card shadow-sm border border-light-subtle shadow-sm rounded-4"><div class="card-body">
                        <h3 class="h6 fw-semibold border-bottom pb-2 mb-4">
                            Activity Logs
                        </h3>

                        <RecentActivities :model-type="'theme'" :model="theme" />
                    </div></div>
                </div>

                <div class="col-md-12">
                    <div class="card shadow-sm"><div class="card-body">
                        <div class="btn-group">
                            <a v-if="canUpdateTheme(authUser, theme)" :href="route('back-office.themes.edit', { slug: theme?.slug })" class="btn btn-outline-primary">
                                <FontAwesomeIcon icon="pen" class="me-2" /> Edit
                            </a>

                        </div>
                    </div></div>
                </div>

            </div>

        </div></div>
    </div>
</template>


<style scoped>
.theme-image {
    width: 5rem;
    height: 5rem;
    object-fit: cover;
}

.theme-color-preview {
    width: 1.25rem;
    height: 1.25rem;
    display: inline-block;
}

.value-pre {
    max-width: 100%;
    white-space: pre-wrap;
    word-break: break-word;
}
</style>
