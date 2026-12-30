import React, { useState } from 'react';
import { ArrowDown, ArrowUp, Eye, EyeOff, Trash2 } from 'lucide-react';
import { useTranslation } from 'react-i18next';
import { toast } from 'react-toastify';

/** Which page is the home page, and the order of its sections. Saved apart from the theme settings. */
export default function Homepage({ api, data, onSaved }) {
    const { t } = useTranslation();
    const [rows, setRows] = useState(data.sections);
    const [adding, setAdding] = useState('');
    const [busy, setBusy] = useState(false);
    const dirty = JSON.stringify(rows) !== JSON.stringify(data.sections);

    const post = async (body, message) => {
        setBusy(true);
        try {
            const next = await api.post('homepage', body);
            setRows(next.sections);
            toast.success(message);
            onSaved(next);
        } catch (e) {
            toast.error(e.message);
        } finally {
            setBusy(false);
        }
    };
    const move = (i, step) => {
        const next = [...rows];
        [next[i], next[i + step]] = [next[i + step], next[i]];
        setRows(next);
    };
    const add = () => {
        const section = data.available.find((s) => s.id === adding);
        setRows([...rows, { key: `new-${Date.now()}`, add: section.id, title: section.title, hidden: false }]);
        setAdding('');
    };

    return (
        <section>
            <div className="wth-panel__head"><h2>{t('Home page')}</h2></div>
            <div className="wth-field">
                <label className="wth-label" htmlFor="wth-home-page">{t('Page shown as the home page')}</label>
                <select id="wth-home-page" className="wth-input" value={data.page_id} disabled={busy || dirty} onChange={(e) => post({ page_id: Number(e.target.value) }, t('The home page was changed.'))}>
                    {data.pages.map((page) => <option key={page.id} value={page.id}>{page.title}</option>)}
                </select>
                <p className="wth-hint">{dirty ? t('Save or discard the section changes first.') : t('This choice is saved at once.')}</p>
            </div>
            {rows.length > 0 && (
                <div className="wth-field">
                    <h3>{t('Sections')}</h3>
                    <ul className="wth-list">
                        {rows.map((row, i) => (
                            <li key={row.key} className={row.hidden ? 'is-off' : ''}>
                                <span className="wth-list__name">{row.title}</span>
                                <button type="button" disabled={i === 0} onClick={() => move(i, -1)} aria-label={t('Move {{name}} up', { name: row.title })}><ArrowUp size={16} /></button>
                                <button type="button" disabled={i === rows.length - 1} onClick={() => move(i, 1)} aria-label={t('Move {{name}} down', { name: row.title })}><ArrowDown size={16} /></button>
                                <button type="button" aria-pressed={row.hidden} onClick={() => setRows(rows.map((r) => (r === row ? { ...r, hidden: !r.hidden } : r)))} aria-label={t('Hide {{name}}', { name: row.title })}>{row.hidden ? <EyeOff size={16} /> : <Eye size={16} />}</button>
                                <button type="button" onClick={() => setRows(rows.filter((r) => r !== row))} aria-label={t('Delete {{name}}', { name: row.title })}><Trash2 size={16} /></button>
                            </li>
                        ))}
                    </ul>
                    {data.available.length > 0 && (
                        <div className="wth-row">
                            <select className="wth-input" value={adding} aria-label={t('Section to add')} onChange={(e) => setAdding(e.target.value)}>
                                <option value="">{t('Add a section…')}</option>
                                {data.available.map((s) => <option key={s.id} value={s.id}>{s.title}</option>)}
                            </select>
                            <button type="button" className="wth-btn" disabled={!adding} onClick={add}>{t('Add')}</button>
                        </div>
                    )}
                    <div className="wth-row wth-actions">
                        <button type="button" className="wth-btn is-primary" disabled={busy || !dirty} onClick={() => post({ page_id: data.page_id, sections: rows }, t('The sections were saved.'))}>{busy ? t('Saving…') : t('Save sections')}</button>
                        <button type="button" className="wth-btn" disabled={busy || !dirty} onClick={() => setRows(data.sections)}>{t('Discard')}</button>
                    </div>
                </div>
            )}
            {data.edit_url && (
                <div className="wth-note">
                    <p>{data.elementor ? t('Texts and images of the sections are edited in Elementor.') : t('The content of this page is edited in the WordPress editor.')}</p>
                    <a className="wth-btn" href={data.edit_url} target="_blank" rel="noreferrer">{data.elementor ? t('Edit in Elementor') : t('Edit the page')}</a>
                </div>
            )}
        </section>
    );
}
