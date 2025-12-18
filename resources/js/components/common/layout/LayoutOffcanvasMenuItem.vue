<template>
    <li class="offcanvas-menu-item">
        <!-- Simple menu (no children) -->
        <div v-if="!menu.has_descendants" class="menu-split border-bottom">
            <BLink :href="menu.menu_url" class="menu-link flex-grow-1 text-decoration-none d-block py-2 px-3">
                {{ menu.name }}
            </BLink>
        </div>

        <!-- Nested menu (with children) -->
        <div v-else class="menu-split border-bottom d-flex align-items-center">
            <!-- Left: link to URL -->
            <BLink :href="menu.menu_url" class="menu-link flex-grow-1 text-decoration-none py-2 px-3">
                {{ menu.name }}
            </BLink>

            <!-- Right: toggle submenu -->
            <button class="submenu-toggle btn btn-link rounded-0 p-2" @click.stop="toggle">
                <FontAwesomeIcon :icon="open ? 'chevron-down' : 'chevron-right'" />
            </button>
        </div>

        <!-- Submenu -->
        <transition name="slide">
            <ul v-show="open" class="offcanvas-submenu list-unstyled ps-3">
                <template v-for="child in menu.children" :key="child.id">
                    <LayoutOffcanvasMenuItem :menu="child" />
                </template>
            </ul>
        </transition>
    </li>
</template>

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

<style scoped>
.offcanvas-menu-item .menu-split {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.offcanvas-menu-item .menu-split .menu-link {
    color: #212529;
    font-weight: 500;
    transition: background 0.2s, color 0.2s;
}

.offcanvas-menu-item .menu-split .menu-link:hover {
    background: rgba(0, 0, 0, 0.05);
    color: #0d6efd;
}

.offcanvas-menu-item .menu-split .submenu-toggle {
    border: none;
    background: none;
    cursor: pointer;
    color: #212529;
    transition: color 0.2s, background 0.2s;
}

.offcanvas-menu-item .menu-split .submenu-toggle:hover {
    color: #0d6efd;
    background: rgba(0, 0, 0, 0.05);
    border-radius: 4px;
}

.offcanvas-menu-item .slide .offcanvas-submenu {
    margin: 0;
    padding-left: 0.5rem;
    border-left: 2px solid rgba(0, 0, 0, 0.1);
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
