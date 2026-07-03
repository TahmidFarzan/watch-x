<script setup>
import { computed } from 'vue'
import { router } from '@inertiajs/vue3'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import { faChevronLeft, faChevronRight } from '@fortawesome/free-solid-svg-icons'

FontAwesomeLibrary.add(faChevronLeft, faChevronRight)

const { pagination } = defineProps({
    pagination: { type: Object, required: true }
})

const links = computed(() => pagination?.links || [])
const total = computed(() => pagination?.total || 0)
const from = computed(() => pagination?.from || 0)
const to = computed(() => pagination?.to || 0)
const currentPage = computed(() => pagination?.current_page || 1)
const lastPage = computed(() => pagination?.last_page || 1)

const hasPaginationInfo = computed(() =>
    total.value > 0 && from.value > 0 && to.value > 0 && currentPage.value > 0 && lastPage.value > 0
)

const goTo = (url) => {
    if (url) {
        router.get(url, {}, {
            replace: true,
            preserveState: true,
            preserveScroll: true,
        })
    }
}

const sanitizeLabel = (label) => label.replace(/&laquo;|&raquo;/g, '').trim()
const isPrevious = (label) => label.includes('&laquo;') || label.toLowerCase().includes('previous')
const isNext = (label) => label.includes('&raquo;') || label.toLowerCase().includes('next')
const linkKey = (link, index) => `${link.url ?? 'disabled'}-${link.label ?? index}`
</script>

<template>
    <nav v-if="links.length > 3" aria-label="Page navigation">
        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
            <div v-if="hasPaginationInfo">
                Showing <strong>{{ from }}</strong> to <strong>{{ to }}</strong> of <strong>{{ total }}</strong> entries
            </div>
            <div v-if="hasPaginationInfo">
                Page <strong>{{ currentPage }}</strong> of <strong>{{ lastPage }}</strong>
            </div>

            <div class="table-responsive">
                <ul class="pagination mb-0">
                    <li v-for="(link, index) in links" :key="linkKey(link, index)" class="page-item"
                        :class="{ active: link.active, disabled: !link.url }">

                        <a v-if="link.url" href="#" class="page-link" @click.prevent="goTo(link.url)">
                            <span v-if="isPrevious(link.label)">
                                <FontAwesomeIcon icon="chevron-left" />
                            </span>
                            <span v-else-if="isNext(link.label)">
                                <FontAwesomeIcon icon="chevron-right" />
                            </span>
                            <span v-else v-html="sanitizeLabel(link.label)" />
                        </a>

                        <span v-else class="page-link">
                            <span v-if="isPrevious(link.label)">
                                <FontAwesomeIcon icon="chevron-left" />
                            </span>
                            <span v-else-if="isNext(link.label)">
                                <FontAwesomeIcon icon="chevron-right" />
                            </span>
                            <span v-else v-html="sanitizeLabel(link.label)" />
                        </span>
                    </li>
                </ul>
            </div>

        </div>
    </nav>
</template>

<style scoped>
.pagination {
    --bs-pagination-color: var(--cinema-text-soft);
    --bs-pagination-bg: var(--cinema-pagination-bg);
    --bs-pagination-border-color: var(--cinema-pagination-border);
    --bs-pagination-hover-color: var(--cinema-text-strong);
    --bs-pagination-hover-bg: var(--cinema-surface-hover);
    --bs-pagination-hover-border-color: var(--cinema-border-strong);
    --bs-pagination-focus-color: var(--cinema-text-strong);
    --bs-pagination-focus-bg: var(--cinema-surface-hover);
    --bs-pagination-focus-box-shadow: var(--cinema-shadow-focus);
    --bs-pagination-active-bg: var(--cinema-pagination-active-bg);
    --bs-pagination-active-border-color: var(--cinema-pagination-active-bg);
    --bs-pagination-disabled-color: var(--cinema-text-muted);
    --bs-pagination-disabled-bg: var(--cinema-surface-faint);
    --bs-pagination-disabled-border-color: var(--cinema-border-soft);
}

nav {
    color: var(--cinema-text-muted);
    min-height: 48px;
}

nav > .d-flex {
    min-height: 42px;
}

.pagination .page-item.disabled .page-link {
    pointer-events: none;
    opacity: 0.6;
}
</style>
