<template>
    <VSelect ref="vselectRef" v-model="proxyModel" :options="formattedOptions" :reduce="reduceFn" :clearable="clearable"
        :searchable="true" :size="size" :placeholder="placeholder" :class="{ 'is-invalid': error }"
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
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";

export default {
    name: "VSelectInfinityLoadingLocalData",
    components: { VSelect },
    props: {
        selectedItem: { type: [String, Number, Object, Array], default: null },
        fieldName: { type: String, required: true },
        form: { type: Object, required: true },
        dataList: { type: [Array, Object], default: () => [] },
        error: { type: [String, Boolean], default: null },
        size: { type: String, default: "sm" },
        clearable: { type: Boolean, default: true },
        multiple: { type: Boolean, default: false },
        debounce: { type: Number, default: 300 },
        placeholder: { type: String, default: "Select" },

        selectedLabelKey: { type: String, default: "text" },
        selectedValueKey: { type: String, default: "value" },

        dataListLabelKey: { type: String, default: "text" },
        dataListValueKey: { type: String, default: "value" },
    },
    setup(props) {
        const options = ref([]);
        const loadingMore = ref(false);
        const page = ref(1);
        const perPage = 10;
        const lastPage = ref(1);
        const searchQuery = ref("");
        const vselectRef = ref(null);
        let searchTimeout = null;

        const proxyModel = ref(null);

        const normalizeItems = (raw) => {
            if (!raw) return [];
            return Array.isArray(raw) ? raw.filter(Boolean) : Object.values(raw).filter(Boolean);
        };

        const allItems = normalizeItems(props.dataList);

        const formattedOptions = computed(() =>
            options.value.map((item) => ({
                label: item[props.dataListLabelKey] ?? "",
                value: item[props.dataListValueKey] ?? null,
                raw: item,
            }))
        );

        const reduceFn = (opt) => (opt ? opt.value : null);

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
                        label: v[props.selectedLabelKey] ?? "",
                        value: v[props.selectedValueKey] ?? null,
                        raw: v,
                    }));
                } else {
                    return {
                        label: item[props.selectedLabelKey] ?? "",
                        value: item[props.selectedValueKey] ?? null,
                        raw: item,
                    };
                }
            }

            const found = allItems.find((i) => i[props.dataListValueKey] == item);
            return found
                ? { label: found[props.selectedLabelKey] ?? "", value: found[props.selectedValueKey], raw: found }
                : props.multiple
                    ? []
                    : null;
        };

        watch(proxyModel, (val) => updateForm(val), { deep: true });

        const fetchPage = (pageNumber = 1, reset = false) => {
            const start = (pageNumber - 1) * perPage;

            const filtered = allItems.filter((item) => {
                const label = item[props.dataListLabelKey];
                return typeof label === "string" && label.toLowerCase().includes(searchQuery.value.toLowerCase());
            });

            lastPage.value = Math.max(1, Math.ceil(filtered.length / perPage));

            const pageItems = filtered.slice(start, start + perPage);

            if (reset) {
                options.value = pageItems;
            } else {
                options.value.push(...pageItems);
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

            const dropdown = vselectRef.value?.$el.querySelector(".vs__dropdown-menu");
            if (!dropdown) return;

            const prevScrollTop = dropdown.scrollTop;

            page.value++;
            fetchPage(page.value, false);

            nextTick(() => {
                dropdown.scrollTop = prevScrollTop;
            });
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

        onMounted(() => {
            proxyModel.value = normalizeItem(props.selectedItem);
            updateForm(proxyModel.value);
            fetchPage(1, true);
        });

        return {
            formattedOptions,
            proxyModel,
            reduceFn,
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
