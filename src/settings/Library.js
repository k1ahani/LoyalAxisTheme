import React, { useState } from 'react';
import { useTranslation } from 'react-i18next';
import { toast } from 'react-toastify';
import { LayoutTemplate, MousePointerClick, SquarePen } from 'lucide-react';
import Plugins from './Plugins';

/** Ready-made sections of all templates, to look at and to add to a page. */
export default function Library({ api, data, plugins, elementor, onPlugins, onInstalled, onPreview, onAdded }) {
    const { t } = useTranslation();
    const [category, setCategory] = useState('');
    const [selected, setSelected] = useState('');
    const [page, setPage] = useState('0');
    const [busy, setBusy] = useState(false);
    const [added, setAdded] = useState(null);
    const items = data.items.filter((item) => !category || item.category === category);
    const used = Object.entries(data.categories).filter(([id]) => data.items.some((item) => item.category === id));

    const add = async () => {
        setBusy(true);
        try {
            const result = await api.post('section-page', { section: selected, page_id: Number(page) });
            setAdded({ ...result, section: selected });
            toast.success(t('The section was added.'));
            onAdded();
        } catch (e) {
            toast.error(e.message);
        } finally {
            setBusy(false);
        }
    };

    return (
        <section>
            <h2>{t('Section library')}</h2>
            <div className="wth-intro">
                <p><strong>{t('Use any section of any template on any page.')}</strong></p>
                {elementor ? (
                    <ol>
                        <li><SquarePen size={17} aria-hidden="true" />{t('Open a page in Elementor and click the folder icon in the editing area.')}</li>
                        <li><LayoutTemplate size={17} aria-hidden="true" />{t('Choose the tab “LoyalAxis sections”.')}</li>
                        <li><MousePointerClick size={17} aria-hidden="true" />{t('Look at a section and insert it. Every part of it can then be edited.')}</li>
                    </ol>
                ) : <p>{t('The theme works without Elementor. With it you can edit these sections visually, and they appear in the Elementor template library too. We strongly recommend it.')}</p>}
            </div>
            {!elementor && <Plugins api={api} plugins={plugins.filter((plugin) => plugin.slug === 'elementor')} onChange={(list) => onPlugins(plugins.map((plugin) => list.find((item) => item.slug === plugin.slug) || plugin))} onInstalled={onInstalled} />}
            <select className="wth-input wth-library__filter" value={category} onChange={(e) => setCategory(e.target.value)} aria-label={t('Kind of section')}>
                <option value="">{t('All sections')} ({data.items.length})</option>
                {used.map(([id, label]) => <option key={id} value={id}>{label}</option>)}
            </select>
            <div className="wth-templates">
                {items.map((item) => (
                    <article key={item.id} className={`wth-template ${item.id === selected ? 'is-on' : ''}`}>
                        <button type="button" className="wth-template__open" aria-pressed={item.id === selected} onClick={() => { setSelected(item.id); setAdded(null); onPreview(item); }}>
                            {item.thumbnail && <img src={item.thumbnail} alt="" loading="lazy" />}
                            <strong>{item.title}</strong>
                        </button>
                        {item.id === selected && (
                            <div className="wth-template__apply">
                                <label htmlFor="wth-library-page">{t('Add it to')}</label>
                                <select id="wth-library-page" className="wth-input" value={page} onChange={(e) => setPage(e.target.value)}>
                                    <option value="0">{t('A new page (draft)')}</option>
                                    {data.pages.map((row) => <option key={row.id} value={row.id}>{row.title}</option>)}
                                </select>
                                <button type="button" className="wth-btn is-primary" disabled={busy} onClick={add}>{busy ? t('Adding…') : t('Add the section')}</button>
                                {added?.section === item.id && (
                                    <p className="wth-hint" role="status">
                                        {t('Added to “{{name}}”.', { name: added.title })} <a href={added.edit_url}>{t('Edit the page')}</a> · <a href={added.view_url} target="_blank" rel="noopener noreferrer">{t('View')}</a>
                                    </p>
                                )}
                            </div>
                        )}
                    </article>
                ))}
            </div>
        </section>
    );
}
