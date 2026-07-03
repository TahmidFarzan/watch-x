const memoryCache = new Map()
const pendingRequests = new Map()

export const clientCacheVersion = 'v1'
export const clientCachePrifix = 'watchx_client_cache'

export const clientCacheTTL = Object.freeze({
    DEFAULT: 90,
    SYSTEM_SHORT: 90,
    SYSTEM_MEDIUM: 300,
    SYSTEM_LONG: 3600,

    LAYOUT_MENU: 21600,
    LAYOUT_TOPBAR: 21600,
    LAYOUT_CANVAS_MENU: 21600,
    LAYOUT_FOOTER_MENU: 21600,

    GOOGLE_ADSENCE: 3600,

    SEARCH_FAST_CHANGING: 90,
    SEARCH_STATIC: 3600,

    MULTI_SELECT: 90,
    TINYMCE: 90,
})

const cacheEnabled = import.meta.env.VITE_APP_CACHE_ENABLED !== 'false'

const getDefaultTtl = () => {
    const envTimeout = Number(import.meta.env.VITE_APP_CACHE_TIMEOUT)

    if (Number.isFinite(envTimeout) && envTimeout > 0) {
        return envTimeout > 1000
            ? Math.max(1, Math.floor(envTimeout / 1000))
            : Math.max(1, Math.floor(envTimeout))
    }

    return clientCacheTTL.DEFAULT
}

const hasWindow = () => typeof window !== 'undefined'

const canUseLocalStorage = () => {
    if (!hasWindow()) return false

    try {
        const testKey = `${clientCachePrifix}:storage_test`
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

const isValidEntry = (entry) => {
    return Boolean(
        entry &&
        Object.prototype.hasOwnProperty.call(entry, 'value') &&
        entry.version === clientCacheVersion &&
        Number.isFinite(entry.expiresAt) &&
        Number.isFinite(entry.createdAt)
    )
}

const isExpired = (entry) => {
    return !isValidEntry(entry) || Date.now() > entry.expiresAt
}

const normalizeNamespace = (namespace = clientCachePrifix) => {
    return String(namespace || clientCachePrifix).replace(/:+$/g, '')
}

const normalizeKey = (key) => {
    if (typeof key === 'string') return key

    const serialized = safeStringify(key)
    return serialized || String(key)
}

const makeKey = (key, namespace = clientCachePrifix) => {
    const cacheNamespace = normalizeNamespace(namespace)
    const rawKey = normalizeKey(key).replace(/^:+/g, '')

    return `${cacheNamespace}:${rawKey}`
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

const resolveTtl = (ttl) => {
    const seconds = Number(ttl ?? getDefaultTtl())
    return Number.isFinite(seconds) && seconds > 0 ? seconds : getDefaultTtl()
}

const normalizeOptions = (options = {}) => {
    return {
        namespace: options.namespace || clientCachePrifix,
        ttl: resolveTtl(options.ttl),
        force: Boolean(options.force),
    }
}

const buildEntry = (value, ttlSeconds) => {
    const now = Date.now()

    return {
        value,
        expiresAt: now + (ttlSeconds * 1000),
        createdAt: now,
        version: clientCacheVersion,
    }
}

export function useClientCache(defaultOptions = {}) {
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

        const storedEntry = readFromStorage(storageKey)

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
        writeToStorage(storageKey, entry)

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

    const clear = () => {
        memoryCache.clear()
        pendingRequests.clear()

        if (!storageAvailable) return

        Object.keys(window.localStorage)
            .filter((key) => key.startsWith(`${normalizeNamespace(defaultOptions.namespace)}:`))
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
        remove,
        clear,
        clearByPrefix,
        makeKey,
    }
}
