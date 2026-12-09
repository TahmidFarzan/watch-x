export const settingNames = Object.freeze({
    THEME: 'Theme Setting',
    GOOGLE_ADS: 'Google Ads Setting',
})

export const themeNames = Object.freeze({
    MENU: 'menu',
    SOCIAL_LINK: 'social-link',
    GOOGLE_ADS: 'google-ads',
})

export const themeNameLabels = Object.freeze({
    [themeNames.MENU]: 'Menu',
    [themeNames.SOCIAL_LINK]: 'Social Link',
    [themeNames.GOOGLE_ADS]: 'Google Ads',
})

export const themeOptions = Object.freeze({
    SHOW_TOPBAR_MENU: 'show-topbar-menu',
    SHOW_FOOTER_MENU: 'show-footer-menu',

    FB_SOCIAL_LINK: 'fb-social-link',
    YOUTUBE_SOCIAL_LINK: 'youtube-social-link',
})

export const themeOptionLabels = Object.freeze({
    [themeOptions.SHOW_TOPBAR_MENU]: 'Show Topbar Menu',
    [themeOptions.SHOW_FOOTER_MENU]: 'Show Footer Menu',

    [themeOptions.FB_SOCIAL_LINK]: 'Fb Social Link',
    [themeOptions.YOUTUBE_SOCIAL_LINK]: 'Youtube Social Link',
})

export const googleAdsOptions = Object.freeze({
    SHOW_GOOGLE_AD: 'show-google-ad',
    GOOGLE_SEARCH_CONSOLE_HEADER: 'google-search-console-header',
    GOOGLE_ANALYTIC_HEADER: 'google-analytic-header',
    GOOGLE_TAG_MANAGER_HEADER: 'google-tag-manager-header',
    GOOGLE_TAG_MANAGER_BODY: 'google-tag-manager-body',
    GOOGLE_ADSENCE_CLIENT_ID: 'google-adsence-client-id',
})

export const googleAdsOptionLabels = Object.freeze({
    [googleAdsOptions.SHOW_GOOGLE_AD]: 'Show Google Ad',
    [googleAdsOptions.GOOGLE_SEARCH_CONSOLE_HEADER]: 'Google Search Console Header',
    [googleAdsOptions.GOOGLE_ANALYTIC_HEADER]: 'Google Analytics Header',
    [googleAdsOptions.GOOGLE_TAG_MANAGER_HEADER]: 'Google Tag Manager Header',
    [googleAdsOptions.GOOGLE_TAG_MANAGER_BODY]: 'Google Tag Manager Body',
    [googleAdsOptions.GOOGLE_ADSENCE_CLIENT_ID]: 'Google Adsence Client Id',
})

export const formatLabel = (value) => {
    return String(value || '')
        .replace(/[-_]+/g, ' ')
        .replace(/\b\w/g, (character) => character.toUpperCase())
}

export const formatSettingValue = (value) => {
    if (value === null || value === undefined) {
        return ''
    }

    if (typeof value !== 'object') {
        return String(value)
    }

    return JSON.stringify(value, null, 2)
}

export function useSetting() {
    const isEmpty = (value) => {
        return value === null ||
            value === undefined ||
            (typeof value === 'string' && value.trim() === '')
    }

    const hasValue = (value) => {
        return value !== null &&
            value !== undefined &&
            value !== ''
    }

    const isTruthyValue = (value) => {
        return value === true ||
            value === 1 ||
            value === '1' ||
            String(value).toLowerCase() === 'true' ||
            String(value).toLowerCase() === 'yes' ||
            String(value).toLowerCase() === 'on'
    }

    const getThemeNameLabel = (name) => {
        return themeNameLabels[name] || formatLabel(name)
    }

    const getThemeOptionLabel = (option) => {
        return themeOptionLabels[option] || formatLabel(option)
    }

    const getGoogleAdsOptionLabel = (option) => {
        return googleAdsOptionLabels[option] || formatLabel(option)
    }

    const getOptionValue = (groups, groupName, optionName, fallback = null) => {
        const group = Array.isArray(groups)
            ? groups.find((item) => item?.name === groupName)
            : null

        return group?.options?.[optionName]?.value ?? fallback
    }

    const themeSections = (setting) => {
        if (!Array.isArray(setting?.options)) {
            return []
        }

        const themeGroupNames = Object.values(themeNames)

        return setting.options
            .filter((section) => themeGroupNames.includes(section?.name))
            .map((section) => ({
                key: section.name,
                title: getThemeNameLabel(section.name),
                options: Object.entries(section.options || {}).map(([key, option]) => ({
                    key,
                    label: getThemeOptionLabel(key),
                    value: option?.value ?? null,
                })),
            }))
    }

    const googleAdsSections = (setting) => {
        const options = setting?.options

        if (!options || typeof options !== 'object' || Array.isArray(options)) {
            return []
        }

        if (Object.keys(options).length === 0) {
            return []
        }

        return [
            {
                key: 'google-ads',
                title: 'Google Ads',
                options: Object.entries(options).map(([key, option]) => ({
                    key,
                    label: getGoogleAdsOptionLabel(key),
                    value: option?.value ?? null,
                })),
            },
        ]
    }

    return {
        settingNames,
        themeNames,
        themeNameLabels,
        themeOptions,
        themeOptionLabels,
        googleAdsOptions,
        googleAdsOptionLabels,
        isEmpty,
        hasValue,
        isTruthyValue,
        formatLabel,
        getThemeNameLabel,
        getThemeOptionLabel,
        getGoogleAdsOptionLabel,
        getOptionValue,
        formatSettingValue,
        themeSections,
        googleAdsSections,
    }
}
