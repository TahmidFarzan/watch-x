<template>
    <div>
        <div v-if="menu?.menu_items && menu?.menu_items?.length">
            <div class="table-responsive">
                        <table class="table align-middle mb-0 table-bordered table-hover table-sm table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">SL</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Menu url</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in menu.menu_items || []" :key="item?.id || item?.slug || index">
                                    <td>{{ index + 1 }}</td>
                                    <td>{{ item?.name }}</td>
                                    <td>{{ item?.menu_url }}</td>
                                    <td>{{ formatDateTime(item.created_at) }}</td>
                                    <td>
                                        <a :href="route('back-office.menus.menu-items.details', { menuSlug: menu?.slug, slug: item.slug })" class="btn btn-info btn-sm">
                                            <FontAwesomeIcon icon="info" /> Details
                                        </a>
                                    </td>
                                </tr>
                                <tr v-if="!(menu.menu_items || []).length">
                                    <td colspan="5" class="text-center text-muted py-4">No records found.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

            <div class="d-flex justify-content-center">
                <a :href="route('back-office.menus.menu-items.index', { menuSlug: menu?.slug })" class="btn btn-outline-secondary d-flex justify-content-center">
                    Show all
                </a>
            </div>
        </div>
        <div v-else>
            <div class="alert alert-warning" role="alert">Menu items is empty</div>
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

</script>
