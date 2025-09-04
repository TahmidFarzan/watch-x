import axios from 'axios'
import { getUserCache, saveUserCache, deleteUserCache, checkExpiredUserCache } from '@/Composables/useCache'

export async function fetchPerPages({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.per-pages"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch per pages.', error)
        return []
    }
}

export async function fetchGenders({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.genders"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch genders.', error)
        return []
    }
}

export async function fetchReligions({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.religions"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch religions.', error)
        return []
    }
}

export async function fetchMaritalStatuses({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.marital-statuses"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch martial statuses.', error)
        return []
    }
}

export async function fetchActivityLogSubjectTypes({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.activity-log-subject-types"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch activity log suject types.', error)
        return []
    }
}

export async function fetchSessionDrivers({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.session-drivers"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch session drivers.', error)
        return []
    }
}

export async function fetchAppEnvironments({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.app-environments"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch app environments.', error)
        return []
    }
}

export async function fetchMailMailers({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.mail-mailers"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch mail mailers.', error)
        return []
    }
}

export async function fetchMailEncryptions({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.mail-encryptions"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch mail encryptions.', error)
        return []
    }
}

export async function fetchDateTimeDateFormats({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.date-time-date-formats"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch date time date formats.', error)
        return []
    }
}

export async function fetchDateTimeTimeFormats({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.date-time-time-formats"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch date time time formats.', error)
        return []
    }
}

export async function fetchMediaMediaLibraryMediaDisks({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.media-media-library-media-disks"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch date time time formats.', error)
        return []
    }
}

export async function fetchLogViewerDatetimeFormats({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.log-viewer-date-time-formats"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch date time time formats.', error)
        return []
    }
}

export async function fetchMediaModels({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.media-models"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch media.', error)
        return []
    }
}

export async function fetchMediaCollections({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.media-collections"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch media collections.', error)
        return []
    }
}

export async function fetchMediaRoles({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.media-roles"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch media roles.', error)
        return []
    }
}

export async function fetchUsers({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.users"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch users.', error)
        return []
    }
}

export async function fetchCustomers({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.customers"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch customers.', error)
        return []
    }
}

export async function fetchUploadCategories({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.upload-categories"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch product categories.', error)
        return []
    }
}

export async function fetchUploadCategoryTree({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.product-category-tree"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch product categories.', error)
        return []
    }
}

export async function fetchUploadTypes({
    labelKey = 'label',
    valueKey = 'value',
    search = '',
    perPage = 50,
    extraParams = {},
} = {}) {
    try {
        const res = await axios.get(route("search.upload-types"), {
            params: {
                search,
                page: 1,
                per_page: perPage,
                ...extraParams,
            },
        })

        const items = res.data.items || res.data

        return items.map(item => ({
            label: typeof labelKey === 'function' ? labelKey(item) : item[labelKey],
            value: item[valueKey],
        }))
    } catch (error) {
        console.error('Failed to fetch upload types.', error)
        return []
    }
}


export async function fetchUserById(userId) {
    if (!userId) return null

    const cachedUser = getUserCache(userId)
    const expiredUserCache = checkExpiredUserCache(userId)
    if (!expiredUserCache && cachedUser) return cachedUser

    try {
        const response = await axios.get(route('search.user', { slug: userId }))
        const user = response.data || null
        if (user) {
            saveUserCache(userId, user)
        }

        return user
    }
    catch (error) {
        console.error(`Failed to fetch user ${userId}.`, error)
        deleteUserCache(userId)
        return null
    }
}

export async function fetchMediaModel(pModel, pModelId) {
    if (!pModel || !pModelId) return null
    try {
        const response = await axios.get(route('search.media-model', { model:pModel,  id:pModelId }))
        const media = response.data || null
        return media
    }
    catch (error) {
        console.error(`Failed to fetch media.`, error)
        return null
    }
}
