<template>
    <VSelect ref="vselectRef" v-model="proxyModel" :options="formattedOptions" :reduce="reduceFn" :clearable="clearable"
        :searchable="true" :loading="loading" :size="size" :placeholder="placeholder" :class="{ 'is-invalid': error }"
        :state="error ? false : null" :multiple="multiple" @search="onSearchDebounced" @open="onDropdownOpen">
        <template #spinner>
            <transition name="fade">
                <div v-if="loadingMore" class="text-center py-1">
                    <BSpinner small />
                </div>
            </transition>
        </template>

        <template #list-footer>
            <div class="text-center py-1 text-xs text-gray-400">
                Page {{ page }} / {{ lastPage }}
            </div>
        </template>
    </VSelect>
</template>

<script>
import { ref, computed, onMounted, watch, nextTick } from "vue";
import axios from "axios";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";

export default {
    name: "VSelectInfinityLoadingApi",
    components: { VSelect },
    props: {
        selectedItem: { type: [String, Number, Object, Array], default: null },
        fieldName: { type: String, required: true },
        form: { type: Object, required: true },
        apiUrl: { type: String, required: true },
        error: { type: [String, Boolean], default: null },
        size: { type: String, default: "sm" },
        clearable: { type: Boolean, default: true },
        multiple: { type: Boolean, default: false },
        debounce: { type: Number, default: 300 },
        placeholder: { type: String, default: "Select" },

        selectedLabelKey: { type: String, default: "name" },
        selectedValueKey: { type: String, default: "id" },
        apiLabelKey: { type: String, default: "name" },
        apiValueKey: { type: String, default: "id" },
    },
    setup(props) {
        const options = ref([]);
        const loading = ref(false);
        const loadingMore = ref(false);
        const page = ref(1);
        const lastPage = ref(1);
        const searchQuery = ref("");
        const vselectRef = ref(null);
        let searchTimeout = null;

        const proxyModel = ref(null);

        const formattedOptions = computed(() =>
            options.value.map((item) => ({
                label: item[props.apiLabelKey],
                value: item[props.apiValueKey],
                raw: item,
            }))
        );

        const reduceFn = (opt) => (opt ? opt.value : null);

        const normalizeItems = (raw) => {
            if (!raw) return [];
            return Array.isArray(raw) ? raw : Object.values(raw);
        };

        const updateForm = (val) => {
            if (!props.form || !props.fieldName) return;
            if (props.multiple) {
                props.form[props.fieldName] = Array.isArray(val)
                    ? val.map((v) => (v.raw ? v.raw[props.selectedValueKey] : v.value ?? v))
                    : [];
            } else {
                props.form[props.fieldName] = val
                    ? val.raw
                        ? val.raw[props.selectedValueKey]
                        : val.value ?? val
                    : null;
            }
        };

        const normalizeItem = (item) => {
            if (!item) return props.multiple ? [] : null;

            if (typeof item === "object") {
                if (props.multiple && Array.isArray(item)) {
                    return item.map((v) => ({
                        label: v[props.selectedLabelKey] ?? v[props.apiLabelKey],
                        value: v[props.selectedValueKey] ?? v[props.apiValueKey],
                        raw: v,
                    }));
                } else {
                    return {
                        label: item[props.selectedLabelKey] ?? item[props.apiLabelKey],
                        value: item[props.selectedValueKey] ?? item[props.apiValueKey],
                        raw: item,
                    };
                }
            }

            return fetchItemByValue(item);
        };

        const fetchItemByValue = async (value) => {
            let found = null;
            let p = 1;

            do {
                const res = await axios.get(props.apiUrl, { params: { search: value, page: p } });
                const items = normalizeItems(res.data.items);
                lastPage.value = res.data.last_page || 1;

                found = items.find((i) => i[props.apiValueKey] == value);
                if (found) break;
                p++;
            } while (p <= lastPage.value);

            if (found) {
                return {
                    label: found[props.selectedLabelKey] ?? found[props.apiLabelKey],
                    value: found[props.selectedValueKey] ?? found[props.apiValueKey],
                    raw: found,
                };
            } else {
                return props.multiple ? [] : null;
            }
        };

        watch(proxyModel, (val) => updateForm(val), { deep: true });

        const fetchPage = async (pageNumber = 1, reset = false) => {
            if (loading.value || loadingMore.value) return;
            if (!reset && pageNumber > lastPage.value) return;

            const dropdown = vselectRef.value?.$el.querySelector(".vs__dropdown-menu");
            const scrollTop = dropdown ? dropdown.scrollTop : 0;

            reset ? (loading.value = true) : (loadingMore.value = true);

            try {
                const res = await axios.get(props.apiUrl, { params: { search: searchQuery.value, page: pageNumber } });
                const data = normalizeItems(res.data.items);
                lastPage.value = res.data.last_page || 1;

                if (reset) options.value = data;
                else options.value.push(...data);
            } finally {
                setTimeout(() => {
                    loading.value = false;
                    loadingMore.value = false;
                    if (dropdown && !reset) dropdown.scrollTop = scrollTop;
                }, 300);
            }
        };

        const onSearchDebounced = (search) => {
            searchQuery.value = search;
            if (searchTimeout) clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                page.value = 1;
                fetchPage(1, true);
            }, props.debounce);
        };

        const loadMoreManual = () => {
            if (loadingMore.value || page.value >= lastPage.value) return;
            page.value++;
            fetchPage(page.value, false);
        };

        const handleScroll = (e) => {
            const el = e.target;
            if (el.scrollTop + el.clientHeight >= el.scrollHeight - 5) {
                loadMoreManual();
            }
        };

        const onDropdownOpen = () => {
            nextTick(() => {
                const dropdown = vselectRef.value?.$el.querySelector(".vs__dropdown-menu");
                if (!dropdown) return;
                dropdown.removeEventListener("scroll", handleScroll);
                dropdown.addEventListener("scroll", handleScroll);
            });
        };

        onMounted(async () => {
            const normalized = await normalizeItem(props.selectedItem);
            proxyModel.value = normalized;
            updateForm(proxyModel.value);

            fetchPage(1, true);
        });

        return {
            formattedOptions,
            proxyModel,
            reduceFn,
            loading,
            loadingMore,
            onSearchDebounced,
            page,
            lastPage,
            vselectRef,
            onDropdownOpen,
            placeholder: props.placeholder,
        };
    },
};
</script>

<style scoped>
:deep(.vs__dropdown-menu) {
    max-height: 250px;
    overflow-y: auto;
}

.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}

.fade-enter-to,
.fade-leave-from {
    opacity: 1;
}
</style>
