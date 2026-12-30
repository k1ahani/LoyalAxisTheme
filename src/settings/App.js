import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import { useTranslation } from 'react-i18next';
import { toast } from 'react-toastify';
import { createApi } from './api';
import Icon from './Icon';
import Colors from './Colors';
import Field, { UploadContext } from './Field';
import Homepage from './Homepage';
import Library from './Library';
import Preview from './Preview';
import Promo from './Promo';
import Templates from './Templates';
import { cssVariables, schemeColors } from './palette';

/** Settings section => Theme Builder templates that can be made from it, each with the setting that holds its design. */
const BUILDER = {
    header: [['header', 'header_layout']],
    footer: [['footer', 'footer_layout']],
    blog: [['archive', 'blog_layout'], ['single-post', 'post_layout']],
    shop: [['product-archive', 'shop_layout']],
    product: [['product', 'product_layout']],
};

const isColor = (field) => ['palette', 'palettes'].includes(field?.type) || !!field?.token;
/** Shown in the preview without loading the page again. */
const isLive = (field) => !!field?.css || isColor(field) || field?.key === 'scheme_default';

/** Has no effect on the preview. */
const isSilent = (field) => field?.type === 'snippets';

const same = (a, b) => JSON.stringify(a) === JSON.stringify(b);

/** Settings of `values` that differ from `saved`. */
const difference = (values, saved) => Object.fromEntries(Object.entries(values).filter(([key, value]) => !same(value, saved[key])));

export default function App({ config }) {
    const { t } = useTranslation();
    const api = useMemo(() => createApi(config), [config]);
    const [state, setState] = useState(null);
    const [error, setError] = useState('');
    const [values, setValues] = useState({});
    const [section, setSection] = useState(new URLSearchParams(window.location.search).get('section') || 'templates');
    const [device, setDevice] = useState('desktop');
    const [query, setQuery] = useState('');
    const [saving, setSaving] = useState(false);
    const [template, setTemplate] = useState('');
    const [showPreview, setShowPreview] = useState(false);
    const [scheme, setScheme] = useState('light');
    const preview = useRef(null);
    const draft = useRef({ timer: 0, reload: false });

    const latest = useRef({});
    latest.current = state?.values || {};

    const load = useCallback((data) => {
        setState(data);
        setValues(data.values);
    }, []);

    useEffect(() => {
        // A draft left by an earlier visit would show settings this screen does not list as changed.
        api.post('draft', { values: {} }).then(() => api.get('state')).then(load).catch((e) => setError(e.message));
    }, [api, load]);

    const setPlugins = useCallback((plugins) => setState((old) => ({ ...old, plugins })), []);
    /** A new plugin changes which templates and settings there are. Unsaved changes stay. */
    const refresh = useCallback(async () => {
        try {
            const data = await api.get('state');
            const saved = latest.current;
            setState(data);
            setValues((old) => ({ ...data.values, ...difference(old, saved) }));
            preview.current?.reload();
        } catch (e) {
            toast.error(e.message);
        }
    }, [api]);

    const changed = useMemo(() => (state ? difference(values, state.values) : {}), [values, state]);
    const count = Object.keys(changed).length;

    useEffect(() => {
        if (!count) return undefined;
        const warn = (event) => { event.preventDefault(); event.returnValue = ''; };
        window.addEventListener('beforeunload', warn);
        return () => window.removeEventListener('beforeunload', warn);
    }, [count]);

    const fields = useMemo(() => Object.fromEntries((state?.sections || []).flatMap((s) => s.fields.map((f) => [f.key, f]))), [state]);
    const upload = useCallback(async (file) => api.upload('upload', file), [api]);

    /** Unsaved values the frame can show by itself. A template being looked at keeps its own colors. */
    const live = useMemo(() => {
        const keys = template ? [] : Object.keys(changed);
        const messages = [['scheme', { scheme }]];
        const vars = Object.fromEntries(keys.filter((key) => fields[key]?.css).map((key) => [key, changed[key]]));
        if (Object.keys(vars).length) messages.push(['vars', { values: vars }]);
        if (keys.some((key) => isColor(fields[key]))) {
            const colors = (which) => cssVariables(state.palettes, schemeColors(state.palettes, values, which));
            messages.push(['colors', { colors: { light: colors('light'), dark: colors('dark') } }]);
        }
        return messages;
    }, [changed, fields, scheme, state, template, values]);

    useEffect(() => {
        live.forEach(([type, data]) => preview.current?.send(type, data));
    }, [live]);

    /** Sends unsaved values to the server so the preview can show them; colors and sizes are already in the frame. */
    const sendDraft = useCallback((next, reload) => {
        draft.current.reload = draft.current.reload || reload;
        clearTimeout(draft.current.timer);
        draft.current.timer = setTimeout(async () => {
            const again = draft.current.reload;
            draft.current.reload = false;
            try {
                await api.post('draft', { values: next });
                if (again) preview.current?.reload();
            } catch (e) {
                toast.error(e.message);
            }
        }, reload ? 350 : 800);
    }, [api]);

    const update = (patch) => {
        const next = { ...values, ...patch };
        setValues(next);
        setTemplate('');
        if (patch.scheme_default && patch.scheme_default !== 'system') setScheme(patch.scheme_default);
        const keys = Object.keys(patch);
        const own = keys.map((key) => fields[key]?.scheme).find(Boolean);
        if (own) setScheme(own);
        if (keys.every((key) => isSilent(fields[key]))) return;
        const shown = Object.entries(difference(next, state.values)).filter(([key]) => !isSilent(fields[key]));
        sendDraft(Object.fromEntries(shown), keys.some((key) => !isLive(fields[key])));
    };

    const save = async () => {
        setSaving(true);
        try {
            const saved = await api.post('save', { values: changed });
            clearTimeout(draft.current.timer);
            await api.post('draft', { values: {} });
            setState((old) => ({ ...old, values: { ...old.values, ...saved } }));
            setValues((old) => ({ ...old, ...saved }));
            toast.success(t('Settings saved.'));
        } catch (e) {
            toast.error(e.message);
        } finally {
            setSaving(false);
        }
    };

    const discard = () => {
        setValues(state.values);
        sendDraft({}, true);
    };

    const open = (id) => {
        setSection(id);
        setQuery('');
        setTemplate('');
        const target = state.sections.find((s) => s.id === id);
        if (target) {
            setDevice(target.device || 'desktop');
            preview.current?.open(state.pages[target.page] || state.pages.home);
        }
        const url = new URL(window.location.href);
        url.searchParams.set('section', id);
        window.history.replaceState(null, '', url);
    };

    const editInBuilder = async (type, setting) => {
        try {
            const { edit_url: url } = await api.post('builder-template', { type, design: values[setting] });
            window.location.assign(url);
        } catch (e) {
            toast.error(e.message);
        }
    };

    if (error) return <div className="wth-error" role="alert">{error}</div>;
    if (!state) return <div className="wth-loading" role="status">{t('Loading…')}</div>;

    const current = state.sections.find((s) => s.id === section);
    const term = query.trim().toLowerCase();
    const found = term
        ? state.sections.map((s) => ({ ...s, fields: s.fields.filter((f) => `${f.label} ${f.desc || ''} ${s.title}`.toLowerCase().includes(term)) })).filter((s) => s.fields.length)
        : null;
    const visible = (field) => !field.show_if || same(values[field.show_if[0]], field.show_if[1]);
    const renderFields = (list) => list.filter(visible).map((field) => (
        <Field
            key={field.key}
            field={field}
            value={values[field.key]}
            onChange={(value) => update({ [field.key]: value })}
            onFocus={() => preview.current?.send('outline', { selector: field.target || '' })}
            onUse={() => field.scheme && setScheme(field.scheme)}
            onBlur={() => preview.current?.send('outline', { selector: '' })}
        />
    ));
    const builderLabels = {
        header: t('Edit the header'),
        footer: t('Edit the footer'),
        archive: t('Edit the article list'),
        'single-post': t('Edit the article page'),
        'product-archive': t('Edit the shop page'),
        product: t('Edit the product page'),
    };
    const resettable = current ? current.fields.filter((f) => !f.option && !same(values[f.key], f.default)) : [];

    return (
        <UploadContext.Provider value={upload}>
        <Promo url={config.promo} />
        <div className={`wth ${showPreview ? 'is-previewing' : ''}`}>
            <header className="wth-bar">
                <label className="wth-search">
                    <Icon name="search" />
                    <input type="search" value={query} onChange={(e) => setQuery(e.target.value)} placeholder={t('Find a setting')} aria-label={t('Find a setting')} />
                </label>
                <span className="wth-status" role="status">{count ? t('Unsaved changes: {{number}}', { number: count }) : t('Everything is saved')}</span>
                <button type="button" className="wth-btn wth-only-small" onClick={() => setShowPreview(!showPreview)}>{showPreview ? t('Settings') : t('Preview')}</button>
                <button type="button" className="wth-btn" onClick={discard} disabled={!count || saving}>{t('Discard')}</button>
                <button type="button" className="wth-btn is-primary" onClick={save} disabled={!count || saving}>{saving ? t('Saving…') : t('Save')}</button>
            </header>

            <div className="wth-body">
                <nav className="wth-nav" aria-label={t('Settings sections')}>
                    <button type="button" title={t('Website templates')} aria-label={t('Website templates')} className={section === 'templates' && !found ? 'is-on' : ''} onClick={() => open('templates')}>
                        <Icon name="templates" /><span>{t('Website templates')}</span>
                    </button>
                    <button type="button" title={t('Section library')} aria-label={t('Section library')} className={section === 'library' && !found ? 'is-on' : ''} onClick={() => open('library')}>
                        <Icon name="library" /><span>{t('Section library')}</span>
                    </button>
                    <button type="button" title={t('Home page')} aria-label={t('Home page')} className={section === 'homepage' && !found ? 'is-on' : ''} onClick={() => open('homepage')}>
                        <Icon name="home" /><span>{t('Home page')}</span>
                    </button>
                    {state.sections.map((s) => (
                        <button key={s.id} type="button" title={s.title} aria-label={s.title} className={s.id === section && !found ? 'is-on' : ''} aria-current={s.id === section ? 'page' : undefined} onClick={() => open(s.id)}>
                            <Icon name={s.icon} /><span>{s.title}</span>
                            {s.fields.some((f) => f.key in changed) && <i className="wth-dot" title={t('Has unsaved changes')} />}
                        </button>
                    ))}
                </nav>

                <main className="wth-panel">
                    {found && (found.length
                        ? found.map((s) => <section key={s.id}><h2>{s.title}</h2>{renderFields(s.fields)}</section>)
                        : <p className="wth-empty">{t('No setting matches your search.')}</p>)}
                    {!found && section === 'templates' && (
                        <Templates
                            api={api}
                            data={state.templates}
                            plugins={state.plugins}
                            onPlugins={setPlugins}
                            onInstalled={refresh}
                            selected={template}
                            unsaved={count > 0}
                            onSelect={(item) => { setTemplate(item.id); if (item.scheme !== 'system') setScheme(item.scheme); setDevice('desktop'); setShowPreview(window.innerWidth < 992); preview.current?.open(item.preview); }}
                            onApplied={(next) => { load(next); setTemplate(''); preview.current?.open(next.pages.home); }}
                        />
                    )}
                    {!found && section === 'library' && (
                        <Library
                            api={api}
                            data={state.library}
                            plugins={state.plugins}
                            elementor={state.templates.elementor}
                            onPlugins={setPlugins}
                            onInstalled={refresh}
                            onPreview={(item) => { setDevice('desktop'); setShowPreview(window.innerWidth < 992); preview.current?.open(item.preview); }}
                            onAdded={refresh}
                        />
                    )}
                    {!found && section === 'homepage' && (
                        <Homepage
                            key={state.homepage.page_id}
                            api={api}
                            data={state.homepage}
                            onSaved={(homepage) => { setState((old) => ({ ...old, homepage })); preview.current?.open(state.pages.home); }}
                        />
                    )}
                    {!found && current && (
                        <section>
                            <div className="wth-panel__head">
                                <h2>{current.title}</h2>
                                {resettable.length > 0 && (
                                    <button type="button" className="wth-link" onClick={() => update(Object.fromEntries(resettable.map((f) => [f.key, f.default])))}>{t('Restore defaults')}</button>
                                )}
                            </div>
                            {current.id === 'colors'
                                ? <Colors fields={current.fields} values={values} saved={state.values} data={state.palettes} scheme={scheme} onScheme={setScheme} update={update} renderFields={renderFields} />
                                : renderFields(current.fields)}
                            {state.templates.theme_builder && BUILDER[current.id] && (
                                <div className="wth-note">
                                    <p>{t('Make an editable copy of this design in Elementor. It replaces the design above on the whole website.')}</p>
                                    <div className="wth-row">
                                        {BUILDER[current.id].map(([type, setting]) => <button key={type} type="button" className="wth-btn" disabled={count > 0} onClick={() => editInBuilder(type, setting)}>{builderLabels[type]}</button>)}
                                    </div>
                                    {count > 0 && <small>{t('Save your changes first.')}</small>}
                                </div>
                            )}
                        </section>
                    )}
                </main>

                <Preview ref={preview} start={(current && state.pages[current.page]) || state.pages.home} device={device} onDevice={setDevice} scheme={scheme} onScheme={setScheme} live={live} template={state.templates.items.find((item) => item.id === template)} />
            </div>
        </div>
        </UploadContext.Provider>
    );
}
