import React, { forwardRef, useEffect, useImperativeHandle, useRef, useState } from 'react';
import { Monitor, Moon, RotateCw, Smartphone, Sun } from 'lucide-react';
import { useTranslation } from 'react-i18next';

const WIDTH = { desktop: 1280, mobile: 390 };

/**
 * The website in a frame, scaled to the space there is. The frame runs the theme's preview.js:
 * it receives `vars`, `colors`, `scheme`, `outline` and `scroll`, and reports `ready` and `scroll`.
 */
const Preview = forwardRef(function Preview({ start, device, onDevice, scheme, onScheme, live, template }, ref) {
    const { t } = useTranslation();
    const frame = useRef(null);
    const stage = useRef(null);
    const top = useRef(0);
    const messages = useRef(live);
    const [src, setSrc] = useState(start);
    const [loading, setLoading] = useState(true);
    const [size, setSize] = useState({ scale: 1, height: 600 });
    messages.current = live;

    const send = (type, data = {}) => frame.current?.contentWindow?.postMessage({ source: 'loyalaxis-settings', type, ...data }, window.location.origin);
    const reload = () => {
        setLoading(true);
        frame.current?.contentWindow?.location.reload();
    };

    useImperativeHandle(ref, () => ({
        send,
        reload,
        open(url) {
            top.current = 0;
            if (url === src) {
                reload();
            } else {
                setLoading(true);
                setSrc(url);
            }
        },
    }), [src]);

    useEffect(() => {
        const listen = (event) => {
            if (event.origin !== window.location.origin || event.source !== frame.current?.contentWindow || event.data?.source !== 'loyalaxis-preview') return;
            if (event.data.type === 'scroll') {
                top.current = event.data.top;
            } else if (event.data.type === 'ready') {
                setLoading(false);
                // The stored draft can be a moment behind what is on the screen.
                messages.current.forEach(([type, data]) => send(type, data));
                if (top.current) send('scroll', { top: top.current });
            }
        };
        window.addEventListener('message', listen);
        return () => window.removeEventListener('message', listen);
    }, []);

    useEffect(() => {
        const fit = () => {
            const { clientWidth, clientHeight } = stage.current;
            const scale = Math.min(1, clientWidth / WIDTH[device]);
            setSize({ scale, height: clientHeight / scale });
        };
        const observer = new ResizeObserver(fit);
        observer.observe(stage.current);
        fit();
        return () => observer.disconnect();
    }, [device]);

    return (
        <aside className="wth-preview" aria-label={t('Preview')}>
            <div className="wth-preview__bar">
                <strong>{template ? t('Template: {{name}}', { name: template.name }) : t('Preview')}</strong>
                {loading && <span role="status">{t('Loading…')}</span>}
                <div className="wth-seg">
                    <button type="button" aria-pressed={device === 'desktop'} onClick={() => onDevice('desktop')} title={t('Desktop')} aria-label={t('Desktop')}><Monitor size={18} /></button>
                    <button type="button" aria-pressed={device === 'mobile'} onClick={() => onDevice('mobile')} title={t('Mobile')} aria-label={t('Mobile')}><Smartphone size={18} /></button>
                    <button type="button" aria-pressed={scheme === 'dark'} onClick={() => onScheme(scheme === 'dark' ? 'light' : 'dark')} title={t('Dark mode')} aria-label={t('Dark mode')}>{scheme === 'dark' ? <Moon size={18} /> : <Sun size={18} />}</button>
                    <button type="button" onClick={reload} title={t('Reload')} aria-label={t('Reload')}><RotateCw size={18} /></button>
                </div>
            </div>
            <div className={`wth-stage is-${device}`} ref={stage}>
                <div style={{ width: WIDTH[device] * size.scale, height: size.height * size.scale }}>
                    <iframe
                        ref={frame}
                        src={src}
                        title={t('Website preview')}
                        onLoad={() => setLoading(false)}
                        style={{ width: WIDTH[device], height: size.height, transform: `scale(${size.scale})` }}
                    />
                </div>
            </div>
        </aside>
    );
});

export default Preview;
