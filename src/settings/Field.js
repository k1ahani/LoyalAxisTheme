import React, { createContext, useContext, useEffect, useId, useState } from 'react';
import { ArrowDown, ArrowUp, Plus, Trash2 } from 'lucide-react';
import { useTranslation } from 'react-i18next';
import { toast } from 'react-toastify';
import CodeInput from './CodeInput';
import Snippets from './Snippets';
import Thumb from './Thumb';

/** Uploads an image file and resolves to its attachment ID and address. */
export const UploadContext = createContext(null);

/** Upload and media library buttons for one image. onChange gets { id, url }. */
function ImageButtons({ value, onChange, label }) {
    const { t } = useTranslation();
    const upload = useContext(UploadContext);
    const [busy, setBusy] = useState(false);
    const send = async (event) => {
        const file = event.target.files[0];
        event.target.value = '';
        if (!file) return;
        setBusy(true);
        try {
            onChange(await upload(file));
        } catch (e) {
            toast.error(e.message);
        } finally {
            setBusy(false);
        }
    };
    const choose = () => {
        const frame = window.wp.media({ title: t('Choose an image'), multiple: false, library: { type: 'image' } });
        frame.on('select', () => {
            const { id, url } = frame.state().get('selection').first().toJSON();
            onChange({ id, url });
        });
        frame.open();
    };
    return (
            <div className="wth-row">
                <label className="wth-btn wth-upload">
                    {busy ? t('Uploading…') : t('Upload')}
                    <input type="file" accept="image/png,image/jpeg,image/webp,image/gif,image/avif" disabled={busy} onChange={send} aria-label={t('Upload an image for {{name}}', { name: label })} />
                </label>
                {window.wp?.media && <button type="button" className="wth-btn" onClick={choose}>{t('Media library')}</button>}
                {value && <button type="button" className="wth-btn" onClick={() => onChange({ id: 0, url: '' })}>{t('Remove')}</button>}
            </div>
    );
}

function ImageInput({ id, value, onChange, label, scheme }) {
    const { t } = useTranslation();
    return (
        <div className={`wth-image ${scheme === 'dark' ? 'is-dark' : ''}`}>
            {value && <img src={value} alt="" />}
            <ImageButtons value={value} onChange={(image) => onChange(image.url)} label={label} />
            <input id={id} type="url" dir="ltr" className="wth-input" value={value} placeholder="https://" aria-label={t('Image address of {{name}}', { name: label })} onChange={(e) => onChange(e.target.value)} />
        </div>
    );
}

/** The site icon: an image of the media library, shown in the sizes of a browser tab and a phone. */
function IconInput({ value, onChange, label }) {
    const { t } = useTranslation();
    const [size, setSize] = useState(null);
    useEffect(() => setSize(null), [value.url]);
    return (
        <div className="wth-image">
            {value.url && (
                <div className="wth-icons">
                    <img src={value.url} alt="" onLoad={(e) => setSize([e.target.naturalWidth, e.target.naturalHeight])} />
                    <img src={value.url} alt="" />
                </div>
            )}
            <ImageButtons value={value.url} onChange={onChange} label={label} />
            {size && Math.min(...size) < 512 && <p className="wth-hint is-warn">{t('This image is {{width}} × {{height}} pixels. It can look blurred on phones.', { width: size[0], height: size[1] })}</p>}
        </div>
    );
}

/** Items that are on come first, in their order; the others follow and can be switched on. */
function ListInput({ field, value, onChange }) {
    const { t } = useTranslation();
    if (field.fixed) {
        const toggle = (key) => onChange(field.choices.map((c) => c.value).filter((k) => (k === key) !== value.includes(k)));
        return (
            <ul className="wth-list">
                {field.choices.map((c) => (
                    <li key={c.value}>
                        <label><input type="checkbox" checked={value.includes(c.value)} onChange={() => toggle(c.value)} /> {c.label}</label>
                    </li>
                ))}
            </ul>
        );
    }
    const label = (key) => field.choices.find((c) => c.value === key)?.label || key;
    const off = field.choices.filter((c) => !value.includes(c.value));
    const full = field.max_items && value.length >= field.max_items;
    const move = (i, step) => {
        const next = [...value];
        [next[i], next[i + step]] = [next[i + step], next[i]];
        onChange(next);
    };
    return (
        <ul className="wth-list">
            {value.map((key, i) => (
                <li key={key}>
                    <label><input type="checkbox" checked onChange={() => onChange(value.filter((k) => k !== key))} /> {label(key)}</label>
                    <button type="button" disabled={i === 0} onClick={() => move(i, -1)} aria-label={t('Move {{name}} up', { name: label(key) })}><ArrowUp size={16} /></button>
                    <button type="button" disabled={i === value.length - 1} onClick={() => move(i, 1)} aria-label={t('Move {{name}} down', { name: label(key) })}><ArrowDown size={16} /></button>
                </li>
            ))}
            {off.map((choice) => (
                <li key={choice.value} className="is-off">
                    <label><input type="checkbox" checked={false} disabled={full} onChange={() => onChange([...value, choice.value])} /> {choice.label}</label>
                </li>
            ))}
            {full && <li className="wth-hint">{t('At most {{number}} items.', { number: field.max_items })}</li>}
        </ul>
    );
}

function Cell({ column, value, onChange }) {
    if (column.type === 'image') return <ImageInput value={value} onChange={onChange} label={column.label} />;
    if (column.type === 'select') {
        return (
            <select className="wth-input" value={value} onChange={(e) => onChange(e.target.value)}>
                {!column.choices.some((c) => c.value === value) && <option value={value}>{value || '—'}</option>}
                {column.choices.map((c) => <option key={c.value} value={c.value}>{c.label}</option>)}
            </select>
        );
    }
    if (column.type === 'number') return <input type="number" className="wth-input" dir="ltr" min={column.min} max={column.max} step={column.step || 1} value={value} onChange={(e) => onChange(e.target.value === '' ? column.default : Number(e.target.value))} />;
    return <input type={column.type === 'url' ? 'url' : 'text'} dir={column.type === 'url' ? 'ltr' : 'auto'} className="wth-input" value={value} onChange={(e) => onChange(e.target.value)} />;
}

/** A list of records with the same columns, such as payment services or badge images. */
function RowsInput({ field, value, onChange }) {
    const { t } = useTranslation();
    const set = (i, patch) => onChange(value.map((row, n) => (n === i ? { ...row, ...patch } : row)));
    // The server drops a row whose first column is empty, so a list starts with its first choice.
    const empty = () => Object.fromEntries(field.columns.map((c, i) => [c.key, i === 0 && c.type === 'select' ? c.choices[0]?.value ?? c.default : c.default]));
    return (
        <div className="wth-rows">
            {value.map((row, i) => (
                // eslint-disable-next-line react/no-array-index-key
                <div key={i} className="wth-rows__item">
                    {field.columns.map((column) => (
                        <div key={column.key} className={['number', 'select'].includes(column.type) ? '' : 'is-wide'}>
                            <span>{column.label}</span>
                            <Cell column={column} value={row[column.key] ?? column.default} onChange={(next) => set(i, { [column.key]: next })} />
                        </div>
                    ))}
                    <button type="button" className="wth-link" onClick={() => onChange(value.filter((_, n) => n !== i))}><Trash2 size={14} /> {t('Remove')}</button>
                </div>
            ))}
            <button type="button" className="wth-btn" disabled={!!field.max_items && value.length >= field.max_items} onClick={() => onChange([...value, empty()])}><Plus size={16} /> {t('Add')}</button>
        </div>
    );
}

export default function Field({ field, value, onChange, onFocus, onUse, onBlur }) {
    const { t } = useTranslation();
    const id = useId();
    const { type } = field;
    // A value that belongs to WordPress has no default to go back to.
    const isDefault = !!field.option || JSON.stringify(value) === JSON.stringify(field.default);
    const events = { onMouseEnter: onFocus, onMouseLeave: onBlur, onFocusCapture: () => { onUse?.(); onFocus?.(); }, onBlurCapture: onBlur };
    const hint = field.desc && <p className="wth-hint">{field.desc}</p>;

    if (type === 'toggle') {
        return (
            <div className="wth-field" {...events}>
                <label className="wth-toggle">
                    <span>{field.label}</span>
                    <input type="checkbox" role="switch" checked={!!value} onChange={(e) => onChange(e.target.checked)} />
                </label>
                {hint}
            </div>
        );
    }

    const grouped = ['visual', 'list', 'rows', 'media', 'snippets'].includes(type);
    let input;
    switch (type) {
        case 'range':
            input = (
                <div className="wth-row">
                    <input id={id} type="range" min={field.min} max={field.max} step={field.step || 1} value={value} onChange={(e) => onChange(Number(e.target.value))} />
                    <output htmlFor={id} dir="ltr">{value}{field.unit || ''}</output>
                </div>
            );
            break;
        case 'number':
            input = <input id={id} type="number" className="wth-input" dir="ltr" min={field.min} max={field.max} value={value} onChange={(e) => onChange(e.target.value === '' ? field.min : Number(e.target.value))} />;
            break;
        case 'color':
            input = (
                <div className="wth-row">
                    <input id={id} type="color" value={/^#[0-9a-f]{6}$/i.test(value) ? value : '#000000'} onChange={(e) => onChange(e.target.value)} />
                    <input type="text" className="wth-input wth-hex" dir="ltr" maxLength={7} value={value} aria-label={t('Color code of {{name}}', { name: field.label })} onChange={(e) => onChange(e.target.value)} />
                </div>
            );
            break;
        case 'select':
            input = <select id={id} className="wth-input" value={value} onChange={(e) => onChange(e.target.value)}>{field.choices.map((c) => <option key={c.value} value={c.value}>{c.label}</option>)}</select>;
            break;
        case 'visual':
            input = (
                <div className="wth-choices">
                    {field.choices.map((c) => (
                        <label key={c.value} className={c.value === value ? 'is-on' : ''}>
                            <input type="radio" name={id} value={c.value} checked={c.value === value} onChange={() => onChange(c.value)} />
                            <Thumb field={field.key} value={c.value} />
                            <span>{c.label}</span>
                        </label>
                    ))}
                </div>
            );
            break;
        case 'list':
            input = <ListInput field={field} value={value} onChange={onChange} />;
            break;
        case 'image':
            input = <ImageInput id={id} value={value} onChange={onChange} label={field.label} scheme={field.scheme} />;
            break;
        case 'media':
            input = <IconInput value={value} onChange={onChange} label={field.label} />;
            break;
        case 'snippets':
            input = <Snippets field={field} value={value} onChange={onChange} />;
            break;
        case 'css':
            input = <CodeInput id={id} value={value} onChange={onChange} mode="css" rows={16} label={field.label} />;
            break;
        case 'rows':
            input = <RowsInput field={field} value={value} onChange={onChange} />;
            break;
        case 'textarea':
        case 'html':
            input = <textarea id={id} className={`wth-input ${type === 'textarea' ? '' : 'is-code'}`} dir={type === 'textarea' ? undefined : 'ltr'} rows={4} value={value} onChange={(e) => onChange(e.target.value)} />;
            break;
        default:
            input = <input id={id} type={type === 'url' ? 'url' : 'text'} dir={type === 'url' ? 'ltr' : 'auto'} className="wth-input" value={value} onChange={(e) => onChange(e.target.value)} />;
    }

    const Wrapper = grouped ? 'fieldset' : 'div';
    const Label = grouped ? 'legend' : 'label';
    return (
        <Wrapper className="wth-field" {...events}>
            <Label className="wth-label" {...(grouped ? {} : { htmlFor: id })}>{field.label}</Label>
            {!isDefault && <button type="button" className="wth-link wth-reset" onClick={() => onChange(field.default)} aria-label={t('Default value of {{name}}', { name: field.label })}>{t('Default')}</button>}
            {input}
            {hint}
        </Wrapper>
    );
}
