import React, { useState } from 'react';
import { Moon, Sun, Trash2 } from 'lucide-react';
import { useTranslation } from 'react-i18next';
import { allPalettes, contrast, cssVariables, schemeColors } from './palette';

/** A small page in the colors of a palette. */
function Swatch({ colors: c }) {
    return (
        <svg viewBox="0 0 120 74" aria-hidden="true">
            <rect width="120" height="74" fill={c.bg} />
            <rect width="120" height="13" fill={c.header_bg} />
            <rect y="12.5" width="120" height=".5" fill={c.border} />
            <rect x="6" y="4" width="16" height="5" rx="1.5" fill={c.primary} />
            {[70, 84, 98].map((x) => <rect key={x} x={x} y="5.5" width="10" height="2" rx="1" fill={c.text} />)}
            <rect x="6" y="18" width="108" height="16" rx="3" fill={c.surface} />
            <rect x="11" y="22" width="34" height="3" rx="1.5" fill={c.text} />
            <rect x="11" y="28" width="22" height="2" rx="1" fill={c.muted} />
            <rect x="92" y="22" width="17" height="8" rx="2" fill={c.button} />
            {[6, 43, 80].map((x) => (
                <g key={x}>
                    <rect x={x} y="39" width="34" height="23" rx="2" fill={c.card} stroke={c.border} strokeWidth=".7" />
                    <rect x={x + 4} y="43" width="26" height="8" rx="1" fill={c.surface} />
                    <rect x={x + 4} y="55" width="14" height="2.5" rx="1" fill={c.text} />
                    <circle cx={x + 28} cy="56.5" r="2.5" fill={c.accent} />
                </g>
            ))}
            <rect y="66" width="120" height="8" fill={c.footer_bg} />
        </svg>
    );
}

/** The parts of a shop page, drawn with the tokens as they are now. */
function Specimen({ data, colors }) {
    const { t } = useTranslation();
    return (
        <div className="wth-specimen" style={cssVariables(data, colors)} aria-label={t('Palette sample')} role="img">
            <div className="wth-specimen__header"><b>{t('Logo')}</b><span>{t('Shop')}</span><span className="is-on">{t('Offers')}</span><span>{t('Blog')}</span></div>
            <div className="wth-specimen__body">
                <strong>{t('Page heading')}</strong>
                <p>{t('Normal text with')} <u>{t('a link')}</u>. <small>{t('Secondary text')}</small></p>
                <div className="wth-specimen__row"><i className="is-button">{t('Add to cart')}</i><i className="is-outline">{t('Details')}</i></div>
                <div className="wth-specimen__cards">
                    <div><span /><b>{t('Product')}</b><p><del>{(1250000).toLocaleString()}</del> <em>{(990000).toLocaleString()}</em></p><mark>{t('In stock')}</mark></div>
                    <div className="is-tinted"><b>{t('Your phone number')}</b><span className="is-input">0912…</span><mark className="is-error">{t('The number is not complete.')}</mark></div>
                </div>
            </div>
            <div className="wth-specimen__footer"><span>{t('Contact us')}</span><span>{t('Terms')}</span></div>
        </div>
    );
}

function Token({ token, value, inherited, onChange, warning }) {
    const { t } = useTranslation();
    const changed = value !== '';
    return (
        <li>
            <label>
                <input type="color" value={inherited} onChange={(e) => onChange(e.target.value)} />
                <span>{token.label}</span>
                <code dir="ltr">{inherited}</code>
            </label>
            {changed && <button type="button" className="wth-link" onClick={() => onChange('')} aria-label={t('Palette color of {{name}}', { name: token.label })}>{t('Palette color')}</button>}
            {warning && <p className="wth-hint is-warn">{warning}</p>}
        </li>
    );
}

export default function Colors({ fields, values, saved, data, scheme, onScheme, update, renderFields }) {
    const { t } = useTranslation();
    const [name, setName] = useState('');
    const prefix = data.prefix[scheme];
    const chosen = values[`palette_${scheme}`];
    const palettes = allPalettes(data, values);
    const custom = values.palettes_custom || [];
    const colors = schemeColors(data, values, scheme);
    const changes = data.tokens.filter(({ id }) => values[prefix + id]);
    const cleared = (which) => Object.fromEntries(which.flatMap((s) => data.tokens.map(({ id }) => [data.prefix[s] + id, ''])));

    const warnings = {};
    const check = (token, against, minimum, message) => {
        if (contrast(colors[token], colors[against]) < minimum) warnings[token] = message;
    };
    check('text', 'bg', 4.5, t('Hard to read on the page background.'));
    check('muted', 'bg', 4.5, t('Hard to read on the page background.'));
    check('link', 'bg', 4.5, t('Hard to read on the page background.'));
    check('button', 'bg', 1.5, t('The button hardly stands out from the page.'));

    const savePalette = () => {
        const id = `custom-${Date.now().toString(36)}`;
        const palette = { id, name: name.trim(), light: schemeColors(data, values, 'light'), dark: schemeColors(data, values, 'dark') };
        update({ palettes_custom: [...custom, palette], palette_light: id, palette_dark: id, ...cleared(['light', 'dark']) });
        setName('');
    };
    const removePalette = (id) => update({
        palettes_custom: custom.filter((p) => p.id !== id),
        ...(values.palette_light === id ? { palette_light: data.fallback } : {}),
        ...(values.palette_dark === id ? { palette_dark: data.fallback } : {}),
    });

    return (
        <>
            {renderFields(fields.filter((f) => f.key.startsWith('scheme_')))}
            <div className="wth-tabs" role="group" aria-label={t('Colors of')}>
                <button type="button" aria-pressed={scheme === 'light'} onClick={() => onScheme('light')}><Sun size={16} /> {t('Light mode')}</button>
                <button type="button" aria-pressed={scheme === 'dark'} onClick={() => onScheme('dark')}><Moon size={16} /> {t('Dark mode')}</button>
            </div>
            <Specimen data={data} colors={colors} />
            <fieldset className="wth-field">
                <legend className="wth-label">{scheme === 'light' ? t('Palette for light mode') : t('Palette for dark mode')}</legend>
                <p className="wth-hint">{t('Choose a palette to see it here and in the preview. Visitors see it after you save.')}</p>
                <div className="wth-choices wth-palettes">
                    {palettes.map((palette) => (
                        <div key={palette.id} className="wth-palette">
                            <label className={palette.id === chosen ? 'is-on' : ''}>
                                <input type="radio" name="wth-palette" checked={palette.id === chosen} onChange={() => update({ [`palette_${scheme}`]: palette.id, ...cleared([scheme]) })} />
                                <Swatch colors={palette[scheme]} />
                                <span>{palette.name}{palette.id === saved[`palette_${scheme}`] && <em>{t('In use')}</em>}</span>
                            </label>
                            {custom.some((p) => p.id === palette.id) && (
                                <button type="button" onClick={() => removePalette(palette.id)} aria-label={t('Delete palette {{name}}', { name: palette.name })}><Trash2 size={15} /></button>
                            )}
                        </div>
                    ))}
                </div>
            </fieldset>
            <div className="wth-field">
                <div className="wth-panel__head">
                    <h3>{t('Single colors')}</h3>
                    {changes.length > 0 && <button type="button" className="wth-link" onClick={() => update(cleared([scheme]))}>{t('Restore the palette')}</button>}
                </div>
                <ul className="wth-tokens">
                    {data.tokens.map((token) => (
                        <Token key={token.id} token={token} value={values[prefix + token.id]} inherited={colors[token.id]} warning={warnings[token.id]} onChange={(value) => update({ [prefix + token.id]: value })} />
                    ))}
                </ul>
            </div>
            <div className="wth-field">
                <label className="wth-label" htmlFor="wth-palette-name">{t('Save these colors as your own palette')}</label>
                <div className="wth-row">
                    <input id="wth-palette-name" className="wth-input" maxLength={60} value={name} placeholder={t('Palette name')} onChange={(e) => setName(e.target.value)} />
                    <button type="button" className="wth-btn" disabled={!name.trim() || custom.length >= 20} onClick={savePalette}>{t('Add')}</button>
                </div>
                <p className="wth-hint">{t('The palette keeps the light and the dark colors as they are now.')}</p>
            </div>
        </>
    );
}
