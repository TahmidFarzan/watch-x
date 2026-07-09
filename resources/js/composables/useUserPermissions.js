
import { fetchFromApi } from '@/composables/useSystemApi'
import { smartCacheTTL, useApiSmartCache, smartCacheKey } from '@/composables/useApiSmartCache'

const { get, set, remove, clearByPrefix } = useApiSmartCache()
const permissionCacheOptions = {
    ttl: smartCacheTTL.SYSTEM_MEDIUM,
    persist: false,
}

export const groups = {
    GoogleAdsence: 'Google adsence',

    Menu: 'Menu',
    MenuItem: 'Menu item',
    Page: 'Page',
    Theme: 'Theme',

    UploadTag: 'Upload Tag',
    UploadCategory: 'Upload Category',

    Upload: 'Upload',
    UploadDownloadLink: 'Upload Download Link',
    UploadDownloadResolution: 'Upload Download Resolution',

    User: 'User'
}

export const access = {
    ViewAny: 'View any',
    View: 'View',
    Create: 'Create',
    Update: 'Update',
    Delete: 'Delete',
    Restore: 'Restore',
    ForceDelete: 'Force delete',
}

export const getPermissions = async (authUser) => {
    if (!authUser) {
        return []
    }

    const cacheKey = `${smartCacheKey.USER_PERMISSION}:${authUser.id}`
    const cached = get(cacheKey, permissionCacheOptions)

    if (cached) {
        return cached
    }

    let permissions = authUser.user_permissions

    if (!Array.isArray(permissions)) {
        const user = await fetchFromApi(
            route('search.user', { slugOrId: authUser.id, }),
            {},
            {
                key: smartCacheKey.SYSTEM_USER,
                ttl: smartCacheTTL.SYSTEM_MEDIUM,
                force: false,
            }
        )

        permissions = user?.user_permissions || []
    }

    set(cacheKey, permissions, permissionCacheOptions)

    return permissions
}

export const clearPermissionCache = (userId) => {
    if (userId) {
        remove(`${smartCacheKey.USER_PERMISSION}:${userId}`, permissionCacheOptions)
        return
    }

    clearByPrefix(smartCacheKey.USER_PERMISSION, permissionCacheOptions)
}

export const hasPermission = async (authUser, module, permissionAccess) => {
    if (!authUser) {
        return false
    }

    if ( authUser.is_super_admin ) {
        return true
    }

    const permissions = await getPermissions( authUser )

    return permissions.some(
        permission =>
            permission.module ===
            module &&
            permission.access ===
            permissionAccess
    )
}

export const canAccessGoogleAdsence = async (authUser) => hasPermission(authUser, groups.GoogleAdsence, access.ViewAny)
export const canCreateGoogleAdsence = async (authUser) => hasPermission(authUser, groups.GoogleAdsence, access.Create)
export const canUpdateGoogleAdsence = async (authUser, googleAdsence) => hasPermission(authUser, groups.GoogleAdsence, access.Update)
export const canDeleteGoogleAdsence = async (authUser, googleAdsence) => hasPermission(authUser, groups.GoogleAdsence, access.Delete)

export const canAccessMenu = async (authUser) => hasPermission(authUser, groups.Menu, access.ViewAny)
export const canCreateMenu = async (authUser) => hasPermission(authUser, groups.Menu, access.Create)
export const canUpdateMenu = async (authUser, menu) => hasPermission(authUser, groups.Menu, access.Update)
export const canDeleteMenu = async (authUser, menu) => hasPermission(authUser, groups.Menu, access.Delete)

export const canAccessMenuItem = async (authUser) => hasPermission(authUser, groups.MenuItem, access.ViewAny)
export const canCreateMenuItem = async (authUser) => hasPermission(authUser, groups.MenuItem, access.Create)
export const canUpdateMenuItem = async (authUser, menuItem) => hasPermission(authUser, groups.MenuItem, access.Update)
export const canDeleteMenuItem = async (authUser, menuItem) => hasPermission(authUser, groups.MenuItem, access.Delete)


export const canAccessPage = async (authUser) => hasPermission(authUser, groups.Page, access.ViewAny)
export const canCreatePage = async (authUser) => hasPermission(authUser, groups.Page, access.Create)
export const canUpdatePage = async (authUser, page) => hasPermission(authUser, groups.Page, access.Update)
export const canTrashPage = async (authUser, page) => {
    if (page?.is_default) {
        return false
    }
    return await hasPermission(authUser, groups.Page, access.Delete)
}
export const canRestorePage = async (authUser, page) => {
    if (page?.is_default) {
        return false
    }
    return await hasPermission(authUser, groups.Page, access.Restore)
}
export const canDeletePage = async (authUser, page) => {
    if (page?.is_default) {
        return false
    }
    return await hasPermission(authUser, groups.Page, access.ForceDelete)
}

export const canAccessTheme = async (authUser) => hasPermission(authUser, groups.Theme, access.ViewAny)
export const canUpdateTheme = async (authUser, theme) => hasPermission(authUser, groups.Theme, access.Update)

export const canAccessUploadCategory = async (authUser) => hasPermission(authUser, groups.UploadCategory, access.ViewAny)
export const canCreateUploadCategory = async (authUser) => hasPermission(authUser, groups.UploadCategory, access.Create)
export const canUpdateUploadCategory = async (authUser, uploadCategory) => hasPermission(authUser, groups.UploadCategory, access.Update)
export const canDeleteUploadCategory = async (authUser, uploadCategory) => hasPermission(authUser, groups.UploadCategory, access.Delete)

export const canAccessUploadTag = async (authUser) => hasPermission(authUser, groups.UploadTag, access.ViewAny)
export const canCreateUploadTag = async (authUser, uploadTag) => hasPermission(authUser, groups.UploadTag, access.Create)
export const canUpdateUploadTag = async (authUser, uploadTag) => hasPermission(authUser, groups.UploadTag, access.Update)
export const canDeleteUploadTag = async (authUser, uploadTag) => hasPermission(authUser, groups.UploadTag, access.Delete)

export const canAccessUpload = async (authUser) => hasPermission(authUser, groups.Upload, access.ViewAny)
export const canCreateUpload = async (authUser) => hasPermission(authUser, groups.Upload, access.Create)
export const canUpdateUpload = async (authUser, upload) => hasPermission(authUser, groups.Upload, access.Update)
export const canDeleteUpload = async (authUser, upload) => hasPermission(authUser, groups.Upload, access.Delete)

export const canAccessUploadDownloadLink = async (authUser) => hasPermission(authUser, groups.UploadDownloadLink, access.ViewAny)
export const canCreateUploadDownloadLink = async (authUser) => hasPermission(authUser, groups.UploadDownloadLink, access.Create)
export const canUpdateUploadDownloadLink = async (authUser, uploadDownloadLink) => hasPermission(authUser, groups.UploadDownloadLink, access.Update)
export const canDeleteUploadDownloadLink = async (authUser, uploadDownloadLink) => hasPermission(authUser, groups.UploadDownloadLink, access.Delete)

export const canAccessUploadDownloadResolution = async (authUser) => hasPermission(authUser, groups.UploadDownloadResolution, access.ViewAny)
export const canCreateUploadDownloadResolution = async (authUser) => hasPermission(authUser, groups.UploadDownloadResolution, access.Create)
export const canUpdateUploadDownloadResolution = async (authUser, uploadDownloadResolution) => hasPermission(authUser, groups.UploadDownloadResolution, access.Update)
export const canDeleteUploadDownloadResolution = async (authUser, uploadDownloadResolution) => hasPermission(authUser, groups.UploadDownloadResolution, access.Delete)

export const canAccessUser = async (authUser) => hasPermission(authUser, groups.User, access.ViewAny)
export const canCreateUser = async (authUser) => hasPermission(authUser, groups.User, access.Create)
export const canUpdateUser = async (authUser, user) => hasPermission(authUser, groups.User, access.Update)
export const canActiveInactiveUser = async (authUser, user) => {
    if (user?.is_default) {
        return false
    }
    if (user?.deleted_at) {
        return await hasPermission(
            authUser,
            groups.User,
            access.Restore
        )
    }
    else {
        return await hasPermission(
            authUser,
            groups.User,
            access.Delete
        )
    }
}
export const canDeleteUser = async (authUser, user) => {
    if (user?.is_default) {
        return false
    }
    return await hasPermission(
        authUser,
        groups.User,
        access.ForceDelete
    )
}

export const canAccessActivityLog = async (authUser) => authUser?.is_super_admin

export const canAccessQueueMonitor = (authUser) => authUser?.is_super_admin

export const canAccessLogViewer = (authUser) => authUser?.is_super_admin

export const canAccessSetting = (authUser) => authUser?.is_super_admin
