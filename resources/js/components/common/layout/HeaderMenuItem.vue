<script setup>
import { ref, computed, onBeforeUnmount } from 'vue'
import LayoutHeaderMenuDropdownItemRecursive from './HeaderMenuDropdownItemRecursive.vue'

import { library } from '@fortawesome/fontawesome-svg-core'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { faChevronDown, faChevronUp } from '@fortawesome/free-solid-svg-icons'
library.add(faChevronDown, faChevronUp,)

const { menu, dropdownPortalEl } = defineProps({
    menu: { type: Object, required: true },
    dropdownPortalEl: { type: Object, default: null }
})

const rootEl = ref(null)
const visible = ref(false)
const dropdownStyle = ref({ top: '0px', left: '0px', minWidth: '200px', pointerEvents: 'auto' })
const computedParentRect = ref(null)
const portalSelector = computed(() => {
    if (!dropdownPortalEl) return ''
    if (!dropdownPortalEl.id) dropdownPortalEl.id = `header-dropdown-portal-${Math.random().toString(36).slice(2, 8)}`
    return `#${dropdownPortalEl.id}`
})

let hideTimer = null

const calculatePosition = () => {
    if (!rootEl.value || !dropdownPortalEl) return
    const triggerRect = rootEl.value.getBoundingClientRect()
    const portalRect = dropdownPortalEl.getBoundingClientRect()
    const top = triggerRect.bottom - portalRect.top + 4
    const left = Math.max(8, triggerRect.left - portalRect.left)
    dropdownStyle.value.top = `${Math.round(top)}px`
    dropdownStyle.value.left = `${Math.round(left)}px`
    dropdownStyle.value.minWidth = `${Math.max(triggerRect.width, 180)}px`
    computedParentRect.value = {
        left: triggerRect.left,
        top: triggerRect.top,
        width: triggerRect.width,
        height: triggerRect.height,
        bottom: triggerRect.bottom,
        right: triggerRect.right
    }
}

const open = () => {
    clearTimeout(hideTimer)
    visible.value = true
    requestAnimationFrame(() => calculatePosition())
    window.addEventListener('resize', calculatePosition)
    window.addEventListener('scroll', calculatePosition, true)
}

const keepOpen = () => {
    clearTimeout(hideTimer)
    visible.value = true
}

const close = () => {
    clearTimeout(hideTimer)
    hideTimer = setTimeout(() => (visible.value = false), 120)
}

onBeforeUnmount(() => {
    window.removeEventListener('resize', calculatePosition)
    window.removeEventListener('scroll', calculatePosition, true)
    clearTimeout(hideTimer)
})
</script>

<template>
    <li ref="rootEl" class="menu-item" @mouseenter="open" @mouseleave="close">
        <a v-if="!menu.has_descendants" :href="menu.public_url" class="menu-link">
            {{ menu.name }}
        </a>

        <template v-else>
            <a :href="menu.public_url" class="menu-link">
                {{ menu.name }}
                <FontAwesomeIcon :icon="visible ? 'chevron-up' : 'chevron-down'" class="ms-1" />
            </a>

            <Teleport v-if="dropdownPortalEl" :to="portalSelector">
                <div v-show="visible" class="tele-dropdown" :style="dropdownStyle" @mouseenter="keepOpen"
                    @mouseleave="close">
                    <ul class="dropdown-list list-unstyled mb-0">
                        <template v-for="child in menu.children" :key="child.id">
                            <LayoutHeaderMenuDropdownItemRecursive :menu="child" :parentRect="computedParentRect" />
                        </template>
                    </ul>
                </div>
            </Teleport>
        </template>
    </li>
</template>

<style scoped>
.menu-item {
    position: relative;
    flex: 0 0 auto;
}

.menu-item .menu-link {
    color: var(--cinema-text-soft);
    text-decoration: none;
    padding: 0.5rem 1rem;
    display: inline-block;
    white-space: nowrap;
    border-radius: 8px;
    transition: color 0.2s, background-color 0.2s;
}

.menu-item .menu-link:hover {
    color: var(--cinema-text-strong);
    background: var(--cinema-surface-hover);
}

.tele-dropdown {
    position: absolute;
    background: var(--cinema-submenu-bg);
    color: var(--cinema-text-strong);
    border: 1px solid var(--cinema-border);
    border-radius: 8px;
    box-shadow: 0 18px 48px var(--cinema-hero-shadow);
    z-index: 4000;
    pointer-events: auto;
}

.menu-item .tele-dropdown .dropdown-list {
    padding: 0.25rem 0;
    margin: 0;
}
</style>
