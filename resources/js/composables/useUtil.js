export const titleFormat = (text) => {
    if (!text || (text === null) || (text === undefined) ) return '';
    return String(text)
        .replace(/[_\-]+/g, ' ')
        .trim()
        .toLowerCase()
        .replace(/^\w/, (c) => c.toUpperCase());
};

export const extractModelName = (fullClassName) => {
    if (!fullClassName) return '';
    return fullClassName.split('\\').pop();
}

export const replaceAllOccurrences = (text, search, replace) => {
    if (!text || !search) return text;
    const escapedSearch = search.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    const regex = new RegExp(escapedSearch, 'g');

    return text.replace(regex, replace);
};

export const itemListFilterParameters = (urlSearch = '', filterForm = {}) => {
    const urlParams = Object.fromEntries(new URLSearchParams(urlSearch))

    const cleanParams = Object.entries(filterForm || {}).reduce((params, [key, value]) => {
        if ((value === null || value === undefined || value === '') && urlParams[key] !== undefined) {
            value = urlParams[key] === 'true' ? true
                : urlParams[key] === 'false' ? false
                    : urlParams[key]
        }

        if (value === null || value === undefined) return params
        if (typeof value === 'string' && value.trim() === '') return params

        if (value === true) params[key] = 1
        else if (value === false) params[key] = 0
        else params[key] = value

        return params
    }, {})

    cleanParams.page = urlParams.page ? parseInt(urlParams.page) : 1

    return cleanParams
}

export const formatAmountWithCurrency = (val, currency) => {
    return `${Number(val).toLocaleString()} ${currency}`
}

export const calculatePercentOf = (val, total) => {
    return total ? ((val / total) * 100).toFixed(1) : 0;
}

export const capitalize = (str) => {
    if (!str) return 'N/A'
    return str.charAt(0).toUpperCase() + str.slice(1)
}
