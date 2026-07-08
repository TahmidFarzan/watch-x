import { toRaw, unref } from 'vue'

const memoryCache = new Map()
const pendingRequests = new Map()

const normalizeAppName = (value) => {
    return String(value ?? 'app')
        .toLowerCase()
        .trim()
        .replace(/[\s_]+/g, '-')
        .replace(/[^a-z0-9-]+/g, '-')
        .replace(/-+/g, '-')
        .replace(/^-|-$/g, '') || 'app'
}

export const smartCacheVersion = 'v2'
export const smartCachePrefix = `${normalizeAppName(import.meta.env.VITE_APP_NAME)}-front-end-${smartCacheVersion}`

export const smartCacheTTL = Object.freeze({
    DEFAULT: 90,
    SYSTEM_SHORT: 90,
    SYSTEM_MEDIUM: 300,
    SYSTEM_LONG: 3600,

    LAYOUT_MENU: 3600,
    LAYOUT_TOPBAR: 3600,
    LAYOUT_CANVAS_MENU: 3600,
    LAYOUT_FOOTER_MENU: 3600,

    GOOGLE_ADSENCE: 3600,

    SEARCH_FAST_CHANGING: 90,
    SEARCH_STATIC: 3600,

    MULTI_SELECT: 90,
    TINYMCE: 90,
})

export const smartCacheKey = Object.freeze({
    DEFAULT: "api:get",

    API_MULTI_SELECT: "api:multiselect",
    SYSTEM_USER: "api:system-user",
    API_CURSOR_PAGINATION: "api:cursor-pagination",
    API_LAYOUT_GOOGLE_ADSENCE: "api:layout:google-adsence",
    API_LAYOUT_THEME: "api:layout:theme",
    API_LAYOUT_TOPBAR_MENU: "api:layout:topbar-menu",
    API_LAYOUT_HEADER_MENU: "api:layout:header-menu",
    API_LAYOUT_FOOTER_MENU: "api:layout:footer-menu",

    API_LAYOUT_CANVAS_MENU: "api:site-canvas-menu",

    USER_PERMISSION: "user-permission",

    API_HOME_PAGE_ALL_UPLOAD: "api:home-page:all-uploads",
    HOME_PAGE_ALL_UPLOAD_STATE: "home-page:all-uploads:state",
    HOME_PAGE_ALL_UPLOAD_SEGMENT_INITIAL: "home-page:all-uploads:segment:initial",

    LATEST_PAGE_PROP: "latest-page:prop",
    SEARCH_PAGE_PROP: "search-page:prop",
    UPLOAD_CATEGORY_PAGE_PROP: "upload-category-page:prop",
    UPLOAD_TAG_PAGE_PROP: "upload-tag-page:prop"
})

const cacheEnabled = import.meta.env.VITE_APP_CACHE_ENABLED !== 'false'

const hasWindow = () => typeof window !== 'undefined'

const canUseLocalStorage = () => {
    if (!hasWindow()) return false

    try {
        const testKey = `${smartCachePrefix}:storage_test`
        window.localStorage.setItem(testKey, '1')
        window.localStorage.removeItem(testKey)
        return true
    } catch {
        return false
    }
}

const storageAvailable = canUseLocalStorage()

const safeParse = (value) => {
    if (!value) return null

    try {
        return JSON.parse(value)
    } catch {
        return null
    }
}

const safeStringify = (value) => {
    try {
        return JSON.stringify(value)
    } catch {
        return null
    }
}

const getDefaultTtl = () => {
    const envTimeout = Number(import.meta.env.VITE_APP_CACHE_TIMEOUT)

    if (Number.isFinite(envTimeout) && envTimeout > 0) {
        return envTimeout > 1000
            ? Math.max(1, Math.floor(envTimeout / 1000))
            : Math.max(1, Math.floor(envTimeout))
    }

    return smartCacheTTL.DEFAULT
}

const resolveTtl = (ttl) => {
    const seconds = Number(ttl ?? getDefaultTtl())
    return Number.isFinite(seconds) && seconds > 0 ? seconds : getDefaultTtl()
}

const normalizeNamespace = (namespace = smartCachePrefix) => {
    return String(namespace || smartCachePrefix).replace(/:+$/g, '')
}

const resolveReactiveValue = (value) => {
    const unwrapped = typeof value === 'function' ? value() : unref(value)
    const rawValue = toRaw(unwrapped)

    if (Array.isArray(rawValue)) {
        return rawValue.map(resolveReactiveValue)
    }

    if (rawValue && typeof rawValue === 'object') {
        return Object.keys(rawValue).sort().reduce((sorted, key) => {
            const childValue = rawValue[key]

            if (typeof childValue !== 'function') {
                sorted[key] = resolveReactiveValue(childValue)
            }

            return sorted
        }, {})
    }

    return rawValue
}

const normalizeKey = (key) => {
    if (typeof key === 'string') return key

    const serialized = safeStringify(resolveReactiveValue(key))
    return serialized || String(key)
}

const makeKey = (key, namespace = smartCachePrefix) => {
    const cacheNamespace = normalizeNamespace(namespace)
    const rawKey = normalizeKey(key).replace(/^:+/g, '')

    return `${cacheNamespace}:${rawKey}`
}

const makePropsKey = (key, props, namespace = smartCachePrefix) => {
    const propsSnapshot = resolveReactiveValue(props)
    const serializedProps = safeStringify(propsSnapshot) || ''

    return makeKey(`${normalizeKey(key)}:${serializedProps}`, namespace)
}

const isValidEntry = (entry) => {
    return Boolean(
        entry &&
        Object.prototype.hasOwnProperty.call(entry, 'value') &&
        entry.version === smartCacheVersion &&
        Number.isFinite(entry.expiresAt) &&
        Number.isFinite(entry.createdAt)
    )
}

const isExpired = (entry) => {
    return !isValidEntry(entry) || Date.now() > entry.expiresAt
}

const readFromStorage = (storageKey) => {
    if (!storageAvailable) return null

    const stored = window.localStorage.getItem(storageKey)
    const parsed = safeParse(stored)

    if (!parsed && stored) {
        window.localStorage.removeItem(storageKey)
    }

    return parsed
}

const writeToStorage = (storageKey, entry) => {
    if (!storageAvailable) return

    const serialized = safeStringify(entry)
    if (!serialized) return

    try {
        window.localStorage.setItem(storageKey, serialized)
    } catch {
        window.localStorage.removeItem(storageKey)
    }
}

const removeFromStorage = (storageKey) => {
    if (!storageAvailable) return

    window.localStorage.removeItem(storageKey)
}

const buildEntry = (value, ttlSeconds) => {
    const now = Date.now()

    return {
        value,
        expiresAt: now + (ttlSeconds * 1000),
        createdAt: now,
        version: smartCacheVersion,
    }
}

const normalizeOptions = (options = {}) => {
    return {
        namespace: options.namespace || smartCachePrefix,
        ttl: resolveTtl(options.ttl),
        force: Boolean(options.force),
        persist: options.persist !== false,
    }
}

export function useSmartCache(defaultOptions = {}) {
    const getStorageKey = (key, options = {}) => {
        const mergedOptions = {
            ...defaultOptions,
            ...options,
        }

        return makeKey(key, mergedOptions.namespace)
    }

    const remove = (key, options = {}) => {
        const storageKey = getStorageKey(key, options)

        memoryCache.delete(storageKey)
        pendingRequests.delete(storageKey)
        removeFromStorage(storageKey)
    }

    const get = (key, options = {}) => {
        if (!cacheEnabled) return null

        const storageKey = getStorageKey(key, options)
        const memoryEntry = memoryCache.get(storageKey)

        if (memoryEntry) {
            if (!isExpired(memoryEntry)) return memoryEntry.value

            remove(key, options)
            return null
        }

        const resolvedOptions = normalizeOptions({
            ...defaultOptions,
            ...options,
        })
        const storedEntry = resolvedOptions.persist ? readFromStorage(storageKey) : null

        if (!storedEntry) return null

        if (isExpired(storedEntry)) {
            remove(key, options)
            return null
        }

        memoryCache.set(storageKey, storedEntry)

        return storedEntry.value
    }

    const set = (key, value, options = {}) => {
        if (!cacheEnabled) return value

        const resolvedOptions = normalizeOptions({
            ...defaultOptions,
            ...options,
        })
        const storageKey = getStorageKey(key, resolvedOptions)
        const entry = buildEntry(value, resolvedOptions.ttl)

        memoryCache.set(storageKey, entry)

        if (resolvedOptions.persist) {
            writeToStorage(storageKey, entry)
        }

        return value
    }

    const remember = async (key, fetcher, options = {}) => {
        const resolvedOptions = normalizeOptions({
            ...defaultOptions,
            ...options,
        })
        const storageKey = getStorageKey(key, resolvedOptions)

        if (!resolvedOptions.force) {
            const cachedValue = get(key, resolvedOptions)
            if (cachedValue !== null && cachedValue !== undefined) return cachedValue
        }

        if (pendingRequests.has(storageKey)) {
            return pendingRequests.get(storageKey)
        }

        const request = Promise.resolve()
            .then(fetcher)
            .then((value) => {
                if (value !== null && value !== undefined) {
                    set(key, value, resolvedOptions)
                }

                return value
            })
            .finally(() => {
                pendingRequests.delete(storageKey)
            })

        pendingRequests.set(storageKey, request)

        return request
    }

    const rememberProps = async (props, fetcher, options = {}) => {
        const propsSnapshot = resolveReactiveValue(props)
        const serializedProps = safeStringify(propsSnapshot) || ''
        const cacheKey = `${normalizeKey(options.key || 'props')}:${serializedProps}`

        return remember(cacheKey, fetcher, options)
    }

    const clear = () => {
        const namespacePrefix = `${normalizeNamespace(defaultOptions.namespace)}:`

        Array.from(memoryCache.keys())
            .filter((key) => key.startsWith(namespacePrefix))
            .forEach((key) => memoryCache.delete(key))

        Array.from(pendingRequests.keys())
            .filter((key) => key.startsWith(namespacePrefix))
            .forEach((key) => pendingRequests.delete(key))

        if (!storageAvailable) return

        Object.keys(window.localStorage)
            .filter((key) => key.startsWith(namespacePrefix))
            .forEach((key) => window.localStorage.removeItem(key))
    }

    const clearByPrefix = (prefix, options = {}) => {
        const normalizedPrefix = getStorageKey(prefix, options)

        Array.from(memoryCache.keys())
            .filter((key) => key.startsWith(normalizedPrefix))
            .forEach((key) => memoryCache.delete(key))

        Array.from(pendingRequests.keys())
            .filter((key) => key.startsWith(normalizedPrefix))
            .forEach((key) => pendingRequests.delete(key))

        if (!storageAvailable) return

        Object.keys(window.localStorage)
            .filter((key) => key.startsWith(normalizedPrefix))
            .forEach((key) => window.localStorage.removeItem(key))
    }

    return {
        get,
        set,
        remember,
        rememberProps,
        remove,
        clear,
        clearByPrefix,
        makeKey,
        makePropsKey,
    }
}
