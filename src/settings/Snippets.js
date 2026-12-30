import React, { useRef, useState } from 'react';
import { ArrowDown, ArrowUp, ChevronDown, Plus, Trash2 } from 'lucide-react';
import { useTranslation } from 'react-i18next';
import CodeInput from './CodeInput';

const snippet = (name, code, place = 'head') => ({ name, on: true, place, pages: 'all', paths: '', code });

/** Services that need nothing but an ID. */
const SERVICES = [
    {
        name: 'Google Analytics',
        example: 'G-XXXXXXXXXX',
        valid: /^(G|GT|AW)-[A-Z0-9]{4,}$/,
        clean: (id) => id.toUpperCase(),
        build: (id) => [snippet('Google Analytics', `<script async src="https://www.googletagmanager.com/gtag/js?id=${id}"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', '${id}');
</script>`)],
    },
    {
        name: 'Google Tag Manager',
        example: 'GTM-XXXXXXX',
        valid: /^GTM-[A-Z0-9]{4,}$/,
        clean: (id) => id.toUpperCase(),
        build: (id) => [
            snippet('Google Tag Manager', `<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','${id}');</script>`),
            snippet('Google Tag Manager (noscript)', `<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=${id}"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>`, 'body'),
        ],
    },
    {
        name: 'Microsoft Clarity',
        example: 'abcde12345',
        valid: /^[a-z0-9]{6,20}$/,
        clean: (id) => id.toLowerCase(),
        build: (id) => [snippet('Microsoft Clarity', `<script>
(function(c,l,a,r,i,t,y){
c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
})(window, document, "clarity", "script", "${id}");
</script>`)],
    },
];

const isHtml = (code) => code.trimStart().startsWith('<');

/** Message of a syntax error in plain JavaScript. The code is compiled, not run. */
const syntaxError = (code) => {
    if (!code.trim() || isHtml(code)) return '';
    try {
        // eslint-disable-next-line no-new-func, no-new
        new Function(code);
    } catch (e) {
        if (e instanceof SyntaxError) return e.message;
    }
    return '';
};

/** Measurement and container IDs in a piece of code. */
const ids = (code) => code.match(/\b(?:G|GT|AW|GTM)-[A-Z0-9]{4,}\b/g) || [];

function AddService({ service, items, onAdd, onClose }) {
    const { t } = useTranslation();
    const [id, setId] = useState('');
    const clean = service.clean(id.trim());
    const valid = service.valid.test(clean);
    const used = valid && items.some((item) => item.code.includes(clean));
    const submit = (event) => {
        event.preventDefault();
        if (valid && !used) onAdd(service.build(clean));
    };
    return (
        <form className="wth-note" onSubmit={submit}>
            <label className="wth-label" htmlFor="wth-service-id">{t('ID from {{name}}', { name: service.name })}</label>
            {/* eslint-disable-next-line jsx-a11y/no-autofocus */}
            <input id="wth-service-id" autoFocus className="wth-input" dir="ltr" autoComplete="off" value={id} placeholder={service.example} onChange={(e) => setId(e.target.value)} />
            {id.trim() !== '' && !valid && <p className="wth-hint">{t('It looks like this: {{example}}', { example: service.example })}</p>}
            {used && <p className="wth-hint is-warn">{t('A script with this ID exists already.')}</p>}
            <div className="wth-row wth-actions">
                <button type="submit" className="wth-btn is-primary" disabled={!valid || used}>{t('Add')}</button>
                <button type="button" className="wth-btn" onClick={onClose}>{t('Cancel')}</button>
            </div>
        </form>
    );
}

export default function Snippets({ field, value, onChange }) {
    const { t } = useTranslation();
    const next = useRef(0);
    const keys = useRef([]);
    const [open, setOpen] = useState(null);
    const [service, setService] = useState(null);
    // Rows have no ID of their own, and the editor of a row must follow it when the order changes.
    while (keys.current.length < value.length) keys.current.push((next.current += 1));
    keys.current.length = value.length;

    const set = (i, patch) => onChange(value.map((row, n) => (n === i ? { ...row, ...patch } : row)));
    const add = (rows) => {
        const first = value.length;
        onChange([...value, ...rows]);
        setService(null);
        if (rows.length === 1 && !rows[0].code) {
            keys.current.push((next.current += 1));
            setOpen(keys.current[first]);
        }
    };
    const remove = (i) => {
        keys.current.splice(i, 1);
        onChange(value.filter((_, n) => n !== i));
    };
    const move = (i, step) => {
        const rows = [...value];
        [rows[i], rows[i + step]] = [rows[i + step], rows[i]];
        [keys.current[i], keys.current[i + step]] = [keys.current[i + step], keys.current[i]];
        onChange(rows);
    };
    const full = value.length >= field.max_items;

    return (
        <div className="wth-snippets">
            {value.map((row, i) => {
                const key = keys.current[i];
                const name = row.name || t('Script {{number}}', { number: i + 1 });
                const error = syntaxError(row.code);
                // The noscript part of Tag Manager repeats the ID on purpose.
                const twice = row.on && !/^<noscript/i.test(row.code.trim()) && ids(row.code).some((id) => value.some((other, n) => n < i && other.on && !/^<noscript/i.test(other.code.trim()) && other.code.includes(id)));
                return (
                    <div key={key} className={`wth-snippet ${row.on ? '' : 'is-off'}`}>
                        <div className="wth-snippet__head">
                            <button type="button" className="wth-snippet__open" aria-expanded={open === key} onClick={() => setOpen(open === key ? null : key)}>
                                <ChevronDown size={16} />
                                <span><strong>{name}</strong><small>{field.places.find((p) => p.value === row.place)?.label} · {field.pages.find((p) => p.value === row.pages)?.label || row.pages}</small></span>
                            </button>
                            <label className="wth-toggle"><input type="checkbox" role="switch" checked={row.on} aria-label={t('Use {{name}}', { name })} onChange={(e) => set(i, { on: e.target.checked })} /></label>
                        </div>
                        {(error || twice) && (
                            <p className="wth-hint is-warn">
                                {error ? <>{t('The code has an error:')} <bdi dir="ltr">{error}</bdi></> : t('Another script has the same ID. Visits would be counted twice.')}
                            </p>
                        )}
                        {open === key && (
                            <div className="wth-snippet__body">
                                <label className="wth-label" htmlFor={`wth-s-name-${key}`}>{t('Name')}</label>
                                <input id={`wth-s-name-${key}`} className="wth-input" dir="auto" maxLength={80} value={row.name} onChange={(e) => set(i, { name: e.target.value })} />
                                <span className="wth-label">{t('Code')}</span>
                                <CodeInput value={row.code} onChange={(code) => set(i, { code })} mode={isHtml(row.code) ? 'htmlmixed' : 'javascript'} rows={13} label={t('Code of {{name}}', { name })} />
                                <label className="wth-label" htmlFor={`wth-s-place-${key}`}>{t('Place')}</label>
                                <select id={`wth-s-place-${key}`} className="wth-input" value={row.place} onChange={(e) => set(i, { place: e.target.value })}>
                                    {field.places.map((p) => <option key={p.value} value={p.value}>{p.label}</option>)}
                                </select>
                                <label className="wth-label" htmlFor={`wth-s-pages-${key}`}>{t('Pages')}</label>
                                <select id={`wth-s-pages-${key}`} className="wth-input" value={row.pages} onChange={(e) => set(i, { pages: e.target.value })}>
                                    {field.pages.map((p) => <option key={p.value} value={p.value}>{p.label}</option>)}
                                </select>
                                {row.pages === 'paths' && (
                                    <>
                                        <label className="wth-label" htmlFor={`wth-s-paths-${key}`}>{t('Addresses, one per line')}</label>
                                        <textarea id={`wth-s-paths-${key}`} className="wth-input is-code" dir="ltr" rows={3} value={row.paths} placeholder={'/contact/\n/landing/*'} onChange={(e) => set(i, { paths: e.target.value })} />
                                        <p className="wth-hint">{t('* stands for any text.')}</p>
                                    </>
                                )}
                                <div className="wth-row wth-actions">
                                    <button type="button" className="wth-btn" disabled={i === 0} onClick={() => move(i, -1)} aria-label={t('Move {{name}} up', { name })}><ArrowUp size={16} /></button>
                                    <button type="button" className="wth-btn" disabled={i === value.length - 1} onClick={() => move(i, 1)} aria-label={t('Move {{name}} down', { name })}><ArrowDown size={16} /></button>
                                    <button type="button" className="wth-btn" onClick={() => remove(i)}><Trash2 size={16} /> {t('Remove')}</button>
                                </div>
                            </div>
                        )}
                    </div>
                );
            })}
            {service
                ? <AddService key={service.name} service={service} items={value} onAdd={add} onClose={() => setService(null)} />
                : (
                    <div className="wth-row">
                        {SERVICES.map((item) => <button key={item.name} type="button" className="wth-btn" disabled={value.length + 1 >= field.max_items} onClick={() => setService(item)}><Plus size={16} /> {item.name}</button>)}
                        <button type="button" className="wth-btn" disabled={full} onClick={() => add([snippet('', '')])}><Plus size={16} /> {t('Other script')}</button>
                    </div>
                )}
            {full && <p className="wth-hint">{t('At most {{number}} items.', { number: field.max_items })}</p>}
        </div>
    );
}
