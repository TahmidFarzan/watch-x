import axios from 'axios'
import { apiCacheKey, apiCacheTTL, useApiCache } from '@/composables/useApiCache'

const { remember, rememberApi, remove } = useApiCache()

const fetchJson = async (url, params = {}) => {
    const res = await axios.get(url, { params })
    return res.data || []
}

export async function fetchFromApi(url, params = {}, options = {}) {
    try {
        return await rememberApi(
            {
                url,
                params,
                request: options.request,
            },
            () => fetchJson(url, params),
            {
                key: options.key || apiCacheKey.DEFAULT,
                ttl: options.ttl ?? apiCacheTTL.SYSTEM_SHORT,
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

    const cacheKey = `${apiCacheKey.SYSTEM_USER}:${userSlugOrId}`

    try {
        return await remember(
            cacheKey,
            async () => {
                const response = await axios.get(route('search.user', { slugOrId: userSlugOrId }))
                return response.data || null
            },
            {
                ttl: apiCacheTTL.SYSTEM_SHORT,
            }
        )
    }
    catch (error) {
        console.error(`Failed to fetch user ${userSlugOrId}.`, error)
        remove(cacheKey)
        return null
    }
}
