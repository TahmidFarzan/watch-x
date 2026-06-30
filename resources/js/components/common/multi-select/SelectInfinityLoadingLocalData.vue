<script setup>
import { ref, computed, onMounted, watch, nextTick } from "vue"
import Multiselect from "vue-multiselect"
import "vue-multiselect/dist/vue-multiselect.css"


const {
    selectedItem,
    fieldName,
    form,
    dataList,
    error,
    multiple,
    debounce,
    placeholder,
    selectedLabelKey,
    selectedValueKey,
    dataListLabelKey,
    dataListValueKey,
    compactDesign,
    useDarkTheme,
} = defineProps({
    selectedItem: { type: [String, Number, Object, Array], default: null },
    fieldName: { type: String, required: true },
    form: { type: Object, required: true },
    dataList: { type: [Array, Object], default: () => [] },
    error: { type: [String, Boolean], default: null },
    multiple: { type: Boolean, default: false },
    debounce: { type: Number, default: 300 },
    placeholder: { type: String, default: "Select" },
    selectedLabelKey: { type: String, default: "text" },
    selectedValueKey: { type: String, default: "value" },
    dataListLabelKey: { type: String, default: "text" },
    dataListValueKey: { type: String, default: "value" },
    compactDesign: { type: Boolean, default: false },
    useDarkTheme: { type: Boolean, default: false },
})

const options = ref([])
const loadingMore = ref(false)
const page = ref(1)
const perPage = 10
const lastPage = ref(1)
const searchQuery = ref("")
const vselectRef = ref(null)
const proxyModel = ref(multiple ? [] : null)

let searchTimeout = null

const allItems = computed(() =>
    Array.isArray(dataList)
        ? dataList.filter(Boolean)
        : Object.values(dataList ?? {}).filter(Boolean)
)

const formattedOptions = computed(() =>
    options.value.map(item => ({
        label: item?.[dataListLabelKey] ?? "",
        value: item?.[dataListValueKey] ?? null,
        raw: item,
    }))
)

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

const normalizeItem = item => {
    if (!item) return multiple ? [] : null

    if (typeof item === "object") {
        if (multiple && Array.isArray(item)) {
            return item.map(v => ({
                label: v?.[selectedLabelKey] ?? "",
                value: v?.[selectedValueKey] ?? null,
                raw: v,
            }))
        }

        return {
            label: item?.[selectedLabelKey] ?? "",
            value: item?.[selectedValueKey] ?? null,
            raw: item,
        }
    }

    const found = allItems.value.find(i => i?.[dataListValueKey] == item)

    return found
        ? {
            label: found?.[selectedLabelKey] ?? "",
            value: found?.[dataListValueKey],
            raw: found,
        }
        : multiple
            ? []
            : null
}

watch(proxyModel, val => updateForm(val), { deep: true })

const fetchPage = (pageNumber = 1, reset = false) => {
    const start = (pageNumber - 1) * perPage

    const filtered = allItems.value.filter(item => {
        const label = item?.[dataListLabelKey]

        return (
            typeof label === "string" &&
            label.toLowerCase().includes(searchQuery.value.toLowerCase())
        )
    })

    lastPage.value = Math.max(1, Math.ceil(filtered.length / perPage))

    const pageItems = filtered.slice(start, start + perPage)

    if (reset) {
        options.value = pageItems
    } else {
        options.value = [...options.value, ...pageItems]
    }
}

const onSearchDebounced = search => {
    searchQuery.value = search

    if (searchTimeout) clearTimeout(searchTimeout)

    searchTimeout = setTimeout(() => {
        page.value = 1
        fetchPage(1, true)
    }, debounce)
}

const loadMoreManual = () => {
    if (loadingMore.value || page.value >= lastPage.value) return

    const dropdown =
        vselectRef.value?.$el?.querySelector(".multiselect__content-wrapper")

    if (!dropdown) return

    const prevScrollTop = dropdown.scrollTop

    loadingMore.value = true
    page.value++
    fetchPage(page.value, false)

    nextTick(() => {
        dropdown.scrollTop = prevScrollTop
        loadingMore.value = false
    })
}

const handleScroll = e => {
    const el = e.target

    if (
        el.scrollTop + el.clientHeight >= el.scrollHeight - 20 &&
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

onMounted(() => {
    proxyModel.value = normalizeItem(selectedItem)
    updateForm(proxyModel.value)
    fetchPage(1, true)
})
</script>

<template>
    <div class="multi-select-container" :class="{
        'is-invalid': error,
        'multi-select-compact': compactDesign,
        'multi-select-dark': useDarkTheme
    }">

        <Multiselect ref="vselectRef" v-model="proxyModel" :options="formattedOptions" :multiple="multiple"
            :searchable="true" :clear-on-select="!multiple" :close-on-select="!multiple" :placeholder="placeholder"
            label="label" track-by="value" @search-change="onSearchDebounced" @open="onDropdownOpen">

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
    color: white;
}

.multi-select-dark :deep(.multiselect__tag-icon::after) {
    color: white;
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
