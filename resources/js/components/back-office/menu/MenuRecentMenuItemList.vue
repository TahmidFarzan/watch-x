<template>
    <div>
        <div v-if="menu?.menu_items && menu?.menu_items?.length">
            <BTable :items="menu.menu_items" :fields="tableFields" striped hover responsive bordered>
                <template #cell(sl)="{ index }">
                    {{ index + 1 }}
                </template>

                <template #cell(created_at)="{ item }">
                    {{ formatDateTime(item.created_at) }}
                </template>
                <template #cell(link)="{ item }">
                    <BButton :href="route('back-office.menus.menu-items.details', { menuSlug: menu?.slug, slug: item.slug })"
                        variant="outline-info" size="sm" class="m-1">
                        <FontAwesomeIcon icon="info" /> Details
                    </BButton>
                </template>
            </BTable>

            <div class="d-flex justify-content-center">
                <BButton
                    :href="route('back-office.menus.menu-items.index', { menuSlug: menu?.slug })"
                    variant="outline-secondary" class="d-flex justify-content-center">
                    Show all
                </BButton>
            </div>
        </div>
        <div v-else>
            <BAlert variant="warning" :show="true">Menu items is empty</BAlert>
        </div>
    </div>
</template>

<script setup>

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faInfo } from '@fortawesome/free-solid-svg-icons'

import { formatDateTime } from '@/composables/useDateTime'

FontAwesomeLibrary.add(faInfo)

const { menu } = defineProps({
    menu: { type: Object, required: true }
})

const tableFields = [
    { key: 'sl', label: 'SL' },
    { key: 'name', label: 'Name' },
    { key: 'menu_url', label: 'Menu url' },
    { key: 'created_at', label: 'Date' },
    { key: 'link', label: 'Action' },
]

</script>
