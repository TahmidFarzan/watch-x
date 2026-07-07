<script setup>
import { ref } from 'vue'
import LayoutHeaderMenuDropdownItemRecursive from './HeaderMenuDropdownItemRecursive.vue'

import { library } from '@fortawesome/fontawesome-svg-core'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { faChevronRight, faChevronDown } from '@fortawesome/free-solid-svg-icons'
library.add(faChevronRight, faChevronDown)

const { menu } = defineProps({
    menu: { type: Object, required: true }
})

const showSub = ref(false)
</script>

<template>
    <li class="dropdown-item" @mouseenter="showSub = true" @mouseleave="showSub = false">

        <a v-if="!menu.has_descendants" :href="menu.public_url" class="dropdown-link">
            {{ menu.name }}
        </a>

        <template v-else>
            <a :href="menu.public_url" class="dropdown-link d-flex justify-content-between align-items-center">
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

<style scoped>
.dropdown-item {
    position: relative;
}

.dropdown-item .dropdown-link {
    display: block;
    padding: 0.5rem 1rem;
    color: var(--cinema-text-soft);
    text-decoration: none;
    white-space: nowrap;
    transition: background 0.2s ease;
}

.dropdown-item .dropdown-link:hover {
    color: var(--cinema-text-strong);
    background: var(--cinema-accent-soft);
}

.dropdown-item .sub-dropdown {
    position: absolute;
    top: 0;
    left: 100%;
    background: var(--cinema-submenu-bg);
    border: 1px solid var(--cinema-border);
    border-radius: 8px;
    box-shadow: 0 18px 48px var(--cinema-hero-shadow);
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
