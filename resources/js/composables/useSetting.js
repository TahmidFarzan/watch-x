export const settings = Object.freeze({
    THEME_SETTING: 'Theme Setting',
    GOOGLE_SEO_SETTING: 'Google SEO Setting',
    GOOGLE_AD_SETTING: 'Google Ad Setting',
})

export const themeGroup = Object.freeze({
    TOPBAR_FOOTER_MENU: 'topbar-footer-menu',
    SOCIAL_LINK: 'social-link',
})

export const themeGroupLabel = Object.freeze({
    [themeGroup.TOPBAR_FOOTER_MENU]: 'Topbar & Footer Menu',
    [themeGroup.SOCIAL_LINK]: 'Social Links',
})

export const themeOptionInputs = Object.freeze({
    SHOW_TOPBAR_MENU: 'show_topbar_menu',
    SHOW_FOOTER_MENU: 'show_footer_menu',

    FB_SOCIAL_LINK: 'fb_social_link',
    YOUTUBE_SOCIAL_LINK: 'youtube_social_link',
})

export const themeOptionInputLabels = Object.freeze({
    [themeOptionInputs.SHOW_TOPBAR_MENU]: 'Show topbar menu',
    [themeOptionInputs.SHOW_FOOTER_MENU]: 'Show footer menu',

    [themeOptionInputs.FB_SOCIAL_LINK]: 'Facebook',
    [themeOptionInputs.YOUTUBE_SOCIAL_LINK]: 'YouTube',
})

export const googleSeoOptionInputs = Object.freeze({
    GOOGLE_SEARCH_CONSOLE_HEADER: 'google_search_console_header',
    GOOGLE_ANALYTIC_HEADER: 'google_analytic_header',
    GOOGLE_TAG_MANAGER_HEADER: 'google_tag_manager_header',
    GOOGLE_TAG_MANAGER_BODY: 'google_tag_manager_body',
})

export const googleSeoOptionInputLabels = Object.freeze({
    [googleSeoOptionInputs.GOOGLE_SEARCH_CONSOLE_HEADER]: 'Google Search Console Header',
    [googleSeoOptionInputs.GOOGLE_ANALYTIC_HEADER]: 'Google Analytics Header',
    [googleSeoOptionInputs.GOOGLE_TAG_MANAGER_HEADER]: 'Google Tag Manager Header',
    [googleSeoOptionInputs.GOOGLE_TAG_MANAGER_BODY]: 'Google Tag Manager Body',
})

export const googleADOptionInputs = Object.freeze({
    GOOGLE_AD_ENABLE: 'google_ad_enable',
    GOOGLE_ADSENCE_CLIENT_ID: 'google_adsence_client_id',
})

export const googleADOptionInputLabels = Object.freeze({
    [googleADOptionInputs.GOOGLE_AD_ENABLE]: 'Google ad enable',
    [googleADOptionInputs.GOOGLE_ADSENCE_CLIENT_ID]: 'Google Adsense client id',
})

export const formatThemeValue = (value) => {
    if (value === null || value === undefined) {
        return ''
    }

    if (typeof value !== 'object') {
        return String(value)
    }

    return JSON.stringify(value, null, 2)
}

export function useTheme() {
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

    const formatLabel = (value) => {
        return String(value || '')
            .replace(/[-_]+/g, ' ')
            .replace(/\b\w/g, (character) => character.toUpperCase())
    }

    const getThemeGroupLabel = (name) => {
        return themeGroupLabel[name] || formatLabel(name)
    }

    const getThemeOptionInputLabel = (option) => {
        return themeOptionInputLabels[option] || formatLabel(option)
    }

    const getGoogleSeoOptionInputLabel = (option) => {
        return googleSeoOptionInputLabels[option] || formatLabel(option)
    }

    const getGoogleADOptionInputLabel = (option) => {
        return googleADOptionInputLabels[option] || formatLabel(option)
    }

    return {
        themeOptionInputs,
        themeGroup,
        themeGroupLabel,
        themeOptionInputLabels,
        googleSeoOptionInputs,
        googleSeoOptionInputLabels,
        googleADOptionInputs,
        googleADOptionInputLabels,
        getThemeGroupLabel,
        getThemeOptionInputLabel,
        getGoogleSeoOptionInputLabel,
        getGoogleADOptionInputLabel,
        isEmpty,
        hasValue,
        isTruthyValue,
        formatThemeValue,
    }
}