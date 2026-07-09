<script setup>
import {
    ref,
    watch,
    onMounted
} from "vue"

import {
    fetchFromApi
} from "@/composables/useSystemApi"
import { smartCacheTTL, smartCacheKey } from "@/composables/useApiSmartCache"

const {
    selectedItem,
    fieldName,
    form,
    apiUrl,
    apiLabelKey,
    apiValueKey,
    defaultLabel,
    isRequired,
} = defineProps({
    selectedItem: {
        type: Array,
        default: () => []
    },

    fieldName: {
        type: String,
        required: true
    },

    form: {
        type: Object,
        required: true
    },

    apiUrl: {
        type: String,
        required: true
    },

    apiLabelKey: {
        type: String,
        default: "name"
    },

    apiValueKey: {
        type: String,
        default: "id"
    },

    defaultLabel: {
        type: String,
        default: null
    },

    isRequired: {
        type: Boolean,
        default: false
    }
})

const groupedItems = ref({})
const expandedGroups = ref([])

const selectedIds = ref(
    Array.isArray(selectedItem)
        ? [...selectedItem]
        : []
)

watch(
    () => selectedItem,
    value => {
        selectedIds.value = [
            ...(value || [])
        ]
    },
    {
        immediate: true
    }
)

function syncForm() {

    const newValue = [
        ...selectedIds.value
    ]

    const current =
        form[fieldName] || []

    if (
        JSON.stringify(current) ===
        JSON.stringify(newValue)
    ) {
        return
    }

    form[fieldName] =
        newValue

    form.clearErrors?.(
        fieldName
    )
}

async function loadData() {

    try {

        const response =
            await fetchFromApi(
                apiUrl,
                {},
                {
                    key: `${smartCacheKey.API_MULTI_SELECT}:${apiUrl}`,
                    ttl: smartCacheTTL.MULTI_SELECT,
                }
            )

        groupedItems.value =
            response?.data ||
            response ||
            {}

        expandedGroups.value =
            Object.keys(
                groupedItems.value
            )

    } catch {

        groupedItems.value =
            {}

    }

}

function toggleGroup(
    module
) {

    const exists =
        expandedGroups.value.includes(
            module
        )

    expandedGroups.value =
        exists
            ? expandedGroups.value.filter(
                item =>
                    item !== module
            )
            : [
                ...expandedGroups.value,
                module
            ]

}

function isChecked(
    value
) {

    return selectedIds.value.includes(
        value
    )

}

function toggleItem(
    item
) {

    const value =
        item[
        apiValueKey
        ]

    if (
        isChecked(value)
    ) {

        selectedIds.value =
            selectedIds.value.filter(
                id =>
                    id !== value
            )

    } else {

        selectedIds.value.push(
            value
        )

    }

    syncForm()

}

function isGroupChecked(
    module
) {

    const items =
        groupedItems.value[
        module
        ] || []

    return (
        items.length &&
        items.every(
            item =>
                selectedIds.value.includes(
                    item[
                    apiValueKey
                    ]
                )
        )
    )

}

function toggleGroupSelection(
    module
) {

    const items =
        groupedItems.value[
        module
        ] || []

    const ids =
        items.map(
            item =>
                item[
                apiValueKey
                ]
        )

    const selected =
        ids.every(
            id =>
                selectedIds.value.includes(
                    id
                )
        )

    if (
        selected
    ) {

        selectedIds.value =
            selectedIds.value.filter(
                id =>
                    !ids.includes(
                        id
                    )
            )

    } else {

        selectedIds.value = [
            ...new Set([
                ...selectedIds.value,
                ...ids
            ])
        ]

    }

    syncForm()

}

onMounted(
    loadData
)
</script>

<template>
    <div>

        <label v-if="defaultLabel" class="form-label fw-medium mb-3 text-muted">
            {{ defaultLabel }}

            <span v-if="isRequired" class="text-danger">
                *
            </span>
        </label>

        <div class="d-flex flex-column gap-3">

            <div v-for="(items, module) in groupedItems" :key="module" class="card border">

                <div class="card-header bg-light px-4 py-3 d-flex justify-content-between align-items-center">

                    <div class="d-flex align-items-center gap-3">

                        <input type="checkbox" class="form-check-input m-0" :checked="isGroupChecked(module)"
                            @click.stop @change="toggleGroupSelection(module)">

                        <span class="fw-semibold cursor-pointer" @click="toggleGroup(module)">
                            {{ module }}
                        </span>

                    </div>

                    <button type="button" class="btn btn-sm btn-link text-decoration-none" @click="toggleGroup(module)">
                        {{
                            expandedGroups.includes(module)
                                ? "▲"
                                : "▼"
                        }}
                    </button>

                </div>

                <div v-if="expandedGroups.includes(module)" class="card-body">

                    <div class="row g-3">

                        <div v-for="item in items" :key="item[apiValueKey]" class="col-12 col-md-4">

                            <label class="w-100">

                                <input type="checkbox" class="d-none" :checked="isChecked(item[apiValueKey])"
                                    @change="toggleItem(item)">

                                <div class="card cursor-pointer h-100 transition" :class="{
                                    'border-primary bg-primary-subtle':
                                        isChecked(item[apiValueKey])
                                }">

                                    <div class="card-body">

                                        <div class="fw-medium">

                                            {{
                                                item[
                                                apiLabelKey
                                                ]
                                            }}

                                        </div>

                                    </div>

                                </div>

                            </label>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</template>


<style scoped>
.cursor-pointer {
    cursor: pointer;
}

.transition {
    transition: .2s ease;
}

.card:hover {
    border-color: var(--bs-secondary);
}
</style>
