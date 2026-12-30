import React, { useState } from 'react';
import { useTranslation } from 'react-i18next';
import { toast } from 'react-toastify';
import Plugins from './Plugins';

/** A sketch of the template's home page in its own colors. */
function Sketch({ colors: [primary, accent, surface, footer], shop }) {
    return (
        <svg className="wth-sketch" viewBox="0 0 160 100" aria-hidden="true">
            <rect width="160" height="100" fill="#fff" />
            <rect x="8" y="6" width="22" height="6" rx="2" fill={primary} />
            {shop ? <rect x="38" y="5" width="70" height="8" rx="4" fill={surface} /> : [60, 78, 96].map((x) => <rect key={x} x={x} y="8" width="12" height="3" rx="1" fill="#c3cad3" />)}
            <rect x="140" y="5" width="12" height="8" rx="4" fill={accent} />
            <rect x="8" y="19" width="144" height="30" rx="5" fill={surface} />
            <rect x="16" y="26" width="46" height="5" rx="2" fill={primary} />
            <rect x="16" y="35" width="20" height="7" rx="3" fill={accent} />
            <circle cx="126" cy="34" r="11" fill={primary} opacity=".25" />
            {(shop ? [8, 45, 82, 119] : [8, 58, 108]).map((x) => <rect key={x} x={x} y="55" width={shop ? 33 : 44} height="26" rx="4" fill={surface} />)}
            <rect y="88" width="160" height="12" fill={footer} />
        </svg>
    );
}

export default function Templates({ api, data, plugins, selected, unsaved, onSelect, onApplied, onPlugins, onInstalled }) {
    const { t } = useTranslation();
    const [parts, setParts] = useState(['settings', 'header', 'footer', 'blog', 'pages', 'menus', 'categories', 'products']);
    // Page key => primary, footer, both, none or off; a page not listed keeps the template's own place.
    const [places, setPlaces] = useState({});
    const [busy, setBusy] = useState(false);
    // Pages imported without Elementor stay without it, so that is left to a user who hid the recommendation.
    const elementor = plugins.find((plugin) => plugin.slug === 'elementor');
    const waiting = elementor.status !== 'active' && !elementor.dismissed;
    const labels = {
        settings: t('Colors, fonts and layout'),
        header: t('Header design'),
        footer: t('Footer design'),
        blog: t('Blog design'),
        pages: t('Pages'),
        menus: t('Menus'),
        categories: t('Suggested product categories'),
        products: t('Sample products'),
    };

    const run = async (path, body, message) => {
        setBusy(true);
        try {
            const { state } = await api.post(path, body);
            toast.success(message);
            onApplied(state);
        } catch (e) {
            toast.error(e.message);
        } finally {
            setBusy(false);
        }
    };

    const card = (item) => {
        const shop = item.type === 'shop';
        const place = (page) => places[page.key] || page.nav;
        const chosen = item.pages.filter((page) => place(page) !== 'off');
        const importBody = () => ({
            template: item.id,
            parts: offered.filter((key) => parts.includes(key) && (key !== 'pages' || chosen.length)),
            pages: Object.fromEntries(chosen.map((page) => [page.key, place(page)])),
        });
        const offered = Object.keys(labels).filter((key) => data.parts.includes(key) && (shop || !['categories', 'products'].includes(key)));
        const needsElementor = waiting && offered.includes('pages') && parts.includes('pages') && chosen.length > 0;
        return (
            <article key={item.id} className={`wth-template ${item.id === selected ? 'is-on' : ''}`}>
                <button type="button" className="wth-template__open" onClick={() => { setPlaces({}); onSelect(item); }} aria-pressed={item.id === selected}>
                    {item.image ? <img src={item.image} alt="" loading="lazy" /> : <Sketch colors={item.colors} shop={shop} />}
                    <strong>{item.name}{item.applied && <span className="wth-tag">{t('In use')}</span>}</strong>
                    <span>{item.description}</span>
                    {item.for && <span className="wth-template__for">{t('For:')} {item.for}</span>}
                    {item.features.length > 0 && <span className="wth-template__features">{item.features.map((feature) => <i key={feature}>{feature}</i>)}</span>}
                </button>
                {item.id === selected && (
                    <div className="wth-template__apply">
                        <fieldset>
                            <legend>{t('What should be added?')}</legend>
                            {offered.map((key) => (
                                <label key={key}>
                                    <input type="checkbox" checked={parts.includes(key)} onChange={() => setParts(parts.includes(key) ? parts.filter((p) => p !== key) : [...parts, key])} /> {labels[key]}
                                </label>
                            ))}
                        </fieldset>
                        {offered.includes('pages') && parts.includes('pages') && (
                            <table className="wth-pages">
                                <thead><tr><th scope="col">{t('Page')}</th><th scope="col">{t('Link to it in')}</th></tr></thead>
                                <tbody>
                                    {item.pages.map((page) => (
                                        <tr key={page.key}>
                                            <td><label><input type="checkbox" checked={place(page) !== 'off'} onChange={(e) => setPlaces({ ...places, [page.key]: e.target.checked ? page.nav : 'off' })} /> {page.title}</label></td>
                                            <td>
                                                <select className="wth-input" value={place(page) === 'off' ? 'none' : place(page)} disabled={place(page) === 'off' || !parts.includes('menus')} aria-label={t('Menu for {{name}}', { name: page.title })} onChange={(e) => setPlaces({ ...places, [page.key]: e.target.value })}>
                                                    <option value="primary">{t('Main menu')}</option>
                                                    <option value="footer">{t('Footer menu')}</option>
                                                    <option value="both">{t('Both menus')}</option>
                                                    <option value="none">{t('No menu')}</option>
                                                </select>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        )}
                        <p className="wth-hint">{t('Your existing pages and products stay, and a page that already exists is used instead of a copy. You can undo all of this.')}</p>
                        {!item.available && <p className="wth-hint is-warn">{t('This template needs WooCommerce.')}</p>}
                        {needsElementor && <p className="wth-hint is-warn">{t('Activate Elementor above to import the pages, or hide its recommendation to import them without it.')}</p>}
                        {unsaved && <p className="wth-hint is-warn">{t('Save or discard your changes first.')}</p>}
                        <button
                            type="button"
                            className="wth-btn is-primary"
                            disabled={busy || unsaved || needsElementor || !item.available || !offered.some((key) => parts.includes(key))}
                            onClick={() => run('import', importBody(), t('The template was applied.'))}
                        >
                            {busy ? t('Applying…') : t('Apply this template')}
                        </button>
                    </div>
                )}
            </article>
        );
    };

    return (
        <section>
            <div className="wth-panel__head">
                <h2>{t('Website templates')}</h2>
                {data.can_undo && (
                    <button type="button" className="wth-link" disabled={busy || unsaved} onClick={() => run('undo-import', {}, t('The website is back to how it was before the template.'))}>{t('Undo the applied template')}</button>
                )}
            </div>
            <Plugins api={api} plugins={plugins} onChange={onPlugins} onInstalled={onInstalled} />
            <p className="wth-hint">{t('Select a template to see it in the preview. Nothing changes until you apply it.')}</p>
            {Object.entries(data.groups).map(([group, title]) => {
                const items = data.items.filter((item) => item.group === group);
                return items.length ? <div key={group}><h3>{title}</h3><div className="wth-templates">{items.map(card)}</div></div> : null;
            })}
        </section>
    );
}
