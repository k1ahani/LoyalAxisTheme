/**
 * i18next resources built from every JSON file in a bundle's locales folder:
 * locales/fr.json becomes language "fr", locales/pt-BR.json becomes "pt-BR".
 * Pass the folder as require.context('./locales', false, /\.json$/); contexts
 * of shared folders go after it and sit underneath the bundle's own keys.
 */
export function localeResources(context, ...sharedContexts) {
    const resources = {};

    [...sharedContexts, context].forEach((ctx) => {
        ctx.keys().forEach((file) => {
            const lang = file.replace(/^.*\//, '').replace(/\.json$/, '');
            const previous = resources[lang] ? resources[lang].translation : {};
            resources[lang] = { translation: { ...previous, ...ctx(file) } };
        });
    });

    return resources;
}

/**
 * The resources language for a WordPress or BCP 47 locale (fa_IR, fr-FR, ar):
 * the full code when the bundle has it, then the base language, then "en".
 */
export function resolveLanguage(locale, resources) {
    const code = String(locale || '').replace('_', '-');

    if (code && resources[code]) {
        return code;
    }

    const base = code.split('-')[0].toLowerCase();

    return base && resources[base] ? base : 'en';
}

const RTL_LANGUAGES = ['ar', 'ckb', 'dv', 'fa', 'he', 'ps', 'sd', 'ug', 'ur', 'yi'];

/** Whether a locale is written right to left, for bundles the host page gives no direction. */
export function isRtlLocale(locale) {
    return RTL_LANGUAGES.includes(String(locale || '').split(/[-_]/)[0].toLowerCase());
}
