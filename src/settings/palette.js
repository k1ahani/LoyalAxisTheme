/** Color rules of the theme (inc/Settings/Palettes.php), for the preview while nothing is saved yet. */

export const isHex = (value) => /^#[0-9a-f]{6}$/i.test(value || '');

const luminance = (hex) => [0.2126, 0.7152, 0.0722].reduce((sum, weight, i) => {
    const c = parseInt(hex.slice(1 + i * 2, 3 + i * 2), 16) / 255;
    return sum + weight * (c <= 0.03928 ? c / 12.92 : ((c + 0.055) / 1.055) ** 2.4);
}, 0);

export const contrast = (a, b) => {
    const [x, y] = [luminance(a), luminance(b)];
    return (Math.max(x, y) + 0.05) / (Math.min(x, y) + 0.05);
};

export const ink = (hex) => (contrast(hex, '#ffffff') >= 4.5 ? '#ffffff' : '#14181f');

export const allPalettes = (data, values) => [...data.built_in, ...(values.palettes_custom || [])];

/** Colors of a scheme: the chosen palette with the single changes on top. */
export function schemeColors(data, values, scheme) {
    const list = allPalettes(data, values);
    const palette = (list.find((p) => p.id === values[`palette_${scheme}`]) || list.find((p) => p.id === data.fallback))[scheme];
    const own = {};
    data.tokens.forEach(({ id }) => {
        const value = values[data.prefix[scheme] + id];
        if (isHex(value)) own[id] = value;
    });
    Object.entries(data.follow).forEach(([token, leader]) => {
        if (!own[token] && own[leader] && palette[token] === palette[leader]) own[token] = own[leader];
    });
    return { ...palette, ...own };
}

export function cssVariables(data, colors) {
    const vars = {};
    data.tokens.forEach(({ id, css, ink: hasInk }) => {
        vars[css] = colors[id];
        if (hasInk) vars[`${css}-ink`] = ink(colors[id]);
    });
    return vars;
}
