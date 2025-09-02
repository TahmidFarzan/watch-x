import { ref } from 'vue'

const cacheStore = ref({})
const cacheEnabled = import.meta.env.VITE_APP_CACHE_ENABLED !== 'false'

const cacheTimeout = (() => {
    const envTimeout = Number(import.meta.env.VITE_APP_CACHE_TIMEOUT)
    return Number.isFinite(envTimeout) && envTimeout > 0 ? envTimeout : 5 * 60 * 1000
})()

function setCache(key, value, ttl = cacheTimeout) {
    const expires = Date.now() + ttl
    cacheStore.value[key] = { value, expires }
}

function getCache(key) {
    if (!cacheEnabled) return null

    const entry = cacheStore.value[key]
    if (!entry || Date.now() > entry.expires) {
        delete cacheStore.value[key]
        return null
    }

    return entry.value
}

function deleteCache(key) {
    delete cacheStore.value[key]
}

function isExpired(key) {
    const entry = cacheStore.value[key]
    return !entry || Date.now() > entry.expires
}

export function getUserCache(userId) {
    return getCache(`user-${userId}`)
}

export function saveUserCache(userId, userData, ttl = cacheTimeout) {
    return setCache(`user-${userId}`, userData, ttl)
}

export function deleteUserCache(userId) {
    return deleteCache(`user-${userId}`)
}

export function checkExpiredUserCache(userId) {
    return isExpired(`user-${userId}`)
}
