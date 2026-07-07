<script setup>
import { ref } from 'vue'
import { library } from '@fortawesome/fontawesome-svg-core'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { faChevronDown, faChevronRight } from '@fortawesome/free-solid-svg-icons'

library.add(faChevronDown, faChevronRight)

const { menu } = defineProps({
    menu: { type: Object, required: true },
})

const open = ref(false)
const toggle = () => (open.value = !open.value)
</script>

<template>
    <li class="offcanvas-menu-item">

        <div v-if="!menu.has_descendants" class="menu-split border-bottom">
            <a :href="menu.public_url" class="menu-link flex-grow-1 text-decoration-none d-block py-2 px-3">
                {{ menu.name }}
            </a>
        </div>


        <div v-else class="menu-split border-bottom d-flex align-items-center">

            <a :href="menu.public_url" class="menu-link flex-grow-1 text-decoration-none py-2 px-3">
                {{ menu.name }}
            </a>


            <button class="submenu-toggle btn btn-link rounded-0 p-2" @click.stop="toggle">
                <FontAwesomeIcon :icon="open ? 'chevron-down' : 'chevron-right'" />
            </button>
        </div>


        <transition name="slide">
            <ul v-show="open" class="offcanvas-submenu list-unstyled ps-3">
                <template v-for="child in menu.children" :key="child.id">
                    <OffcanvasMenuItem :menu="child" />
                </template>
            </ul>
        </transition>
    </li>
</template>

<style scoped>
.offcanvas-menu-item .menu-split {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.offcanvas-menu-item .menu-split .menu-link {
    color: var(--cinema-text-soft);
    font-weight: 500;
    transition: background 0.2s, color 0.2s;
}

.offcanvas-menu-item .menu-split .menu-link:hover {
    background: var(--cinema-surface-hover);
    color: var(--cinema-text-strong);
}

.offcanvas-menu-item .menu-split .submenu-toggle {
    border: none;
    background: none;
    cursor: pointer;
    color: var(--cinema-text-soft);
    transition: color 0.2s, background 0.2s;
}

.offcanvas-menu-item .menu-split .submenu-toggle:hover {
    color: var(--cinema-text-strong);
    background: var(--cinema-surface-hover);
    border-radius: 4px;
}

.offcanvas-menu-item .slide .offcanvas-submenu {
    margin: 0;
    padding-left: 0.5rem;
    border-left: 2px solid var(--cinema-border);
}

.offcanvas-menu-item .slide .offcanvas-submenu .menu-link,
.offcanvas-menu-item .slide .offcanvas-submenu .menu-split .submenu-toggle {
    font-size: 0.9rem;
    font-weight: 400;
}

.slide-enter-active,
.slide-leave-active {
    transition: all 0.3s ease;
}

.slide-enter-from,
.slide-leave-to {
    max-height: 0;
    opacity: 0;
    overflow: hidden;
}

.slide-enter-to,
.slide-leave-from {
    max-height: 500px;
    opacity: 1;
}
</style>
