import React, { useCallback, useEffect, useRef, useState } from 'react';
import { useTranslation } from 'react-i18next';
import { Check, CircleAlert, Download, EyeOff, LoaderCircle, Power, RotateCcw } from 'lucide-react';

const POLL = 1000;
/** How long the success message stays before the card goes. */
const FAREWELL = 4000;

const running = (plugin) => !!plugin.progress && plugin.progress.phase !== 'failed';
const wait = (ms) => new Promise((resolve) => { setTimeout(resolve, ms); });

function Logo({ slug }) {
    return slug === 'elementor' ? (
        <svg viewBox="0 0 32 32" aria-hidden="true"><path fill="currentColor" d="M9 8h3.4v16H9zM15 8h8v3.2h-8zM15 14.4h8v3.2h-8zM15 20.8h8V24h-8z" /></svg>
    ) : (
        <svg viewBox="0 0 32 32" fill="none" stroke="currentColor" strokeWidth="2.6" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true"><path d="M5 8h3.2l3 11.5h11.3L26 11.5H9.2" /><circle cx="13" cy="24.5" r="1.4" /><circle cx="21" cy="24.5" r="1.4" /></svg>
    );
}

/** One recommendation. `error` and `done` are the outcome of an installation started on this screen. */
function Card({ plugin, busy, active, error, done, onInstall, onDismiss }) {
    const { t } = useTranslation();
    const name = plugin.slug === 'elementor' ? 'Elementor' : 'WooCommerce';
    const text = plugin.slug === 'elementor'
        ? t('Strongly recommended. The advanced sections of the theme are Elementor widgets: with Elementor you edit them visually and reuse them on every page. Imported pages open in its live editor.')
        : t('Needed for the store: product pages, product categories, cart and checkout.');
    const phases = {
        prepare: t('Contacting WordPress.org…'),
        download: t('Downloading…'),
        unpack: t('Unpacking the files…'),
        install: t('Installing…'),
        activate: t('Activating…'),
    };
    const inactive = plugin.status === 'inactive';
    const percent = done ? 100 : plugin.progress?.percent || 0;
    const failure = error || (!active && plugin.progress?.phase === 'failed' ? plugin.progress.message : '');

    return (
        <article className={`wth-plugin is-${plugin.slug} ${done ? 'is-done' : ''}`} aria-label={name}>
            <span className="wth-plugin__logo"><Logo slug={plugin.slug} /></span>
            <div className="wth-plugin__head">
                <h3>{name}</h3>
                <span className="wth-plugin__state">{done ? t('Active') : inactive ? t('Installed, not active') : t('Not installed')}</span>
            </div>
            <p className="wth-plugin__text">{text}</p>

            {(active || done) && (
                <div className="wth-plugin__progress">
                    <div className="wth-plugin__bar" role="progressbar" aria-label={t('Installing {{name}}', { name })} aria-valuemin="0" aria-valuemax="100" aria-valuenow={percent}><span style={{ width: `${percent}%` }} /></div>
                    <p role="status">
                        {done ? <Check size={16} aria-hidden="true" /> : <LoaderCircle size={16} className="wth-spin" aria-hidden="true" />}
                        <span>{done ? t('{{name}} is active.', { name }) : phases[plugin.progress?.phase] || phases.prepare}</span>
                        {!done && <output>{percent}%</output>}
                    </p>
                </div>
            )}

            {failure && !active && !done && <p className="wth-plugin__error" role="alert"><CircleAlert size={16} aria-hidden="true" /><span>{failure}</span></p>}

            {!active && !done && (
                plugin.allowed ? (
                    <button type="button" className="wth-btn wth-plugin__install" disabled={busy} onClick={onInstall}>
                        {failure ? <RotateCcw size={16} aria-hidden="true" /> : inactive ? <Power size={16} aria-hidden="true" /> : <Download size={16} aria-hidden="true" />}
                        {failure ? t('Try again') : inactive ? t('Activate {{name}}', { name }) : t('Install and activate {{name}}', { name })}
                    </button>
                ) : <p className="wth-hint">{t('Your account may not install plugins on this website. Ask an administrator.')}</p>
            )}

            {!active && !done && (
                <div className="wth-plugin__foot">
                    <button type="button" className="wth-plugin__dismiss" disabled={busy} onClick={onDismiss} aria-label={t('Don\'t show the {{name}} message again', { name })}>
                        <EyeOff size={14} aria-hidden="true" />{t('Don\'t show this message again')}
                    </button>
                </div>
            )}
        </article>
    );
}

/** Elementor and WooCommerce, while they are missing and the user has not hidden the recommendation. */
export default function Plugins({ api, plugins, onChange, onInstalled }) {
    const { t } = useTranslation();
    const [installing, setInstalling] = useState(() => plugins.find(running)?.slug || '');
    const [errors, setErrors] = useState({});
    const [done, setDone] = useState([]);
    const [notice, setNotice] = useState('');
    const alive = useRef(true);

    const finish = useCallback((slug) => {
        setDone((old) => [...old, slug]);
        onInstalled();
        setTimeout(() => alive.current && setDone((old) => old.filter((item) => item !== slug)), FAREWELL);
    }, [onInstalled]);

    /** Follows an installation until it ends. The server goes on when the first request is cut off. */
    const follow = useCallback(async (slug, isOver = () => false) => {
        let misses = 0;
        while (alive.current && !isOver()) {
            await wait(POLL);
            try {
                const list = await api.get('plugins');
                misses = 0;
                if (!alive.current || isOver()) return null;
                onChange(list);
                const plugin = list.find((item) => item.slug === slug);
                if (!running(plugin)) return plugin;
            } catch (e) {
                misses += 1;
                if (misses > 15) return null;
            }
        }
        return null;
    }, [api, onChange]);

    const conclude = useCallback((slug, plugin) => {
        if (!alive.current) return;
        if (plugin?.status === 'active') finish(slug);
        else setErrors((old) => ({ ...old, [slug]: plugin?.progress?.message || t('The connection to the website was lost. Reload the page to see the current state.') }));
    }, [finish, t]);

    useEffect(() => {
        alive.current = true;
        // An installation started before the page was reloaded.
        const slug = plugins.find(running)?.slug;
        if (slug) follow(slug).then((plugin) => { conclude(slug, plugin); if (alive.current) setInstalling(''); });
        return () => { alive.current = false; };
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, []);

    const install = async (slug) => {
        setInstalling(slug);
        setErrors((old) => ({ ...old, [slug]: '' }));
        // What is left of an earlier attempt must not show as this one's.
        onChange(plugins.map((item) => (item.slug === slug ? { ...item, progress: { phase: 'prepare', percent: 0, message: '' } } : item)));
        let over = false;
        follow(slug, () => over);
        try {
            const list = await api.post('plugins/install', { plugin: slug });
            over = true;
            onChange(list);
            finish(slug);
        } catch (e) {
            over = true;
            // A gateway that stopped waiting says nothing about the installation itself.
            const list = await api.get('plugins').catch(() => null);
            const plugin = list?.find((item) => item.slug === slug);
            if (list) onChange(list);
            if (plugin && (plugin.status === 'active' || running(plugin)) && e.status !== 409) {
                conclude(slug, plugin.status === 'active' ? plugin : await follow(slug));
            } else {
                setErrors((old) => ({ ...old, [slug]: e.status ? e.message : t('The connection to the website was lost. Reload the page to see the current state.') }));
            }
        } finally {
            if (alive.current) setInstalling('');
        }
    };

    const dismiss = async (slugs, dismissed) => {
        setNotice('');
        try {
            for (const slug of slugs) onChange(await api.post('plugins/dismiss', { plugin: slug, dismissed }));
        } catch (e) {
            setNotice(e.message);
        }
    };

    const missing = plugins.filter((plugin) => plugin.status !== 'active');
    const shown = plugins.filter((plugin) => done.includes(plugin.slug) || (plugin.status !== 'active' && (!plugin.dismissed || plugin.slug === installing)));
    const hidden = missing.filter((plugin) => plugin.dismissed && plugin.slug !== installing);
    if (!shown.length && !hidden.length) return null;

    return (
        <div className="wth-plugins">
            {shown.length > 0 && <h3>{t('Recommended plugins')}</h3>}
            {shown.map((plugin) => (
                <Card
                    key={plugin.slug}
                    plugin={plugin}
                    busy={!!installing}
                    active={installing === plugin.slug}
                    done={done.includes(plugin.slug)}
                    error={errors[plugin.slug]}
                    onInstall={() => install(plugin.slug)}
                    onDismiss={() => dismiss([plugin.slug], true)}
                />
            ))}
            {notice && <p className="wth-plugin__error" role="alert"><CircleAlert size={16} aria-hidden="true" /><span>{notice}</span></p>}
            {hidden.length > 0 && <button type="button" className="wth-link" onClick={() => dismiss(hidden.map((plugin) => plugin.slug), false)}>{t('Show hidden plugin recommendations')}</button>}
        </div>
    );
}
