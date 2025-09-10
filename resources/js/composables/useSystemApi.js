import axios from 'axios'
import { getUserCache, saveUserCache, deleteUserCache, checkExpiredUserCache } from '@/Composables/useCache'

export async function fetchFromApi(url, params = {}) {
    try {
        const res = await axios.get(url, { params });
        return res.data || [];
    } catch (error) {
        console.error(`Failed to fetch from ${url}.`, error);
        return [];
    }
}

export async function fetchUploadCategories(extraParams = {}) {
    try {
        const res = await axios.get(route("search.upload-categories"), {
            params: {
                ...extraParams,
            },
        });

        return res.data;
    } catch (error) {
        console.error('Failed to fetch product categories.', error);
        return [];
    }
}

export async function fetchUploads(extraParams = {}) {
    try {
        const res = await axios.get(route("search.uploads"), {
            params: {
                ...extraParams,
            },
        })

        return res.data;
    } catch (error) {
        console.error('Failed to fetch upload.', error)
        return []
    }
}

export async function fetchUser(userSlugOrId) {
    if (!userSlugOrId) return null

    const cachedUser = getUserCache(userSlugOrId)
    const expiredUserCache = checkExpiredUserCache(userSlugOrId)
    if (!expiredUserCache && cachedUser) return cachedUser

    try {
        const response = await axios.get(route('search.user', { slugOrId: userSlugOrId }))
        const user = response.data || null
        if (user) {
            saveUserCache(userSlugOrId, user)
        }

        return user
    }
    catch (error) {
        console.error(`Failed to fetch user ${userSlugOrId}.`, error)
        deleteUserCache(userSlugOrId)
        return null
    }
}

export async function fetchMediaModel(pModel, pModelSlugOrId) {
    if (!pModel || !pModelSlugOrId) return null
    try {
        const response = await axios.get(route('search.media-model', { model:pModel,  slugOrId:pModelSlugOrId }))
        const media = response.data || null
        return media
    }
    catch (error) {
        console.error(`Failed to fetch media.`, error)
        return null
    }
}
