import axios from 'axios'
import { smartCacheTTL, useSmartCache } from '@/composables/useSmartCache'

const { remember, rememberProps, remove } = useSmartCache()

const fetchJson = async (url, params = {}) => {
    const res = await axios.get(url, { params })
    return res.data || []
}

export async function fetchFromApi(url, params = {}, options = {}) {
    try {
        return await rememberProps(
            options.props || { url, params },
            () => fetchJson(url, params),
            {
                key: options.key || 'api:get',
                ttl: options.ttl ?? smartCacheTTL.SYSTEM_SHORT,
                force: options.force ?? false,
            }
        )
    } catch (error) {
        console.error(`Failed to fetch from ${url}.`, error);
        return [];
    }
}

export async function fetchUser(userSlugOrId) {
    if (!userSlugOrId) return null

    const cacheKey = `system:user:${userSlugOrId}`

    try {
        return await remember(
            cacheKey,
            async () => {
                const response = await axios.get(route('search.user', { slugOrId: userSlugOrId }))
                return response.data || null
            },
            {
                ttl: smartCacheTTL.SYSTEM_SHORT,
            }
        )
    }
    catch (error) {
        console.error(`Failed to fetch user ${userSlugOrId}.`, error)
        remove(cacheKey)
        return null
    }
}

export const getPerPages = (options = {}) => fetchFromApi(route('search.per-pages'), {}, {
    key: 'system:per-pages',
    ttl: options.ttl ?? smartCacheTTL.SYSTEM_LONG,
    force: options.force ?? false,
})

export const getGenders = (options = {}) => fetchFromApi(route('search.genders'), {}, {
    key: 'system:genders',
    ttl: options.ttl ?? smartCacheTTL.SYSTEM_LONG,
    force: options.force ?? false,
})

export const getReligions = (options = {}) => fetchFromApi(route('search.religions'), {}, {
    key: 'system:religions',
    ttl: options.ttl ?? smartCacheTTL.SYSTEM_LONG,
    force: options.force ?? false,
})

export const getMaritalStatuses = (options = {}) => fetchFromApi(route('search.marital-statuses'), {}, {
    key: 'system:marital-statuses',
    ttl: options.ttl ?? smartCacheTTL.SYSTEM_LONG,
    force: options.force ?? false,
})

export const getUploadCategories = (options = {}) => fetchFromApi(route('search.upload-categories'), {}, {
    key: 'system:upload-categories',
    ttl: options.ttl ?? smartCacheTTL.SYSTEM_SHORT,
    force: options.force ?? false,
})

export const getUploadTags = (options = {}) => fetchFromApi(route('search.upload-tags'), {}, {
    key: 'system:upload-tags',
    ttl: options.ttl ?? smartCacheTTL.SYSTEM_SHORT,
    force: options.force ?? false,
})

export const getMenuItemTree = (params = {}, options = {}) => fetchFromApi(route('search.menu-item-tree'), params, {
    key: 'system:menu-item-tree',
    ttl: options.ttl ?? smartCacheTTL.SYSTEM_SHORT,
    force: options.force ?? false,
})

export const getPageTree = (options = {}) => fetchFromApi(route('search.page-tree'), {}, {
    key: 'system:page-tree',
    ttl: options.ttl ?? smartCacheTTL.SYSTEM_SHORT,
    force: options.force ?? false,
})

export const getGoogleAdsenceTypes = (options = {}) => fetchFromApi(route('search.google-adsence-types'), {}, {
    key: 'system:google-adsence-types',
    ttl: options.ttl ?? smartCacheTTL.SYSTEM_LONG,
    force: options.force ?? false,
})

export const getGoogleAdsencePositions = (options = {}) => fetchFromApi(route('search.google-adsence-positions'), {}, {
    key: 'system:google-adsence-positions',
    ttl: options.ttl ?? smartCacheTTL.SYSTEM_LONG,
    force: options.force ?? false,
})
