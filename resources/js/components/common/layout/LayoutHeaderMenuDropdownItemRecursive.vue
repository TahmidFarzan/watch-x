<template>
    <li class="dropdown-item" @mouseenter="showSub = true" @mouseleave="showSub = false">
        <!-- If no sub menu -->
        <a v-if="!menu.has_descendants" :href="menu.menu_url" class="dropdown-link">
            {{ menu.name }}
        </a>

        <!-- If has sub menu -->
        <template v-else>
            <a :href="menu.menu_url" class="dropdown-link d-flex justify-content-between align-items-center">
                {{ menu.name }}
                <FontAwesomeIcon :icon="showSub ? 'chevron-down' : 'chevron-right'" class="ms-1 transition-icon" />
            </a>

            <div v-if="showSub" class="sub-dropdown">
                <ul class="dropdown-list list-unstyled mb-0">
                    <template v-for="child in menu.children" :key="child.id">
                        <LayoutHeaderMenuDropdownItemRecursive :menu="child" />
                    </template>
                </ul>
            </div>
        </template>
    </li>
</template>

<script setup>
import { ref } from 'vue'
import LayoutHeaderMenuDropdownItemRecursive from './LayoutHeaderMenuDropdownItemRecursive.vue'

import { library } from '@fortawesome/fontawesome-svg-core'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { faChevronRight, faChevronDown } from '@fortawesome/free-solid-svg-icons'
library.add(faChevronRight, faChevronDown)

const { menu } = defineProps({
    menu: { type: Object, required: true }
})

const showSub = ref(false)
</script>

<style scoped>
.dropdown-item {
    position: relative;
}

.dropdown-item .dropdown-link {
    display: block;
    padding: 0.5rem 1rem;
    color: #fff;
    text-decoration: none;
    white-space: nowrap;
    transition: background 0.2s ease;
}

.dropdown-item .dropdown-link:hover {
    background: #495057;
}

.dropdown-item .sub-dropdown {
    position: absolute;
    top: 0;
    left: 100%;
    background: #343a40;
    border-radius: 4px;
    box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .2);
    z-index: 4100;
}

.dropdown-item .sub-dropdown .dropdown-list {
    padding: 0.25rem 0;
    margin: 0;
}

.transition-icon {
    transition: transform 0.2s ease;
}
</style>
