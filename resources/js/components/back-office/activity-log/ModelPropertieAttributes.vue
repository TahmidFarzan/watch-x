<template>
    <BListGroup flush>
        <template v-for="(value, key) in property" :key="key">
            <BListGroupItem>
                <strong>{{ titleFormat(key) }}</strong>:

                <template v-if="isObject(value)">
                    <BListGroup flush class="ms-3">
                        <ModelPropertieAttributes :property="value" />
                    </BListGroup>
                </template>

                <template v-else-if="Array.isArray(value)">
                    <ul class="ms-3 mb-0">
                        <li v-for="(item, index) in value" :key="index">
                            <template v-if="isObject(item)">
                                <ModelPropertieAttributes :property="item" />
                            </template>
                            <template v-else>
                                {{ formatValue(key, item) }}
                            </template>
                        </li>
                    </ul>
                </template>

                <template v-else-if="isBase64Image(value)">
                    <div class="my-2">
                        <img :src="value" alt="Base64 Image"
                            style="max-width:150px;border:1px solid #ccc;border-radius:8px;" />
                    </div>
                </template>

                <template v-else>
                    <span v-if="key === 'content'" v-html="value" />
                    <span v-else>{{ formatValue(key, value) }}</span>
                </template>
            </BListGroupItem>
        </template>
    </BListGroup>
</template>

<script setup>
import ModelPropertieAttributes from '@/components/back-office/activity-log/ModelPropertieAttributes.vue'

import { ref } from 'vue'
import { BListGroup, BListGroupItem } from 'bootstrap-vue-next'

import { titleFormat } from '@/Composables/useUtil'
import { formatDateTime } from '@/Composables/useDateTime'
import { fetchUserById } from '@/Composables/useSystemApi'

defineProps({
    property: {
        type: [Object, Array],
        required: true,
    },
})

const tUser = ref({})

function isObject(val) {
    return typeof val === 'object' && val !== null && !Array.isArray(val)
}

function isBase64Image(val) {
    return typeof val === 'string' && val.startsWith('data:image')
}

function formatValue(key, value) {
    if (['created_at', 'updated_at', 'deleted_at', 'email_verified_at'].includes(key) && value) {
        return formatDateTime(value)
    }

    if ((key === 'user_id' || key === 'created_by_id') && Number.isInteger(Number(value))) {
        if (!(value in tUser.value)) {
            tUser.value[value] = null
            fetchUserById(value)
                .then((rUser) => (tUser.value[value] = rUser || null))
                .catch(() => (tUser.value[value] = null))
            return 'Loading...'
        }
        return tUser.value[value]?.name || 'Unknown'
    }

    return value
}
</script>

