
<script setup>
import { ref, watch, onMounted } from "vue"
import Multiselect from "vue-multiselect"
import "vue-multiselect/dist/vue-multiselect.css"

const props = defineProps({
    selectedItem: {
        type: [String, Number, Object, Array],
        default: null,
    },

    fieldName: {
        type: String,
        required: true,
    },

    form: {
        type: Object,
        required: true,
    },

    error: {
        type: [String, Boolean],
        default: null,
    },

    placeholder: {
        type: String,
        default: "Select",
    },
})

const {
    selectedItem,
    fieldName,
    form,
} = props

const proxyModel = ref([])
const options = ref([])

function normalizeInput(input) {

    if (!input) {
        return []
    }

    if (Array.isArray(input)) {
        return input
    }

    if (typeof input === "string") {
        return input
            .split(",")
            .map(item => item.trim().toLowerCase())
            .filter(Boolean)
    }

    return []
}

function updateForm() {
    form[fieldName] = proxyModel.value
}

function addTag(tag) {

    const value = tag
        .trim()
        .toLowerCase()

    if (!proxyModel.value.includes(value)) {
        proxyModel.value.push(value)
    }

    if (!options.value.includes(value)) {
        options.value.push(value)
    }
}

onMounted(() => {

    proxyModel.value = normalizeInput(selectedItem)

    options.value = [...proxyModel.value]

    updateForm()

})

watch(
    proxyModel,
    () => {
        updateForm()
    },
    {
        deep: true,
    }
)
</script>

<template>
    <div class="multi-select-container" :class="{
        'is-invalid': error
    }">

        <Multiselect v-model="proxyModel" :options="options" :multiple="true" :taggable="true" :close-on-select="false"
            :searchable="true" :placeholder="placeholder" @tag="addTag" />

    </div>
</template>

<style scoped>
.multi-select-container.is-invalid {
    border: 1px solid var(--bs-danger);
    border-radius: .375rem;
}

:deep(.multiselect__tags) {
    border-color: var(--bs-border-color);
    min-height: 38px;
}

:deep(.multiselect__tag) {
    background: var(--bs-primary);
    margin-bottom: .25rem;
}

:deep(.multiselect__tag-icon::after) {
    color: white;
}

:deep(.multiselect__content-wrapper) {
    border-color: var(--bs-border-color);
}

:deep(.multiselect__option--highlight) {
    background: var(--bs-primary);
}

:deep(.multiselect__option--selected) {
    background: var(--bs-secondary);
}
</style>
