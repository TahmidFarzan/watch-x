<script setup>
import { ref, computed, onMounted, nextTick, watch } from "vue"
import axios from "axios"
import Multiselect from "vue-multiselect"
import "vue-multiselect/dist/vue-multiselect.css"
import { smartCacheTTL, useSmartCache,smartCacheKey } from "@/composables/useSmartCache"

const {
    selectedItem,
    fieldName,
    form,
    apiUrl,
    error,
    multiple,
    debounce,
    placeholder,
    selectedLabelKey,
    selectedValueKey,
    apiLabelKey,
    apiValueKey,
    compactDesign,
    useDarkTheme,
    defaultLabel,
} = defineProps({
    selectedItem: { type: [String, Number, Object, Array], default: null },
    fieldName: { type: String, required: true },
    form: { type: Object, required: true },
    apiUrl: { type: String, required: true },
    error: { type: [String, Boolean], default: null },
    multiple: { type: Boolean, default: false },
    debounce: { type: Number, default: 300 },
    placeholder: { type: String, default: "Select" },
    selectedLabelKey: { type: String, default: "name" },
    selectedValueKey: { type: String, default: "id" },
    apiLabelKey: { type: String, default: "name" },
    apiValueKey: { type: String, default: "id" },
    compactDesign: { type: Boolean, default: false },
    useDarkTheme: { type: Boolean, default: false },
    defaultLabel: { type: String, default: "Select item" },
})

const options = ref([])
const loading = ref(false)
const loadingMore = ref(false)
const page = ref(1)
const lastPage = ref(1)
const searchQuery = ref("")
const vselectRef = ref(null)
const proxyModel = ref(multiple ? [] : null)

let searchTimeout = null

const { rememberProps } = useSmartCache()

const getLabel = item => item?.[apiLabelKey] ?? defaultLabel
const getValue = item => item?.[apiValueKey] ?? null

const formattedOptions = computed(() =>
    options.value.map(item => ({
        label: getLabel(item),
        value: getValue(item),
        raw: item,
    }))
)

const normalizeItems = raw =>
    !raw ? [] : Array.isArray(raw) ? raw : Object.values(raw)

const fetchCachedPage = (params = {}) => {
    const normalizedParams = Object.keys(params).sort().reduce((sorted, key) => {
        sorted[key] = params[key]
        return sorted
    }, {})

    return rememberProps(
        {
            apiUrl,
            params: normalizedParams,
        },
        async () => {
            const res = await axios.get(apiUrl, {
                params,
            })

            return res.data || {}
        },
        {
            key: `${smartCacheKey.API_MULTI_SELECT}:${apiUrl}`,
            ttl: smartCacheTTL.MULTI_SELECT,
        }
    )
}

const updateForm = val => {
    if (!form || !fieldName) return

    if (multiple) {
        form[fieldName] = Array.isArray(val)
            ? val.map(v => v?.raw?.[selectedValueKey] ?? v?.value ?? v)
            : []
    } else {
        form[fieldName] = val
            ? val?.raw?.[selectedValueKey] ?? val?.value ?? val
            : null
    }
}

const normalizeItem = async item => {
    if (!item) return multiple ? [] : null

    if (typeof item === "object") {
        if (multiple && Array.isArray(item)) {
            return item.map(v => ({
                label: v?.[selectedLabelKey] ?? v?.[apiLabelKey] ?? defaultLabel,
                value: v?.[selectedValueKey] ?? v?.[apiValueKey] ?? null,
                raw: v,
            }))
        }

        return {
            label: item?.[selectedLabelKey] ?? item?.[apiLabelKey] ?? defaultLabel,
            value: item?.[selectedValueKey] ?? item?.[apiValueKey] ?? null,
            raw: item,
        }
    }

    return await fetchItemByValue(item)
}

const fetchItemByValue = async value => {
    let found = null
    let p = 1
    let totalPages = 1

    do {
        const data = await fetchCachedPage({ search: value, page: p })

        const items = normalizeItems(data?.items)

        totalPages = data?.last_page || 1
        found = items.find(i => i?.[apiValueKey] == value)

        if (found) break

        p++
    } while (p <= totalPages)

    if (!found) return multiple ? [] : null

    return {
        label: found?.[selectedLabelKey] ?? found?.[apiLabelKey] ?? defaultLabel,
        value: found?.[selectedValueKey] ?? found?.[apiValueKey] ?? null,
        raw: found,
    }
}

const fetchPage = async (pageNumber = 1, reset = false) => {
    if (loading.value || loadingMore.value) return
    if (!reset && pageNumber > lastPage.value) return

    const dropdown =
        vselectRef.value?.$el?.querySelector(".multiselect__content-wrapper")

    const scrollTop = dropdown ? dropdown.scrollTop : 0

    reset ? loading.value = true : loadingMore.value = true

    try {
        const response = await fetchCachedPage({
            search: searchQuery.value,
            page: pageNumber,
        })

        const data = normalizeItems(response?.items)

        lastPage.value = response?.last_page || 1

        options.value = reset ? data : [...options.value, ...data]
    } finally {
        loading.value = false
        loadingMore.value = false

        nextTick(() => {
            if (dropdown && !reset) {
                dropdown.scrollTop = scrollTop
            }
        })
    }
}

const resetAndFetch = async () => {
    options.value = []
    proxyModel.value = multiple ? [] : null
    searchQuery.value = ""
    page.value = 1
    lastPage.value = 1

    updateForm(proxyModel.value)

    await fetchPage(1, true)
}

watch(proxyModel, val => {
    updateForm(val)
}, { deep: true })

watch(
    () => apiUrl,
    async () => {
        await resetAndFetch()
    }
)

watch(
    () => selectedItem,
    async newValue => {
        const normalized = await normalizeItem(newValue)

        proxyModel.value = normalized

        updateForm(proxyModel.value)
    },
    { deep: true }
)

const onSearchDebounced = search => {
    searchQuery.value = search

    if (searchTimeout) clearTimeout(searchTimeout)

    searchTimeout = setTimeout(() => {
        page.value = 1
        lastPage.value = 1
        fetchPage(1, true)
    }, debounce)
}

const loadMoreManual = async () => {
    if (loading.value || loadingMore.value) return
    if (page.value >= lastPage.value) return

    const nextPage = page.value + 1

    await fetchPage(nextPage, false)

    page.value = nextPage
}

const handleScroll = e => {
    const el = e.target

    if (
        el.scrollTop + el.clientHeight >= el.scrollHeight - 20 &&
        !loading.value &&
        !loadingMore.value &&
        page.value < lastPage.value
    ) {
        loadMoreManual()
    }
}


const onDropdownOpen = () => {
    nextTick(() => {
        const dropdown =
            vselectRef.value?.$el?.querySelector(".multiselect__content-wrapper")

        if (!dropdown) return

        dropdown.removeEventListener("scroll", handleScroll)
        dropdown.addEventListener("scroll", handleScroll)
    })
}

onMounted(async () => {
    const normalized = await normalizeItem(selectedItem)

    proxyModel.value = normalized

    updateForm(proxyModel.value)

    await fetchPage(1, true)
})
</script>

<template>
    <div class="multi-select-container" :class="{
        'is-invalid': error,
        'multi-select-compact': compactDesign,
        'multi-select-dark': useDarkTheme
    }">
        <Multiselect ref="vselectRef" v-model="proxyModel" :options="formattedOptions" :multiple="multiple"
            :loading="loading" :searchable="true" :clear-on-select="!multiple" :close-on-select="!multiple"
            :placeholder="placeholder" label="label" track-by="value" @search-change="onSearchDebounced"
            @open="onDropdownOpen">

            <template #option="{ option }">
                <span>
                    {{ option?.label ?? defaultLabel }}
                </span>
            </template>

            <template #singleLabel="{ option }">
                <span>
                    {{ option?.label ?? defaultLabel }}
                </span>
            </template>

            <template #tag="{ option, remove }">

                <span class="multiselect__tag">

                    <span>
                        {{ option?.label ?? defaultLabel }}
                    </span>

                    <i class="multiselect__tag-icon" @click="remove(option)" />

                </span>

            </template>

            <template #afterList>

                <div v-if="loadingMore" class="text-center py-2 small text-secondary">
                    Loading
                </div>

                <div v-else class="text-center py-1 small text-secondary">
                    Page {{ page }} / {{ lastPage }}
                </div>

            </template>

        </Multiselect>

    </div>
</template>

<style scoped>
.multi-select-container.is-invalid {
    border: 1px solid var(--bs-danger);
    border-radius: .375rem;
}

.multi-select-compact :deep(.multiselect) {
    min-height: 32px;
    font-size: .875rem;
}

.multi-select-compact :deep(.multiselect__select) {
    height: 32px;
}

.multi-select-compact :deep(.multiselect__tags) {
    min-height: 32px;
    padding: .25rem 2rem .25rem .5rem;
}

.multi-select-compact :deep(.multiselect__single) {
    margin-bottom: 0;
}

.multi-select-compact :deep(.multiselect__input) {
    margin-bottom: 0;
}

.multi-select-compact :deep(.multiselect__placeholder) {
    margin-bottom: 0;
}

.multi-select-compact :deep(.multiselect__option) {
    min-height: 32px;
    padding: .5rem .75rem;
}

.multi-select-compact :deep(.multiselect__tag) {
    margin-bottom: .125rem;
}

.multi-select-dark :deep(.multiselect) {
    color: var(--bs-light);
}

.multi-select-dark :deep(.multiselect__tags) {
    background: var(--bs-dark);
    border-color: var(--bs-border-color);
    color: var(--bs-light);
}

.multi-select-dark :deep(.multiselect__single) {
    background: transparent;
    color: var(--bs-light);
}

.multi-select-dark :deep(.multiselect__input) {
    background: transparent;
    color: var(--bs-light);
}

.multi-select-dark :deep(.multiselect__placeholder) {
    color: var(--bs-secondary-color);
}

.multi-select-dark :deep(.multiselect__content-wrapper) {
    background: var(--bs-dark);
    border-color: var(--bs-border-color);
}

.multi-select-dark :deep(.multiselect__option) {
    background: var(--bs-dark);
    color: var(--bs-light);
}

.multi-select-dark :deep(.multiselect__option--highlight) {
    background: var(--bs-primary);
    color: white;
}

.multi-select-dark :deep(.multiselect__option--selected) {
    background: var(--bs-secondary);
    color: white;
}

.multi-select-dark :deep(.multiselect__tag) {
    background: var(--bs-secondary);
}

.multi-select-dark :deep(.multiselect__spinner) {
    background: var(--bs-dark);
}

:deep(.multiselect__option::after),
:deep(.multiselect__option--highlight::after),
:deep(.multiselect__option--selected::after) {
    display: none !important;
}
</style>
